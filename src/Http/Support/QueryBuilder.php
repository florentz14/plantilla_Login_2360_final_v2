<?php

declare(strict_types=1);

namespace App\Http\Support;

use App\Http\Support\Collection;
use App\Http\Support\JoinClause;
use PDO;
use PDOStatement;

/**
 * Query Builder personalizado que imita Illuminate\Database\Eloquent\Builder
 * 
 * @template TModel of object
 */
class QueryBuilder
{
    /**
     * @var PDO Instancia de PDO para la conexión a la base de datos
     */
    protected PDO $connection;
    
    /**
     * @var string Nombre de la tabla
     */
    protected string $table;
    
    /**
     * @var array Condiciones WHERE
     */
    protected array $wheres = [];
    
    /**
     * @var array Condiciones OR WHERE
     */
    protected array $orWheres = [];
    
    /**
     * @var array Condiciones WHERE anidadas
     */
    protected array $whereGroups = [];
    
    /**
     * @var array Columnas a seleccionar
     */
    public array $columns = ['*'];
    
    /**
     * @var array Ordenamiento
     */
    protected array $orders = [];
    
    /**
     * @var int|null Límite de registros
     */
    protected ?int $limit = null;
    
    /**
     * @var int Offset para paginación
     */
    protected int $offset = 0;
    
    /**
     * @var string Clase del modelo
     */
    protected string $modelClass;
    
    /**
     * @var array Relaciones a cargar
     */
    protected array $with = [];
    
    /**
     * @var object|null Instancia del modelo
     */
    protected ?object $model = null;
    
    /**
     * @var array JOIN clauses
     */
    protected array $joins = [];
    
    /**
     * The current query value bindings.
     *
     * @var array
     */
    protected array $bindings = [
        'select' => [],
        'from' => [],
        'join' => [],
        'where' => [],
        'groupBy' => [],
        'having' => [],
        'order' => [],
        'union' => [],
        'unionOrder' => [],
    ];
    
    /**
     * @var bool Whether to use DISTINCT
     */
    protected bool $distinct = false;
    
    /**
     * @var string|null Lock clause
     */
    protected ?string $lock = null;
    
    /**
     * @var array Query log
     */
    protected ?array $queryLog = null;
    
    
    /**
     * Constructor del Query Builder
     */
    public function __construct(PDO $connection, string $table, string $modelClass)
    {
        $this->connection = $connection;
        $this->table = $table;
        $this->modelClass = $modelClass;
    }
    
    /**
     * Quote an identifier (table name, column name, etc.)
     * 
     * @param string $identifier
     * @return string
     */
    protected function quoteIdentifier(string $identifier): string
    {
        // Si ya está quoted, devolverlo tal como está
        if (strpos($identifier, '`') !== false || strpos($identifier, '"') !== false) {
            return $identifier;
        }
        
        // Casos especiales que no necesitan quoting
        if ($identifier === '*' || $identifier === 'COUNT(*)' || strpos($identifier, 'COUNT(') === 0) {
            return $identifier;
        }
        
        // Si contiene un punto (tabla.columna), quote ambas partes
        if (strpos($identifier, '.') !== false) {
            $parts = explode('.', $identifier, 2);
            return '`' . $parts[0] . '`.`' . $parts[1] . '`';
        }
        
        // Quote simple identifier
        return '`' . $identifier . '`';
    }
    
    /**
     * Add a binding to the query.
     *
     * @param mixed $value
     * @param string $type
     * @return $this
     */
    public function addBinding($value, string $type = 'where'): static
    {
        if (is_array($value)) {
            $this->bindings[$type] = array_merge($this->bindings[$type], $value);
        } else {
            $this->bindings[$type][] = $value;
        }
        
        return $this;
    }
    
    /**
     * Get the current query value bindings.
     *
     * @return array
     */
    public function getBindings(): array
    {
        $bindings = array_merge(...array_values($this->bindings));
        
        // Convertir objetos DateTime a string
        return array_map(function($binding) {
            if ($binding instanceof \DateTime || $binding instanceof \DateTimeInterface) {
                return $binding->format('Y-m-d H:i:s');
            }
            return $binding;
        }, $bindings);
    }
    
    /**
     * Get the raw array of bindings.
     *
     * @return array
     */
    public function getRawBindings(): array
    {
        return $this->bindings;
    }
    
    /**
     * Get the query builder instance (for compatibility with Eloquent relationships)
     *
     * @return $this
     */
    public function getQuery(): static
    {
        return $this;
    }
    
    /**
     * Get the columns property (for compatibility with Eloquent relationships)
     *
     * @return array
     */
    public function getColumns(): array
    {
        return $this->columns;
    }
    
    /**
     * Apply scopes to the query (for compatibility with Eloquent relationships)
     *
     * @return $this
     */
    public function applyScopes(): static
    {
        return $this;
    }
    
    /**
     * Add select columns to the query (for compatibility with Eloquent relationships)
     *
     * @param array $columns
     * @return $this
     */
    public function addSelect(array $columns): static
    {
        $this->columns = array_merge($this->columns, $columns);
        return $this;
    }
    
    /**
     * Get the models from the query results (for compatibility with Eloquent relationships)
     *
     * @return array
     */
    public function getModels(): array
    {
        $results = $this->get();
        return $results->all();
    }
    
    /**
     * Eager load the relationships for the given models (for compatibility with Eloquent relationships)
     *
     * @param array $models
     * @return array
     */
    public function eagerLoadRelations(array $models): array
    {
        if (empty($models) || empty($this->with)) {
            return $models;
        }

        // Group relationships by type for efficient loading
        $relations = $this->groupRelationsByType();
        
        foreach ($relations as $relationName => $relationData) {
            $models = $this->loadRelation($models, $relationName, $relationData);
        }

        return $models;
    }
    
    /**
     * Group relations by type for efficient loading
     *
     * @return array
     */
    protected function groupRelationsByType(): array
    {
        $grouped = [];
        
        foreach ($this->with as $relation) {
            if (is_string($relation)) {
                $grouped[$relation] = ['type' => 'simple', 'callback' => null];
            } elseif (is_array($relation)) {
                $relationName = array_key_first($relation);
                $callback = $relation[$relationName];
                $grouped[$relationName] = ['type' => 'constrained', 'callback' => $callback];
            }
        }
        
        return $grouped;
    }
    
    /**
     * Load a specific relation for the given models
     *
     * @param array $models
     * @param string $relationName
     * @param array $relationData
     * @return array
     */
    protected function loadRelation(array $models, string $relationName, array $relationData): array
    {
        if (empty($models)) {
            return $models;
        }

        // Get the first model to determine the relation type
        $firstModel = reset($models);
        if (!method_exists($firstModel, $relationName)) {
            return $models;
        }

        // Create the relation instance
        $relation = $firstModel->$relationName();
        
        // Apply constraints if callback is provided
        if ($relationData['callback'] && is_callable($relationData['callback'])) {
            $relationData['callback']($relation);
        }

        // Load the relation data
        $relation->addEagerConstraints($models);
        $results = $relation->get();
        
        // Match results to models
        return $relation->match($models, $results, $relationName);
    }
    
    /**
     * Determine which columns should be selected (for compatibility with Eloquent relationships)
     *
     * @param array $columns
     * @return array
     */
    public function shouldSelect(array $columns): array
    {
        if (empty($this->columns) || in_array('*', $this->columns)) {
            return $columns;
        }
        
        return $this->columns;
    }
    
    /**
     * Get the whereIn method name for the given model and key (for compatibility with Eloquent relationships)
     *
     * @param mixed $model
     * @param string $key
     * @return string
     */
    public function whereInMethod($model, string $key): string
    {
        return 'whereIn';
    }
    
    /**
     * Get the keys from an array of models (for compatibility with Eloquent relationships)
     *
     * @param array $models
     * @param string $key
     * @return array
     */
    public function getKeys(array $models, string $key): array
    {
        $keys = [];
        
        foreach ($models as $model) {
            if (is_object($model) && isset($model->$key)) {
                $keys[] = $model->$key;
            } elseif (is_array($model) && isset($model[$key])) {
                $keys[] = $model[$key];
            }
        }
        
        return array_unique($keys);
    }
    
    /**
     * Agrega una condición WHERE
     */
    public function where(string|\Closure $column, mixed $operator = null, mixed $value = null): static
    {
        // Si es un closure, es una subconsulta
        if ($column instanceof \Closure) {
            $this->wheres[] = [
                'type' => 'where',
                'column' => null,
                'operator' => null,
                'value' => null,
                'boolean' => 'and',
                'query' => $column
            ];
            return $this;
        }
        
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'where',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'and'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Agrega una condición OR WHERE
     */
    public function orWhere(string|\Closure $column, mixed $operator = null, mixed $value = null): static
    {
        // Si es un closure, es una subconsulta
        if ($column instanceof \Closure) {
            $this->orWheres[] = [
                'type' => 'orWhere',
                'column' => null,
                'operator' => null,
                'value' => null,
                'boolean' => 'or',
                'query' => $column
            ];
            return $this;
        }
        
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->orWheres[] = [
            'type' => 'orWhere',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'or'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Add a "where in" clause to the query.
     *
     * @param string $column
     * @param mixed $values
     * @param string $boolean
     * @param bool $not
     * @return $this
     */
    public function whereIn(string $column, $values, string $boolean = 'and', bool $not = false): static
    {
        $type = $not ? 'whereNotIn' : 'whereIn';
        
        $this->wheres[] = [
            'type' => $type,
            'column' => $column,
            'values' => $values,
            'boolean' => $boolean
        ];
        
        $this->addBinding($values, 'where');
        
        return $this;
    }
    
    /**
     * Add a "where not in" clause to the query.
     *
     * @param string $column
     * @param mixed $values
     * @param string $boolean
     * @return $this
     */
    public function whereNotIn(string $column, $values, string $boolean = 'and'): static
    {
        return $this->whereIn($column, $values, $boolean, true);
    }
    
    /**
     * Add a "where between" clause to the query.
     *
     * @param string $column
     * @param array $values
     * @param string $boolean
     * @param bool $not
     * @return $this
     */
    public function whereBetween(string $column, array $values, string $boolean = 'and', bool $not = false): static
    {
        $type = $not ? 'whereNotBetween' : 'whereBetween';
        
        $this->wheres[] = [
            'type' => $type,
            'column' => $column,
            'values' => $values,
            'boolean' => $boolean
        ];
        
        $this->addBinding($values, 'where');
        
        return $this;
    }
    
    /**
     * Add a "where not between" clause to the query.
     *
     * @param string $column
     * @param array $values
     * @param string $boolean
     * @return $this
     */
    public function whereNotBetween(string $column, array $values, string $boolean = 'and'): static
    {
        return $this->whereBetween($column, $values, $boolean, true);
    }
    
    /**
     * Add a "where null" clause to the query.
     *
     * @param string $column
     * @param string $boolean
     * @param bool $not
     * @return $this
     */
    public function whereNull(string $column, string $boolean = 'and', bool $not = false): static
    {
        $type = $not ? 'whereNotNull' : 'whereNull';
        
        $this->wheres[] = [
            'type' => $type,
            'column' => $column,
            'boolean' => $boolean
        ];
        
        return $this;
    }
    
    /**
     * Add a "where not null" clause to the query.
     *
     * @param string $column
     * @param string $boolean
     * @return $this
     */
    public function whereNotNull(string $column, string $boolean = 'and'): static
    {
        return $this->whereNull($column, $boolean, true);
    }
    
    /**
     * Add a "where exists" clause to the query.
     *
     * @param callable $callback
     * @param string $boolean
     * @param bool $not
     * @return $this
     */
    public function whereExists(callable $callback, string $boolean = 'and', bool $not = false): static
    {
        $type = $not ? 'whereNotExists' : 'whereExists';
        
        $query = new static($this->connection, '', '');
        $callback($query);
        
        $this->wheres[] = [
            'type' => $type,
            'query' => $query,
            'boolean' => $boolean
        ];
        
        return $this;
    }
    
    /**
     * Add a "where not exists" clause to the query.
     *
     * @param callable $callback
     * @param string $boolean
     * @return $this
     */
    public function whereNotExists(callable $callback, string $boolean = 'and'): static
    {
        return $this->whereExists($callback, $boolean, true);
    }
    
    /**
     * Add a "where column" clause to the query.
     *
     * @param string $first
     * @param string $operator
     * @param string $second
     * @param string $boolean
     * @return $this
     */
    public function whereColumn(string $first, string $operator, string $second, string $boolean = 'and'): static
    {
        $this->wheres[] = [
            'type' => 'whereColumn',
            'first' => $first,
            'operator' => $operator,
            'second' => $second,
            'boolean' => $boolean
        ];
        
        return $this;
    }
    
    /**
     * Add a "where raw" clause to the query.
     *
     * @param string $sql
     * @param array $bindings
     * @param string $boolean
     * @return $this
     */
    public function whereRaw(string $sql, array $bindings = [], string $boolean = 'and'): static
    {
        $this->wheres[] = [
            'type' => 'whereRaw',
            'sql' => $sql,
            'boolean' => $boolean
        ];
        
        if (!empty($bindings)) {
            $this->addBinding($bindings, 'where');
        }
        
        return $this;
    }
    
    /**
     * Agrega un grupo de condiciones WHERE anidadas
     */
    public function whereGroup(callable $callback): static
    {
        $query = new static($this->connection, $this->table, $this->modelClass);
        $callback($query);
        
        $this->whereGroups[] = [
            'type' => 'whereGroup',
            'conditions' => array_merge($query->wheres, $query->orWheres),
            'boolean' => 'and'
        ];
        
        // Agregar los bindings del subquery
        $this->addBinding($query->getBindings(), 'where');
        
        return $this;
    }
    
    /**
     * Agrega una condición WHERE LIKE
     */
    public function whereLike(string $column, string $value): static
    {
        return $this->where($column, 'LIKE', $value);
    }
    
    /**
     * Add a "where contains" clause to the query (LIKE with % wildcards)
     *
     * @param string $column
     * @param string $value
     * @return $this
     */
    public function whereContains(string $column, string $value): static
    {
        return $this->where($column, 'LIKE', "%{$value}%");
    }
    
    /**
     * Add a "where starts with" clause to the query (LIKE with % at end)
     *
     * @param string $column
     * @param string $value
     * @return $this
     */
    public function whereStartsWith(string $column, string $value): static
    {
        return $this->where($column, 'LIKE', "{$value}%");
    }
    
    /**
     * Add a "where ends with" clause to the query (LIKE with % at start)
     *
     * @param string $column
     * @param string $value
     * @return $this
     */
    public function whereEndsWith(string $column, string $value): static
    {
        return $this->where($column, 'LIKE', "%{$value}");
    }
    
    
    
    
    /**
     * Agrega ordenamiento
     */
    public function orderBy(string $column, string $direction = 'ASC'): static
    {
        $this->orders[] = [
            'column' => $column,
            'direction' => strtoupper($direction)
        ];
        
        return $this;
    }
    
    /**
     * Agrega ordenamiento descendente
     */
    public function orderByDesc(string $column): static
    {
        return $this->orderBy($column, 'DESC');
    }
    
    /**
     * Ordena por la columna de timestamp más reciente (created_at por defecto)
     */
    public function latest(string $column = 'created_at'): static
    {
        return $this->orderBy($column, 'DESC');
    }
    
    /**
     * Aplica una condición WHERE basada en la existencia de una relación
     * Para compatibilidad con Eloquent - simplificado para este caso de uso
     */
    public function whereHas(string $relation, callable $callback = null): static
    {
        // Para este caso específico, simplemente retornamos this
        // En una implementación completa, esto manejaría las relaciones
        // Por ahora, asumimos que la relación existe
        return $this;
    }
    
    /**
     * Establece el límite de registros
     */
    public function limit(int $limit): static
    {
        $this->limit = $limit;
        return $this;
    }
    
    /**
     * Alias para limit() - para compatibilidad con Eloquent
     */
    public function take(int $limit): static
    {
        return $this->limit($limit);
    }
    
    /**
     * Obtiene una sola columna de los resultados
     */
    public function pluck(string $column, string $key = null): Collection
    {
        // Si se especifica una key, usar esa columna como clave
        if ($key !== null) {
            $this->columns = [$key, $column];
        } else {
            $this->columns = [$column];
        }
        
        $results = $this->get();
        
        if ($key !== null) {
            // Crear array asociativo con key => column
            $plucked = [];
            foreach ($results as $result) {
                $plucked[$result->$key] = $result->$column;
            }
            return Collection::make($plucked);
        } else {
            // Crear array simple con solo los valores de la columna
            $plucked = [];
            foreach ($results as $result) {
                $plucked[] = $result->$column;
            }
            return Collection::make($plucked);
        }
    }
    
    /**
     * Establece el offset para paginación
     */
    public function offset(int $offset): static
    {
        $this->offset = $offset;
        return $this;
    }
    
    /**
     * Establece las columnas a seleccionar
     */
    public function select(array|string $columns = ['*']): static
    {
        $this->columns = is_array($columns) ? $columns : [$columns];
        return $this;
    }
    
    /**
     * Ejecuta la consulta y devuelve una Collection
     */
    public function get(): Collection
    {
        $sql = $this->toSql();
        $bindings = $this->getBindings();
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($bindings);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Convertir cada resultado en una instancia del modelo
        $models = [];
        foreach ($results as $row) {
            $model = new $this->modelClass();
            $model->exists = true; // Marcar como existente ANTES de fill
            $model->fill($row);
            $model->syncOriginal(); // Sincronizar con los valores originales
            
            // Cargar relaciones si están especificadas
            if (!empty($this->with)) {
                $this->loadRelations($model);
            }
            
            $models[] = $model;
        }
        
        return Collection::make($models);
    }
    
    /**
     * Obtiene todos los registros de la tabla
     * Equivalente a get() pero más semánticamente claro
     */
    public function all(): Collection
    {
        return $this->get();
    }
    
    /**
     * Ejecuta la consulta y devuelve el primer resultado
     */
    public function first(): ?object
    {
        // Clonar el builder para no mutar el original
        $query = clone $this;
        $query->limit(1);
        $results = $query->get();
        
        return $results->first();
    }
    
    /**
     * Busca un modelo por su ID
     */
    public function find($id): ?object
    {
        // Clonar el builder para no mutar el original
        $query = clone $this;
        $query->where('id', '=', $id);
        return $query->first();
    }
    
    /**
     * Ejecuta la consulta y devuelve el número de registros
     */
    public function count(): int
    {
        $originalColumns = $this->columns;
        $this->columns = ['COUNT(*) as count'];
        
        $sql = $this->toSql();
        $bindings = $this->getBindings();
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($bindings);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Restaurar columnas originales
        $this->columns = $originalColumns;
        
        return (int) $result['count'];
    }
    
    /**
     * Verifica si existen registros que cumplan las condiciones
     */
    public function exists(): bool
    {
        return $this->count() > 0;
    }
    
    /**
     * Genera la consulta SQL
     */
    public function toSql(): string
    {
        // Quote columns and table
        $quotedColumns = array_map([$this, 'quoteIdentifier'], $this->columns);
        $quotedTable = $this->quoteIdentifier($this->table);
        
        $selectClause = "SELECT ";
        if (isset($this->distinct) && $this->distinct) {
            $selectClause .= "DISTINCT ";
        }
        $sql = $selectClause . implode(', ', $quotedColumns) . " FROM {$quotedTable}";
        
        // Add JOIN clauses
        if (!empty($this->joins)) {
            foreach ($this->joins as $join) {
                if ($join instanceof JoinClause) {
                    $sql .= " " . $join->toSql();
                } else {
                    $quotedTable = $this->quoteIdentifier($join['table']);
                    $quotedFirst = $this->quoteIdentifier($join['first']);
                    $quotedSecond = $this->quoteIdentifier($join['second']);
                    $sql .= " {$join['type']} JOIN {$quotedTable} ON {$quotedFirst} {$join['operator']} {$quotedSecond}";
                }
            }
        }
        
        $whereClause = $this->buildWhereClause();
        if ($whereClause) {
            $sql .= " WHERE " . $whereClause;
        }
        
        // Add GROUP BY clause
        if (!empty($this->bindings['groupBy'])) {
            $groupByClause = $this->buildGroupByClause();
            $sql .= " GROUP BY " . $groupByClause;
        }
        
        // Add HAVING clause
        if (!empty($this->bindings['having'])) {
            $havingClause = $this->buildHavingClause();
            $sql .= " HAVING " . $havingClause;
        }
        
        if (!empty($this->orders)) {
            $orderClause = $this->buildOrderClause();
            $sql .= " ORDER BY " . $orderClause;
        }
        
        if ($this->limit !== null) {
            $sql .= " LIMIT " . $this->limit;
        }
        
        if ($this->offset > 0) {
            $sql .= " OFFSET " . $this->offset;
        }
        
        return $sql;
    }
    
    
    /**
     * Construye la cláusula WHERE
     */
    protected function buildWhereClause(): string
    {
        $conditions = [];
        
        // Condiciones WHERE normales
        foreach ($this->wheres as $where) {
            $condition = $this->buildWhereCondition($where);
            if ($condition) {
                $conditions[] = $condition;
            }
        }
        
        // Condiciones OR WHERE
        foreach ($this->orWheres as $where) {
            $condition = $this->buildWhereCondition($where);
            if ($condition) {
                $conditions[] = "OR " . $condition;
            }
        }
        
        // Grupos de condiciones WHERE
        foreach ($this->whereGroups as $group) {
            $groupConditions = [];
            foreach ($group['conditions'] as $condition) {
                $groupCondition = $this->buildWhereCondition($condition);
                if ($groupCondition) {
                    $groupConditions[] = $groupCondition;
                }
            }
            
            if (!empty($groupConditions)) {
                $conditions[] = "(" . implode(" AND ", $groupConditions) . ")";
            }
        }
        
        // Unir las condiciones de manera inteligente
        if (empty($conditions)) {
            return '';
        }
        
        $result = $conditions[0];
        for ($i = 1; $i < count($conditions); $i++) {
            $current = $conditions[$i];
            // Si la condición actual empieza con OR, no agregar AND
            if (strpos($current, 'OR ') === 0) {
                $result .= " " . $current;
            } else {
                $result .= " AND " . $current;
            }
        }
        
        return $result;
    }
    
    /**
     * Construye una condición WHERE individual
     */
    protected function buildWhereCondition(array $where): string
    {
        // Manejar closures (subconsultas)
        if (isset($where['query']) && $where['query'] instanceof \Closure) {
            $subQuery = new static($this->connection, $this->table, $this->modelClass);
            $subQuery->columns = $this->columns;
            $where['query']($subQuery);
            // Agregar bindings de la subconsulta al QueryBuilder principal
            $this->addBinding($subQuery->getBindings(), 'where');
            return "({$subQuery->toSql()})";
        }
        
        $column = $where['column'] ?? '';
        if (empty($column)) {
            return '';
        }
        
        $column = $this->quoteIdentifier($column);
        $operator = $where['operator'] ?? '=';
        
        switch ($where['type']) {
            case 'where':
                return "{$column} {$operator} ?";
                
            case 'orWhere':
                return "{$column} {$operator} ?";
                
            case 'whereIn':
                $count = count($where['values']);
                if ($count === 0) {
                    return "{$column} IN (NULL)"; // No hay valores, siempre falso
                }
                $placeholders = str_repeat('?,', $count - 1) . '?';
                return "{$column} IN ({$placeholders})";
                
            case 'whereNotIn':
                $count = count($where['values']);
                if ($count === 0) {
                    return "{$column} NOT IN (NULL)"; // No hay valores, siempre verdadero
                }
                $placeholders = str_repeat('?,', $count - 1) . '?';
                return "{$column} NOT IN ({$placeholders})";
                
            case 'whereNull':
                return "{$column} IS NULL";
                
            case 'whereNotNull':
                return "{$column} IS NOT NULL";
                
            case 'whereBetween':
                return "{$column} BETWEEN ? AND ?";
                
            case 'whereNotBetween':
                return "{$column} NOT BETWEEN ? AND ?";
                
            case 'whereDate':
                return "DATE({$column}) {$operator} ?";
                
            case 'whereTime':
                return "TIME({$column}) {$operator} ?";
                
            case 'whereYear':
                return "YEAR({$column}) {$operator} ?";
                
            case 'whereMonth':
                return "MONTH({$column}) {$operator} ?";
                
            case 'whereDay':
                return "DAY({$column}) {$operator} ?";
                
            case 'whereExists':
                return "{$boolean} EXISTS (" . $where['query']->toSql() . ")";
                
            case 'whereNotExists':
                return "{$boolean} NOT EXISTS (" . $where['query']->toSql() . ")";
                
            case 'whereColumn':
                $first = $this->quoteIdentifier($where['first']);
                $operator = $where['operator'];
                $second = $this->quoteIdentifier($where['second']);
                return "{$boolean} {$first} {$operator} {$second}";
                
            case 'whereRaw':
                return "{$boolean} " . $where['sql'];
                
            default:
                return '';
        }
    }
    
    /**
     * Construye la cláusula ORDER BY
     */
    protected function buildOrderClause(): string
    {
        $orders = [];
        
        foreach ($this->orders as $order) {
            $quotedColumn = $this->quoteIdentifier($order['column']);
            $orders[] = "{$quotedColumn} {$order['direction']}";
        }
        
        return implode(', ', $orders);
    }
    
    /**
     * Construye la cláusula GROUP BY
     */
    protected function buildGroupByClause(): string
    {
        $groups = [];
        
        foreach ($this->bindings['groupBy'] as $group) {
            $quotedGroup = $this->quoteIdentifier($group);
            $groups[] = $quotedGroup;
        }
        
        return implode(', ', $groups);
    }
    
    /**
     * Construye la cláusula HAVING
     */
    protected function buildHavingClause(): string
    {
        $conditions = [];
        
        foreach ($this->bindings['having'] as $having) {
            if (isset($having['type']) && $having['type'] === 'raw') {
                $conditions[] = $having['sql'];
            } else {
                $quotedColumn = $this->quoteIdentifier($having['column']);
                $conditions[] = "{$quotedColumn} {$having['operator']} ?";
            }
        }
        
        return implode(' AND ', $conditions);
    }
    
    /**
     * Especificar relaciones a cargar
     * 
     * @param array|string $relations
     * @return $this
     */
    public function with($relations): self
    {
        if (is_string($relations)) {
            $relations = [$relations];
        }
        
        $this->with = array_merge($this->with, $relations);
        return $this;
    }
    
    /**
     * Obtener las relaciones configuradas
     * 
     * @return array
     */
    public function getWith(): array
    {
        return $this->with;
    }
    
    /**
     * Obtener la instancia del modelo
     * 
     * @return object
     */
    public function getModel(): object
    {
        if ($this->model === null) {
            $this->model = new $this->modelClass();
        }
        return $this->model;
    }
    
    /**
     * Obtener el nombre de la tabla
     * 
     * @return string
     */
    public function getTable(): string
    {
        return $this->table;
    }
    
    /**
     * Obtener la clave foránea
     * 
     * @return string
     */
    public function getForeignKey(): string
    {
        return 'id';
    }
    
    /**
     * Obtener la clave relacionada
     * 
     * @return string
     */
    public function getRelatedKey(): string
    {
        return 'id';
    }
    
    /**
     * Crear una nueva instancia del QueryBuilder
     * 
     * @return self
     */
    public function newQuery(): self
    {
        return new self($this->connection, $this->table, $this->modelClass);
    }
    
    /**
     * Cargar relaciones en el modelo
     * 
     * @param object $model
     * @return void
     */
    protected function loadRelations(object $model): void
    {
        foreach ($this->with as $relation) {
            if (is_string($relation)) {
                // Relación simple - ejecutar y obtener resultados
                $this->loadSingleRelation($model, $relation);
            } elseif (is_array($relation)) {
                // Relación con callback (ej: 'notificaciones' => function($query) {...})
                $relationName = array_key_first($relation);
                $callback = $relation[$relationName];
                
                $this->loadSingleRelation($model, $relationName, $callback);
            }
        }
    }
    
    /**
     * Cargar una relación individual
     * 
     * @param object $model
     * @param string $relationName
     * @param callable|null $callback
     * @return void
     */
    protected function loadSingleRelation(object $model, string $relationName, ?callable $callback = null): void
    {
        if (!method_exists($model, $relationName)) {
            return;
        }
        
        try {
            $query = $model->$relationName();
            
            // Aplicar callback si existe
            if ($callback && is_callable($callback)) {
                $callback($query);
            }
            
            // Ejecutar la consulta y obtener resultados
            $results = $this->executeRelationQuery($query);
            
            // Asignar los resultados al modelo
            $model->$relationName = $results;
            
        } catch (\Exception $e) {
            // En caso de error, asignar null o array vacío según el tipo de relación
            $model->$relationName = $this->getDefaultRelationValue($relationName);
        }
    }
    
    /**
     * Ejecutar consulta de relación y obtener resultados
     * 
     * @param mixed $query
     * @return mixed
     */
    protected function executeRelationQuery($query)
    {
        // Si es un QueryBuilder, ejecutar get()
        if (method_exists($query, 'get')) {
            return $query->get();
        }
        
        // Si es una relación de Eloquent, ejecutar get()
        if (method_exists($query, 'getResults')) {
            return $query->getResults();
        }
        
        // Si ya es un resultado, devolverlo tal como está
        return $query;
    }
    
    /**
     * Obtener valor por defecto para una relación en caso de error
     * 
     * @param string $relationName
     * @return mixed
     */
    protected function getDefaultRelationValue(string $relationName): mixed
    {
        // Determinar si es una relación "hasMany" o "belongsToMany" por el nombre
        $pluralRelations = ['roles', 'permissions', 'notifications', 'audits', 'sessions'];
        
        if (in_array(strtolower($relationName), $pluralRelations)) {
            return []; // Array vacío para relaciones múltiples
        }
        
        return null; // null para relaciones singulares
    }
    
    /**
     * Save the model to the database
     * This method is called by the Model's save() method
     */
    public function save(): bool
    {
        // This method should not be called directly on QueryBuilder
        // It's meant to be called on the Model instance
        throw new \BadMethodCallException('save() method should be called on Model instance, not QueryBuilder');
    }
    
    /**
     * Add a join clause to the query
     * 
     * @param string $table
     * @param string $first
     * @param string $operator
     * @param string $second
     * @param string $type
     * @return self
     */
    public function join(string $table, string $first, string $operator, string $second, string $type = 'inner'): self
    {
        $this->joins[] = [
            'type' => strtoupper($type), // INNER/LEFT/RIGHT
            'table' => $table,
            'first' => $first,
            'operator' => $operator,
            'second' => $second
        ];
        
        return $this;
    }
    
    /**
     * Add a join clause with a closure for complex conditions
     * 
     * @param string $table
     * @param callable $callback
     * @param string $type
     * @return self
     */
    public function joinWhere(string $table, callable $callback, string $type = 'inner'): self
    {
        $join = new JoinClause($this, $type, $table);
        $callback($join);
        
        $this->joins[] = $join;
        
        return $this;
    }
    
    /**
     * Add a left join clause with a closure for complex conditions
     * 
     * @param string $table
     * @param callable $callback
     * @return self
     */
    public function leftJoinWhere(string $table, callable $callback): self
    {
        return $this->joinWhere($table, $callback, 'left');
    }
    
    /**
     * Add a right join clause with a closure for complex conditions
     * 
     * @param string $table
     * @param callable $callback
     * @return self
     */
    public function rightJoinWhere(string $table, callable $callback): self
    {
        return $this->joinWhere($table, $callback, 'right');
    }
    
    /**
     * Add a left join clause to the query
     * 
     * @param string $table
     * @param string $first
     * @param string $operator
     * @param string $second
     * @return self
     */
    public function leftJoin(string $table, string $first, string $operator, string $second): self
    {
        return $this->join($table, $first, $operator, $second, 'left');
    }
    
    /**
     * Add a right join clause to the query
     * 
     * @param string $table
     * @param string $first
     * @param string $operator
     * @param string $second
     * @return self
     */
    public function rightJoin(string $table, string $first, string $operator, string $second): self
    {
        return $this->join($table, $first, $operator, $second, 'right');
    }
    
    /**
     * Add a where date clause to the query
     * 
     * @param string $column
     * @param mixed $operator
     * @param mixed $value
     * @return self
     */
    public function whereDate(string $column, mixed $operator, mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        // Convertir DateTime a string si es necesario
        if ($value instanceof \DateTime) {
            $value = $value->format('Y-m-d');
        }
        
        $this->wheres[] = [
            'type' => 'whereDate',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'and'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Add a where time clause to the query
     * 
     * @param string $column
     * @param string $operator
     * @param mixed $value
     * @return self
     */
    public function whereTime(string $column, string $operator, mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'whereTime',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'and'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Add a where year clause to the query
     * 
     * @param string $column
     * @param string $operator
     * @param mixed $value
     * @return self
     */
    public function whereYear(string $column, string $operator, mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'whereYear',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'and'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Add a where month clause to the query
     * 
     * @param string $column
     * @param string $operator
     * @param mixed $value
     * @return self
     */
    public function whereMonth(string $column, string $operator, mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'whereMonth',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'and'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Add a where day clause to the query
     * 
     * @param string $column
     * @param string $operator
     * @param mixed $value
     * @return self
     */
    public function whereDay(string $column, string $operator, mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'whereDay',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'and'
        ];
        
        $this->addBinding($value, 'where');
        
        return $this;
    }
    
    /**
     * Paginate the results
     * 
     * @param int $perPage Number of items per page
     * @param int $page Current page number
     * @return Paginator Paginated results
     */
    public function paginate(int $perPage = 15, int $page = 1): Paginator
    {
        // Calcular offset
        $offset = ($page - 1) * $perPage;
        
        // Obtener el total de registros
        $totalQuery = $this->toSql();
        $totalQuery = "SELECT COUNT(*) as total FROM ({$totalQuery}) as count_table";
        
        $stmt = $this->connection->prepare($totalQuery);
        $stmt->execute($this->getBindings());
        $total = (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Clonar el builder para no mutar el original
        $paginatedQuery = clone $this;
        $paginatedQuery->limit($perPage);
        $paginatedQuery->offset($offset);
        
        $results = $paginatedQuery->get();
        
        // Calcular información de paginación
        $lastPage = (int) ceil($total / $perPage);
        $from = $offset + 1;
        $to = min($offset + $perPage, $total);
        
        return new Paginator([
            'data' => $results,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => $lastPage,
            'from' => $from,
            'to' => $to,
            'has_more_pages' => $page < $lastPage,
            'prev_page_url' => $page > 1 ? $page - 1 : null,
            'next_page_url' => $page < $lastPage ? $page + 1 : null,
        ]);
    }
    
    /**
     * Check if the model uses timestamps (for compatibility with Eloquent relationships)
     *
     * @return bool
     */
    public function usesTimestamps(): bool
    {
        return $this->model && method_exists($this->model, 'usesTimestamps') 
            ? $this->model->usesTimestamps() 
            : false;
    }
    
    /**
     * Add a distinct clause to the query
     */
    public function distinct($columns = null): static
    {
        if ($columns !== null) {
            $this->columns = is_array($columns) ? $columns : [$columns];
        }
        $this->distinct = true;
        return $this;
    }
    
    /**
     * Add a group by clause to the query
     */
    public function groupBy(...$groups): static
    {
        foreach ($groups as $group) {
            $this->bindings['groupBy'][] = $group;
        }
        return $this;
    }
    
    /**
     * Add a raw select clause to the query
     */
    public function selectRaw(string $expression, array $bindings = []): static
    {
        $this->columns = [$expression];
        $this->addBinding($bindings, 'select');
        return $this;
    }
    
    /**
     * Get a single column's value from the first result
     */
    public function value(string $column): mixed
    {
        $result = $this->first();
        return $result ? $result->$column : null;
    }
    
    /**
     * Add a having clause to the query
     */
    public function having(string $column, string $operator, mixed $value): static
    {
        $this->bindings['having'][] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value
        ];
        return $this;
    }
    
    /**
     * Add a raw having clause to the query
     */
    public function havingRaw(string $sql, array $bindings = []): static
    {
        $this->bindings['having'][] = [
            'type' => 'raw',
            'sql' => $sql,
            'bindings' => $bindings
        ];
        $this->addBinding($bindings, 'having');
        return $this;
    }
    
    /**
     * Get the SQL for the query with bindings
     */
    public function toRawSql(): string
    {
        $sql = $this->toSql();
        $bindings = $this->getBindings();
        
        foreach ($bindings as $binding) {
            $value = is_string($binding) ? "'$binding'" : $binding;
            $sql = preg_replace('/\?/', $value, $sql, 1);
        }
        
        return $sql;
    }
    
    /**
     * Add a subquery to count related records
     * 
     * @param string|array $relation The relation name(s) to count
     * @param string $as The alias for the count column
     * @return static
     */
    public function withCount($relation, string $as = null): static
    {
        if (is_string($relation)) {
            $relations = [$relation];
        } else {
            $relations = $relation;
        }

        foreach ($relations as $rel) {
            // If no alias specified, use relation name + '_count'
            $alias = $as ?: $rel . '_count';
            
            // Get the model to access relations
            $model = $this->getModel();
            
            // Check if the relation exists on the model
            if (!method_exists($model, $rel)) {
                throw new \InvalidArgumentException("Relation '{$rel}' not found on model " . get_class($model));
            }
            
            // Get relation instance to determine table and foreign key
            $relationInstance = $model->$rel();
            
            // Determine the related table and foreign key based on relation type
            $relatedTable = $relationInstance->getRelated()->getTable();
            
            // For BelongsToMany relations, we need to use the pivot table
            if ($relationInstance instanceof \App\Models\Relations\BelongsToMany) {
                $pivotTable = $relationInstance->getTable();
                $foreignPivotKey = $relationInstance->getQualifiedForeignPivotKeyName();
                $relatedPivotKey = $relationInstance->getQualifiedRelatedPivotKeyName();
                $parentKey = $this->getTable() . '.' . $model->getKeyName();
                $relatedKey = $relatedTable . '.' . $relationInstance->getRelated()->getKeyName();
                
                // Build the subquery for many-to-many
                $subquery = "(
                    SELECT COUNT(*) 
                    FROM {$pivotTable} 
                    INNER JOIN {$relatedTable} ON {$pivotTable}.{$relatedPivotKey} = {$relatedTable}.{$relatedKey}
                    WHERE {$pivotTable}.{$foreignPivotKey} = {$parentKey}
                ) as {$alias}";
            } else {
                // For other relations (HasMany, BelongsTo, etc.)
                $foreignKey = $relationInstance->getForeignKey();
                $localKey = $relationInstance->getLocalKey();
                
                // Build the subquery
                $subquery = "(
                    SELECT COUNT(*) 
                    FROM {$relatedTable} 
                    WHERE {$relatedTable}.{$foreignKey} = {$this->getTable()}.{$localKey}
                ) as {$alias}";
            }
            
            // Add to select columns
            if ($this->columns === ['*']) {
                $this->columns = [$this->getTable() . '.*', $subquery];
            } else {
                $this->columns[] = $subquery;
            }
        }
        
        return $this;
    }

    /**
     * Find a model by its primary key or throw an exception
     * 
     * @param mixed $id
     * @return object
     * @throws \Exception
     */
    public function findOrFail($id): object
    {
        $result = $this->find($id);
        
        if (!$result) {
            $modelClass = $this->getModel();
            throw new \Exception("No query results for model [{$modelClass}] with ID [{$id}]");
        }
        
        return $result;
    }

    /**
     * Get the first result of the query or throw an exception
     * 
     * @return object
     * @throws \Exception
     */
    public function firstOrFail(): object
    {
        $result = $this->first();
        
        if (!$result) {
            $modelClass = $this->getModel();
            throw new \Exception("No query results for model [{$modelClass}]");
        }
        
        return $result;
    }


    
}
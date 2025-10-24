<?php

declare(strict_types=1);

namespace App\Http\Support;

/**
 * Join Clause class for complex join conditions
 * Similar to Laravel's JoinClause
 */
class JoinClause
{
    /**
     * @var QueryBuilder The parent query builder
     */
    protected QueryBuilder $query;
    
    /**
     * @var string The join type
     */
    protected string $type;
    
    /**
     * @var string The table to join
     */
    protected string $table;
    
    /**
     * @var array The join conditions
     */
    protected array $conditions = [];
    
    /**
     * Constructor
     */
    public function __construct(QueryBuilder $query, string $type, string $table)
    {
        $this->query = $query;
        $this->type = strtoupper($type); // INNER/LEFT/RIGHT
        $this->table = $table;
    }
    
    /**
     * Add a basic where clause to the join
     *
     * @param string $column
     * @param mixed $operator
     * @param mixed $value
     * @param string $boolean
     * @return $this
     */
    public function on(string $column, mixed $operator, mixed $value = null, string $boolean = 'and'): static
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->conditions[] = [
            'type' => 'where',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => $boolean
        ];
        
        $this->query->addBinding($value, 'join');
        
        return $this;
    }
    
    /**
     * Add an "or on" clause to the join
     *
     * @param string $column
     * @param mixed $operator
     * @param mixed $value
     * @return $this
     */
    public function orOn(string $column, mixed $operator, mixed $value = null): static
    {
        return $this->on($column, $operator, $value, 'or');
    }
    
    /**
     * Add a "where in" clause to the join
     *
     * @param string $column
     * @param mixed $values
     * @param string $boolean
     * @param bool $not
     * @return $this
     */
    public function onIn(string $column, $values, string $boolean = 'and', bool $not = false): static
    {
        $type = $not ? 'whereNotIn' : 'whereIn';
        
        $this->conditions[] = [
            'type' => $type,
            'column' => $column,
            'values' => $values,
            'boolean' => $boolean
        ];
        
        $this->query->addBinding($values, 'join');
        
        return $this;
    }
    
    /**
     * Add a "where not in" clause to the join
     *
     * @param string $column
     * @param mixed $values
     * @param string $boolean
     * @return $this
     */
    public function onNotIn(string $column, $values, string $boolean = 'and'): static
    {
        return $this->onIn($column, $values, $boolean, true);
    }
    
    /**
     * Add a "where null" clause to the join
     *
     * @param string $column
     * @param string $boolean
     * @param bool $not
     * @return $this
     */
    public function onNull(string $column, string $boolean = 'and', bool $not = false): static
    {
        $type = $not ? 'whereNotNull' : 'whereNull';
        
        $this->conditions[] = [
            'type' => $type,
            'column' => $column,
            'boolean' => $boolean
        ];
        
        return $this;
    }
    
    /**
     * Add a "where not null" clause to the join
     *
     * @param string $column
     * @param string $boolean
     * @return $this
     */
    public function onNotNull(string $column, string $boolean = 'and'): static
    {
        return $this->onNull($column, $boolean, true);
    }
    
    /**
     * Get the join type
     */
    public function getType(): string
    {
        return $this->type;
    }
    
    /**
     * Get the table name
     */
    public function getTable(): string
    {
        return $this->table;
    }
    
    /**
     * Get the join conditions
     */
    public function getConditions(): array
    {
        return $this->conditions;
    }
    
    /**
     * Build the join clause SQL
     */
    public function toSql(): string
    {
        $sql = "{$this->type} JOIN {$this->table}";
        
        if (!empty($this->conditions)) {
            $sql .= " ON " . $this->buildConditions();
        }
        
        return $sql;
    }
    
    /**
     * Build the join conditions
     */
    protected function buildConditions(): string
    {
        $conditions = [];
        
        foreach ($this->conditions as $condition) {
            $conditionSql = $this->buildCondition($condition);
            if ($conditionSql) {
                $conditions[] = $conditionSql;
            }
        }
        
        return implode(' ', $conditions);
    }
    
    /**
     * Build a single condition
     */
    protected function buildCondition(array $condition): string
    {
        $column = $condition['column'];
        $boolean = $condition['boolean'] ?? 'and';
        
        switch ($condition['type']) {
            case 'where':
                $operator = $condition['operator'] ?? '=';
                return "{$boolean} {$column} {$operator} ?";
                
            case 'whereIn':
                $placeholders = str_repeat('?,', count($condition['values']) - 1) . '?';
                return "{$boolean} {$column} IN ({$placeholders})";
                
            case 'whereNotIn':
                $placeholders = str_repeat('?,', count($condition['values']) - 1) . '?';
                return "{$boolean} {$column} NOT IN ({$placeholders})";
                
            case 'whereNull':
                return "{$boolean} {$column} IS NULL";
                
            case 'whereNotNull':
                return "{$boolean} {$column} IS NOT NULL";
                
            default:
                return '';
        }
    }
}

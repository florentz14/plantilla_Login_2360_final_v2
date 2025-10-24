<?php

namespace App\Models;

use PDO;
use PDOException;
use PDOStatement;
use App\Core\Container;
use App\Http\Support\Database;
use App\Http\Support\QueryBuilder;
use App\Models\Concerns\HasRelationships;
use App\Models\Concerns\HasGlobalScopes;
use App\Http\Support\Str;
use App\Http\Support\Paginate;
use Closure;
use InvalidArgumentException;
use RuntimeException;

/**
 * Base Model class that provides common database operations
 */
abstract class Model
{
    use HasRelationships, HasGlobalScopes;
    /** @var string The database table name */
    protected string $table = '';
    
    /** @var string The primary key for the table */
    protected string $primaryKey = 'id';
    
    /** @var bool Indicates if the model exists in database */
    protected bool $exists = false;
    
    /** @var array The model's attributes */
    protected array $attributes = [];
    
    /** @var array The model's original attribute values */
    protected array $original = [];
    
    /** @var array The attributes that are mass assignable */
    protected array $fillable = [];
    
    /** @var array The attributes that should be hidden from arrays and JSON */
    protected array $hidden = [];
    
    /** @var array The attributes that should be cast to native types */
    protected array $casts = [];
    
    /** @var array The accessors to append to the model's array form */
    protected array $appends = [];
    
    /** @var PDO The database connection */
    protected static ?PDO $connection = null;
    
    /** @var Database The database instance */
    protected static ?Database $dbInstance = null;
    
    /**
     * The many to many relationship methods.
     *
     * @var array
     */
    public static $manyMethods = [
        'belongsToMany', 'morphToMany', 'morphedByMany',
        'hasMany', 'hasManyThrough', 'morphMany', 'morphToMany',
    ];
    
    /**
     * The name of the "created at" column.
     *
     * @var string
     */
    const CREATED_AT = 'created_at';

    /**
     * The name of the "updated at" column.
     *
     * @var string
     */
    const UPDATED_AT = 'updated_at';

    /**
     * Create a new model instance.
     *
     * @param  array  $attributes
     * @return void
     */
    public function __construct(array $attributes = [])
    {
        $this->bootIfNotBooted();
        $this->fill($attributes);
    }
    
    /**
     * Boot the model if it hasn't been booted yet
     */
    protected function bootIfNotBooted(): void
    {
        if (!isset($this->table)) {
            $this->table = $this->getTableNameFromClass();
        }
        
        if (static::$dbInstance === null) {
            static::$dbInstance = Database::getInstance();
            static::$connection = static::$dbInstance->getConnection();
        }
    }
    
    /**
     * Get the table name from the class name
     */
    protected function getTableNameFromClass(): string
    {
        $class = get_class($this);
        $class = class_basename($class);
        return strtolower($class) . 's';
    }
    
    /**
     * Fill the model with an array of attributes
     */
    public function fill(array $attributes): self
    {
        foreach ($attributes as $key => $value) {
            if ($this->isFillable($key)) {
                $this->setAttribute($key, $value);
            }
        }
        
        return $this;
    }
    
    /**
     * Determine if the given attribute may be mass assigned
     */
    protected function isFillable(string $key): bool
    {
        if (in_array($key, $this->fillable)) {
            return true;
        }
        
        return empty($this->fillable) && strpos($key, '_') !== 0;
    }
    
    /**
     * Set a given attribute on the model
     */
    public function setAttribute(string $key, $value): self
    {
        $this->attributes[$key] = $value;
        return $this;
    }
    
    /**
     * Get an attribute from the model
     */
    public function getAttribute(string $key)
    {
        if (array_key_exists($key, $this->attributes)) {
            return $this->getAttributeValue($key);
        }
        
        // Check for accessor
        if ($this->hasAccessor($key)) {
            return $this->getAccessorValue($key);
        }
        
        return null;
    }
    
    /**
     * Get a plain attribute (not a relationship)
     */
    protected function getAttributeValue(string $key)
    {
        $value = $this->getAttributeFromArray($key);
        
        if ($this->hasCast($key)) {
            return $this->castAttribute($key, $value);
        }
        
        return $value;
    }
    
    /**
     * Get an attribute from the $attributes array
     */
    protected function getAttributeFromArray(string $key)
    {
        return $this->attributes[$key] ?? null;
    }
    
    /**
     * Check if an accessor exists for the given key
     */
    protected function hasAccessor(string $key): bool
    {
        return method_exists($this, 'get' . Str::studly($key) . 'Attribute');
    }
    
    /**
     * Get the value of an accessor
     */
    protected function getAccessorValue(string $key)
    {
        $method = 'get' . Str::studly($key) . 'Attribute';
        return $this->$method();
    }
    
    /**
     * Determine whether an attribute should be cast to a native type
     */
    protected function hasCast(string $key): bool
    {
        return array_key_exists($key, $this->casts);
    }
    
    /**
     * Cast an attribute to a native PHP type
     */
    protected function castAttribute(string $key, $value)
    {
        $castType = $this->casts[$key];
        
        switch ($castType) {
            case 'int':
            case 'integer':
                return (int) $value;
            case 'real':
            case 'float':
            case 'double':
                return (float) $value;
            case 'string':
                return (string) $value;
            case 'bool':
            case 'boolean':
                return (bool) $value;
            case 'array':
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }
    
    /**
     * Get all of the current attributes on the model
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }
    public static function setConnection(PDO $connection): void
    {
        static::$connection = $connection;
        static::$dbInstance = null; // Reset the database instance
    }
    
    /**
     * Handle dynamic method calls into the model
     */
    public function __call(string $method, array $parameters)
    {
        return $this->newQuery()->$method(...$parameters);
    }
    
    /**
     * Handle dynamic static method calls into the model
     */
    public static function __callStatic(string $method, array $parameters)
    {
        return (new static)->$method(...$parameters);
    }
    
    /**
     * Convert the model to its string representation
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
    
    /**
     * Convert the model instance to JSON
     */
    public function toJson(int $options = 0): string
    {
        return json_encode($this->toArray(), $options);
    }
    
    /**
     * Convert the model instance to an array
     */
    public function toArray(): array
    {
        $attributes = $this->getAttributes();
        
        // Apply hidden attributes
        if (!empty($this->hidden)) {
            $attributes = array_diff_key($attributes, array_flip($this->hidden));
        }
        
        // Add appended attributes
        foreach ($this->appends as $key) {
            $attributes[$key] = $this->getAttribute($key);
        }
        
        return $attributes;
    }
    
    /**
     * Dynamically retrieve attributes on the model
     */
    public function __get(string $key)
    {
        return $this->getAttribute($key);
    }
    
    /**
     * Dynamically set attributes on the model
     */
    public function __set(string $key, $value): void
    {
        $this->setAttribute($key, $value);
    }
    
    /**
     * Determine if an attribute exists on the model
     */
    public function __isset(string $key): bool
    {
        return !is_null($this->getAttribute($key));
    }
    
    /**
     * Unset an attribute on the model
     */
    public function __unset(string $key): void
    {
        unset($this->attributes[$key]);
    }
    
    /**
     * Create a new instance of the given model
     */
    public function newInstance(array $attributes = []): self
    {
        return new static($attributes);
    }
    
    /**
     * Create a new model instance that is existing
     */
    public function newFromBuilder(array $attributes = []): self
    {
        $model = $this->newInstance([], true);
        $model->setRawAttributes((array) $attributes, true);
        return $model;
    }
    
    /**
     * Set the array of model attributes
     */
    public function setRawAttributes(array $attributes, bool $sync = false): self
    {
        $this->attributes = $attributes;
        
        if ($sync) {
            $this->syncOriginal();
        }
        
        return $this;
    }
    
    /**
     * Sync the original attributes with the current attributes
     */
    public function syncOriginal(): self
    {
        $this->original = $this->attributes;
        return $this;
    }
    
    /**
     * Get a new query builder for the model's table
     */
    public static function query(): \App\Http\Support\QueryBuilder
    {
        return (new static)->newQuery();
    }
    
    /**
     * Add a where clause to the query (static)
     */
    public static function where(string|callable $column, string $operator = null, mixed $value = null): \App\Http\Support\QueryBuilder
    {
        $query = (new static)->newQuery();
        
        if (is_callable($column)) {
            return $query->whereGroup($column);
        }
        
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        return $query->where($column, $operator, $value);
    }
    
    /**
     * Add an "or where" clause to the query (static)
     */
    public static function orWhere(string $column, string $operator, mixed $value = null): \App\Http\Support\QueryBuilder
    {
        return (new static)->newQuery()->orWhere($column, $operator, $value);
    }
    
    
    /**
     * Find a model by its primary key
     */
    public static function find($id, array $columns = ['*']): ?self
    {
        return static::where((new static)->getKeyName(), '=', $id)->first($columns);
    }
    
    /**
     * Find a model by its primary key or throw an exception
     */
    public static function findOrFail($id, array $columns = ['*']): self
    {
        $model = static::find($id, $columns);
        
        if (is_null($model)) {
            throw new \RuntimeException("No query results for model [" . static::class . "]");
        }
        
        return $model;
    }
    
    /**
     * Get the first record matching the attributes or create it
     */
    public static function firstOrCreate(array $attributes, array $values = []): self
    {
        if (!is_null($instance = (new static)->where($attributes)->first())) {
            return $instance;
        }
        
        return static::create(array_merge($attributes, $values));
    }
    
    /**
     * Create a new model instance and save it to the database
     */
    public static function create(array $attributes = []): self
    {
        $model = new static($attributes);
        $model->save();
        return $model;
    }
    
    /**
     * Save the model to the database
     */
    public function save(): bool
    {
        if ($this->exists) {
            return $this->performUpdate();
        } else {
            return $this->performInsert();
        }
    }
    
    /**
     * Update the model in the database
     */
    public function update(array $attributes = []): bool
    {
        return $this->fill($attributes)->save();
    }
    
    /**
     * Force update the model in the database (bypass exists check)
     */
    public function forceUpdate(array $attributes = []): bool
    {
        $this->fill($attributes);
        return $this->performUpdate();
    }
    
    /**
     * Perform an update on the model
     */
    protected function performUpdate(): bool
    {
        if (empty($this->getDirty())) {
            return true;
        }
        
        // Ensure connection is available
        if (static::$connection === null) {
            static::$dbInstance = Database::getInstance();
            static::$connection = static::$dbInstance->getConnection();
        }
        
        $dirty = $this->getDirty();
        $columns = array_keys($dirty);
        $values = array_values($dirty);
        
        $setClause = implode(' = ?, ', $columns) . ' = ?';
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->getKeyName()} = ?";
        
        $values[] = $this->getKey();
        
        $stmt = static::$connection->prepare($sql);
        $result = $stmt->execute($values);
        
        if ($result) {
            $this->syncOriginal();
        }
        
        return $result;
    }
    
    /**
     * Perform an insert on the model
     */
    protected function performInsert(): bool
    {
        $attributes = $this->getAttributes();
        
        // Excluir propiedades del modelo que no son de la base de datos
        $excludeProperties = ['exists', 'original', 'changes', 'timestamps'];
        $attributes = array_diff_key($attributes, array_flip($excludeProperties));
        
        if (empty($attributes)) {
            return true;
        }
        
        // Ensure connection is available
        if (static::$connection === null) {
            static::$dbInstance = Database::getInstance();
            static::$connection = static::$dbInstance->getConnection();
        }
        
        $columns = array_keys($attributes);
        $values = array_values($attributes);
        $placeholders = str_repeat('?,', count($values) - 1) . '?';
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") VALUES ({$placeholders})";
        
        $stmt = static::$connection->prepare($sql);
        $result = $stmt->execute($values);
        
        if ($result) {
            $this->setAttribute($this->getKeyName(), static::$connection->lastInsertId());
            $this->exists = true;
            $this->syncOriginal();
        }
        
        return $result;
    }
    
    /**
     * Get the model's dirty attributes
     */
    public function getDirty(): array
    {
        $dirty = [];
        
        foreach ($this->attributes as $key => $value) {
            if (!array_key_exists($key, $this->original) || $this->original[$key] !== $value) {
                $dirty[$key] = $value;
            }
        }
        
        return $dirty;
    }
    
    
    /**
     * Get the model's key name
     */
    public function getKeyName(): string
    {
        return $this->primaryKey;
    }
    
    /**
     * Get the model's key value
     */
    public function getKey()
    {
        return $this->getAttribute($this->getKeyName());
    }
    
    /**
     * Get a new query builder for the model's table
     */
    public function newQuery(): \App\Core\QueryBuilder
    {
        return new \App\Core\QueryBuilder(
            static::$connection,
            $this->table,
            static::class
        );
    }
    
    /**
     * Add a basic where clause to the query (instance method)
     */
    public function whereInstance(string $column, string $operator, mixed $value = null): \App\Http\Support\QueryBuilder
    {
        return $this->newQuery()->where($column, $operator, $value);
    }
    
    /**
     * Add an "or where" clause to the query (instance method)
     */
    public function orWhereInstance(string $column, string $operator, mixed $value = null): \App\Http\Support\QueryBuilder
    {
        return $this->newQuery()->orWhere($column, $operator, $value);
    }
    
    /**
     * Create a new collection instance (for compatibility with Eloquent relationships)
     *
     * @param array $items
     * @return \App\Models\Collection
     */
    public function newCollection(array $items = []): \App\Models\Collection
    {
        return new \App\Models\Collection($items);
    }
    
    /**
     * Create a new pivot model instance (for compatibility with Eloquent relationships)
     *
     * @param \App\Models\Model $parent
     * @param array $attributes
     * @param string $table
     * @param bool $exists
     * @return \App\Models\Relations\Pivot
     */
    public function newPivot(Model $parent, array $attributes, $table, $exists = false)
    {
        return new \App\Models\Relations\Pivot($parent, $attributes, $table, $exists);
    }
    
    /**
     * Set the table associated with the model (for compatibility with Eloquent relationships)
     *
     * @param string $table
     * @return void
     */
    public function setTable(string $table): void
    {
        $this->table = $table;
    }
    
    /**
     * Get the connection name for the model (for compatibility with Eloquent relationships)
     *
     * @return string|null
     */
    public function getConnectionName(): ?string
    {
        return static::$connectionName ?? null;
    }
    
    /**
     * Determine if the model uses timestamps (for compatibility with Eloquent relationships)
     *
     * @return bool
     */
    public function usesTimestamps(): bool
    {
        return $this->timestamps ?? false;
    }

    /**
     * Paginate the given query
     */
    public static function paginate(int $perPage = 15, int $page = null): array
    {
        if ($page === null) {
            $page = (int) ($_GET['page'] ?? 1);
        }
        
        $offset = ($page - 1) * $perPage;
        
        $query = (new static)->newQuery();
        $total = $query->count();
        
        $items = $query->limit($perPage)->offset($offset)->get();
        
        $lastPage = (int) ceil($total / $perPage);
        
        return [
            'data' => $items,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => $lastPage,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
            'has_more_pages' => $page < $lastPage,
            'prev_page_url' => $page > 1 ? "?page=" . ($page - 1) : null,
            'next_page_url' => $page < $lastPage ? "?page=" . ($page + 1) : null,
        ];
    }
    
}

/**
 * Helper function to get class basename
 */
if (!function_exists('class_basename')) {
    function class_basename($class): string
    {
        $class = is_object($class) ? get_class($class) : $class;
        return basename(str_replace('\\', '/', $class));
    }
}

<?php

namespace App\Models\Relations;

use App\Models\Model;
use App\Http\Support\Str;

class Pivot extends Model
{
    /**
     * The parent model of the relationship.
     *
     * @var \App\Models\Model
     */
    public $pivotParent;

    /**
     * The name of the foreign key column.
     *
     * @var string
     */
    protected $foreignKey;

    /**
     * The name of the "other key" column.
     *
     * @var string
     */
    protected $relatedKey;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Create a new pivot model instance.
     *
     * @param  \App\Models\Model  $parent
     * @param  array  $attributes
     * @param  string  $table
     * @param  bool  $exists
     * @return void
     */
    public function __construct(Model $parent, array $attributes, $table, $exists = false)
    {
        parent::__construct($attributes);

        $this->setTable($table);
        $connectionName = $parent->getConnectionName();
        if ($connectionName) {
            $this->setConnection($connectionName);
        }

        $this->pivotParent = $parent;
        $this->exists = $exists;
        $this->timestamps = $this->hasTimestampAttributes();
    }

    /**
     * Set the keys for a save update query.
     *
     * @param  \App\Core\QueryBuilder  $query
     * @return \App\Core\QueryBuilder
     */
    protected function setKeysForSaveQuery($query)
    {
        $query->where($this->foreignKey, $this->getAttribute($this->foreignKey));

        return $query->where($this->relatedKey, $this->getAttribute($this->relatedKey));
    }

    /**
     * Delete the pivot model record from the database.
     *
     * @return int
     */
    public function delete()
    {
        if (isset($this->attributes[$this->getKeyName()])) {
            return (int) parent::delete();
        }

        if ($this->fireModelEvent('deleting') === false) {
            return 0;
        }

        $query = $this->getDeleteQuery();

        $query->where([
            $this->foreignKey => $this->getAttribute($this->foreignKey),
            $this->relatedKey => $this->getAttribute($this->relatedKey),
        ]);

        $result = $query->delete() ? 1 : 0;

        $this->fireModelEvent('deleted', false);

        return $result;
    }

    /**
     * Get the query builder for a delete operation on the pivot.
     *
     * @return \App\Core\QueryBuilder
     */
    protected function getDeleteQuery()
    {
        return $this->newQuery()->from($this->table);
    }

    /**
     * Get the table associated with the model.
     *
     * @return string
     */
    public function getTable()
    {
        if (! isset($this->table)) {
            $this->setTable(str_replace(
                '\\', '', Str::snake(Str::singular(class_basename($this)))
            ));
        }

        return $this->table;
    }

    /**
     * Get the foreign key column name.
     *
     * @return string
     */
    public function getForeignKey()
    {
        return $this->foreignKey;
    }

    /**
     * Get the "related key" column name.
     *
     * @return string
     */
    public function getRelatedKey()
    {
        return $this->relatedKey;
    }

    /**
     * Get the "related key" column name.
     *
     * @return string
     */
    public function getOtherKey()
    {
        return $this->getRelatedKey();
    }

    /**
     * Set the key names for the pivot model instance.
     *
     * @param  string  $foreignKey
     * @param  string  $relatedKey
     * @return $this
     */
    public function setPivotKeys($foreignKey, $relatedKey)
    {
        $this->foreignKey = $foreignKey;
        $this->relatedKey = $relatedKey;

        return $this;
    }

    /**
     * Determine if the pivot model has timestamp attributes.
     *
     * @return bool
     */
    public function hasTimestampAttributes()
    {
        return $this->usesTimestamps() && 
               isset($this->attributes['created_at']) && 
               isset($this->attributes['updated_at']);
    }

    /**
     * Get the name of the "created at" column.
     *
     * @return string
     */
    public function getCreatedAtColumn()
    {
        return 'created_at';
    }

    /**
     * Get the name of the "updated at" column.
     *
     * @return string
     */
    public function getUpdatedAtColumn()
    {
        return 'updated_at';
    }

    /**
     * Get the queueable identity the job should be sent to.
     *
     * @return mixed
     */
    public function getQueueableId()
    {
        if (isset($this->attributes[$this->getKeyName()])) {
            return $this->getKey();
        }

        return sprintf(
            '%s:%s:%s:%s',
            $this->foreignKey, $this->getAttribute($this->foreignKey),
            $this->relatedKey, $this->getAttribute($this->relatedKey)
        );
    }

    /**
     * Get a new query to restore one or more models by their queueable IDs.
     *
     * @param  array|int  $ids
     * @return \App\Core\QueryBuilder
     */
    public function newQueryForRestoration($ids)
    {
        if (is_array($ids)) {
            return $this->newQueryForCollectionRestoration($ids);
        }

        if (! str_contains($ids, ':')) {
            return parent::newQueryForRestoration($ids);
        }

        $segments = explode(':', $ids);

        return $this->newQueryWithoutScopes()
                        ->where($segments[0], $segments[1])
                        ->where($segments[2], $segments[3]);
    }

    /**
     * Get a new query to restore multiple models by their queueable IDs.
     *
     * @param  array  $ids
     * @return \App\Core\QueryBuilder
     */
    protected function newQueryForCollectionRestoration(array $ids)
    {
        $query = $this->newQueryWithoutScopes();

        foreach ($ids as $id) {
            if (! str_contains($id, ':')) {
                $query = $this->newQueryForRestoration($id)->getQuery();
                continue;
            }

            $segments = explode(':', $id);

            $query->orWhere(function ($query) use ($segments) {
                return $query->where($segments[0], $segments[1])
                            ->where($segments[2], $segments[3]);
            });
        }

        return $query;
    }

    /**
     * Unset the pivot model attributes on the model.
     *
     * @return $this
     */
    public function unsetPivotAttributes()
    {
        unset($this->pivotParent);

        return $this;
    }
}

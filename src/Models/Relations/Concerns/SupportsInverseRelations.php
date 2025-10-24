<?php

namespace App\Models\Relations\Concerns;

/**
 * Trait for supporting inverse relationships
 */
trait SupportsInverseRelations
{
    /**
     * Set the foreign attributes for create.
     *
     * @param \App\Models\Model $model
     * @return void
     */
    protected function setForeignAttributesForCreate($model): void
    {
        $model->setAttribute($this->getForeignKeyName(), $this->getParentKey());
    }

    /**
     * Apply the inverse relation to the model.
     *
     * @param \App\Models\Model $model
     * @return void
     */
    protected function applyInverseRelationToModel($model): void
    {
        // This would be implemented for specific relationship types
        // For now, it's a placeholder for future implementation
    }

    /**
     * Get the foreign key name for the relationship.
     *
     * @return string
     */
    protected function getForeignKeyName(): string
    {
        return $this->foreignKey;
    }

    /**
     * Get the parent key value.
     *
     * @return mixed
     */
    protected function getParentKey()
    {
        return $this->parent->getAttribute($this->getLocalKeyName());
    }

    /**
     * Get the local key name for the relationship.
     *
     * @return string
     */
    protected function getLocalKeyName(): string
    {
        return $this->localKey ?? 'id';
    }

    /**
     * Create and return an un-saved instance of the related model.
     *
     * @param array $attributes
     * @return \App\Models\Model
     */
    public function make(array $attributes = []): \App\Models\Model
    {
        $instance = $this->related->newInstance($attributes);
        $this->setForeignAttributesForCreate($instance);
        $this->applyInverseRelationToModel($instance);
        
        return $instance;
    }

    /**
     * Create and return an un-saved instance of the related models.
     *
     * @param iterable $records
     * @return \App\Models\Collection
     */
    public function makeMany($records): \App\Models\Collection
    {
        $instances = $this->related->newCollection();

        foreach ($records as $record) {
            $instances->push($this->make($record));
        }

        return $instances;
    }
}

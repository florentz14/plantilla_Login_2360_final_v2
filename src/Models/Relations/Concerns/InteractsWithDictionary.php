<?php

namespace App\Models\Relations\Concerns;

/**
 * Trait for interacting with dictionary-based relationship matching
 */
trait InteractsWithDictionary
{
    /**
     * Build a dictionary keyed by the relation's foreign key.
     *
     * @param mixed $results
     * @return array
     */
    protected function buildDictionary($results): array
    {
        $dictionary = [];
        $foreignKey = $this->getForeignKeyName();

        foreach ($results as $result) {
            $key = $result->{$foreignKey};
            $dictionary[$key][] = $result;
        }

        return $dictionary;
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
     * Match the eagerly loaded results to their parents using dictionary.
     *
     * @param array $models
     * @param mixed $results
     * @param string $relation
     * @return array
     */
    protected function matchUsingDictionary(array $models, $results, string $relation): array
    {
        $dictionary = $this->buildDictionary($results);
        $localKey = $this->getLocalKeyName();

        foreach ($models as $model) {
            $key = $model->getAttribute($localKey);
            
            if (isset($dictionary[$key])) {
                $value = $dictionary[$key];
                $model->setRelation(
                    $relation, 
                    $this->isOneRelation() ? reset($value) : $this->related->newCollection($value)
                );
            }
        }

        return $models;
    }

    /**
     * Determine if this is a one-to-one relationship.
     *
     * @return bool
     */
    protected function isOneRelation(): bool
    {
        return $this instanceof \App\Models\Relations\HasOne || 
               $this instanceof \App\Models\Relations\BelongsTo;
    }

    /**
     * Get the local key name for the relationship.
     *
     * @return string
     */
    protected function getLocalKeyName(): string
    {
        return $this->localKey ?? $this->parentKey ?? 'id';
    }
}

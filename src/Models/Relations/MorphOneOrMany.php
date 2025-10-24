<?php

namespace App\Models\Relations;

use App\Models\Model;
use App\Core\QueryBuilder;
use App\Models\Relations\Concerns\InteractsWithDictionary;

abstract class MorphOneOrMany extends Relation
{
    use InteractsWithDictionary;

    /**
     * The foreign key of the parent model.
     *
     * @var string
     */
    protected $foreignKey;

    /**
     * The local key of the parent model.
     *
     * @var string
     */
    protected $localKey;

    /**
     * The type of the polymorphic relation.
     *
     * @var string
     */
    protected $morphType;

    /**
     * The type value of the polymorphic relation.
     *
     * @var string
     */
    protected $morphClass;

    /**
     * Create a new morph one or many relationship instance.
     *
     * @param \App\Core\QueryBuilder $query
     * @param \App\Models\Model $parent
     * @param string $type
     * @param string $id
     * @param string $localKey
     * @return void
     */
    public function __construct(QueryBuilder $query, Model $parent, $type, $id, $localKey)
    {
        $this->morphType = $type;
        $this->morphClass = $parent->getMorphClass();
        $this->localKey = $localKey;
        $this->foreignKey = $id;

        parent::__construct($query, $parent);
    }

    /**
     * Set the base constraints on the relation query.
     *
     * @return void
     */
    public function addConstraints()
    {
        if (static::$constraints) {
            $this->query->where($this->foreignKey, '=', $this->getParentKey())
                        ->where($this->morphType, '=', $this->morphClass);
        }
    }

    /**
     * Set the constraints for an eager load of the relation.
     *
     * @param array $models
     * @return void
     */
    public function addEagerConstraints(array $models)
    {
        $this->query->where($this->foreignKey, $this->getKeys($models, $this->localKey))
                    ->where($this->morphType, '=', $this->morphClass);
    }

    /**
     * Match the eagerly loaded results to their parents.
     *
     * @param array $models
     * @param \App\Core\QueryBuilder $results
     * @param string $relation
     * @return array
     */
    public function matchOne(array $models, $results, $relation)
    {
        return $this->matchOneOrMany($models, $results, $relation, 'one');
    }

    /**
     * Match the eagerly loaded results to their parents.
     *
     * @param array $models
     * @param \App\Core\QueryBuilder $results
     * @param string $relation
     * @return array
     */
    public function matchMany(array $models, $results, $relation)
    {
        return $this->matchOneOrMany($models, $results, $relation, 'many');
    }

    /**
     * Match the eagerly loaded results to their parents.
     *
     * @param array $models
     * @param \App\Core\QueryBuilder $results
     * @param string $relation
     * @param string $type
     * @return array
     */
    protected function matchOneOrMany(array $models, $results, $relation, $type)
    {
        $dictionary = $this->buildDictionary($results);

        foreach ($models as $model) {
            $key = $model->getAttribute($this->localKey);

            if (isset($dictionary[$key])) {
                $value = $dictionary[$key];
                $model->setRelation(
                    $relation, $type === 'one' ? reset($value) : $this->related->newCollection($value)
                );
            }
        }

        return $models;
    }

    /**
     * Get the value of the parent's local key.
     *
     * @return mixed
     */
    public function getParentKey()
    {
        return $this->parent->getAttribute($this->localKey);
    }

    /**
     * Get the foreign key for the relationship.
     *
     * @return string
     */
    public function getQualifiedForeignKeyName()
    {
        return $this->foreignKey;
    }

    /**
     * Get the local key for the relationship.
     *
     * @return string
     */
    public function getLocalKeyName()
    {
        return $this->localKey;
    }

    /**
     * Get the morph type for the relationship.
     *
     * @return string
     */
    public function getMorphType()
    {
        return $this->morphType;
    }

    /**
     * Get the morph class for the relationship.
     *
     * @return string
     */
    public function getMorphClass()
    {
        return $this->morphClass;
    }
}

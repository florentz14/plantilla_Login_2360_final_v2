<?php

namespace App\Models\Relations;

use App\Models\Model;
use App\Core\QueryBuilder;

class MorphTo extends Relation
{
    /**
     * The foreign key of the parent model.
     *
     * @var string
     */
    protected $foreignKey;

    /**
     * The associated key of the relation.
     *
     * @var string
     */
    protected $ownerKey;

    /**
     * The name of the relationship.
     *
     * @var string
     */
    protected $relationName;

    /**
     * The type of the polymorphic relation.
     *
     * @var string
     */
    protected $morphType;

    /**
     * The models whose relations are being eager loaded.
     *
     * @var array
     */
    protected $morphEagerLoads = [];

    /**
     * The morphable entity, type, and id to be used to query the related model.
     *
     * @var array
     */
    protected $morphable = [];

    /**
     * Create a new morph to relationship instance.
     *
     * @param \App\Core\QueryBuilder $query
     * @param \App\Models\Model $parent
     * @param string $foreignKey
     * @param string $ownerKey
     * @param string $type
     * @param string $relationName
     * @return void
     */
    public function __construct(QueryBuilder $query, Model $parent, $foreignKey, $ownerKey, $type, $relationName)
    {
        $this->morphType = $type;
        $this->relationName = $relationName;
        $this->ownerKey = $ownerKey;
        $this->foreignKey = $foreignKey;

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
            $this->setWhere();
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
        $this->buildDictionary($models);
    }

    /**
     * Build a dictionary with the models.
     *
     * @param array $models
     * @return void
     */
    public function buildDictionary(array $models)
    {
        foreach ($models as $model) {
            if ($model->{$this->morphType}) {
                $this->morphEagerLoads[$model->{$this->morphType}][] = $model;
            }
        }
    }

    /**
     * Initialize the relation on a set of models.
     *
     * @param array $models
     * @param string $relation
     * @return array
     */
    public function initRelation(array $models, $relation)
    {
        foreach ($models as $model) {
            $model->setRelation($relation, null);
        }

        return $models;
    }

    /**
     * Match the eagerly loaded results to their parents.
     *
     * @param array $models
     * @param \App\Core\QueryBuilder $results
     * @param string $relation
     * @return array
     */
    public function match(array $models, $results, $relation)
    {
        return $models;
    }

    /**
     * Get the results of the relationship.
     *
     * @return mixed
     */
    public function getResults()
    {
        return $this->query->first();
    }

    /**
     * Set the where clause for the relation query.
     *
     * @return void
     */
    protected function setWhere()
    {
        $this->query->where($this->ownerKey, '=', $this->parent->{$this->foreignKey});
    }

    /**
     * Get the foreign key for the relationship.
     *
     * @return string
     */
    public function getForeignKeyName(): string
    {
        return $this->foreignKey;
    }

    /**
     * Get the owner key for the relationship.
     *
     * @return string
     */
    public function getOwnerKeyName(): string
    {
        return $this->ownerKey;
    }

    /**
     * Get the morph type for the relationship.
     *
     * @return string
     */
    public function getMorphType(): string
    {
        return $this->morphType;
    }
}

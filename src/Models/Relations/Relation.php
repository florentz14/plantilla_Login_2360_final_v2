<?php

namespace App\Models\Relations;

use App\Models\Model;
use App\Core\QueryBuilder;

abstract class Relation
{
    /**
     * The base query builder instance.
     *
     * @var \App\Core\QueryBuilder
     */
    protected $query;

    /**
     * The parent model instance.
     *
     * @var \App\Models\Model
     */
    protected $parent;

    /**
     * The related model instance.
     *
     * @var \App\Models\Model
     */
    protected $related;

    /**
     * Indicates if the relation is adding constraints.
     *
     * @var bool
     */
    protected static $constraints = true;

    /**
     * Create a new relation instance.
     *
     * @param  \App\Core\QueryBuilder  $query
     * @param  \App\Models\Model  $parent
     * @return void
     */
    public function __construct(QueryBuilder $query, Model $parent)
    {
        $this->query = $query;
        $this->parent = $parent;
        $this->related = $query->getModel();

        $this->addConstraints();
    }

    /**
     * Set the base constraints on the relation query.
     *
     * @return void
     */
    abstract public function addConstraints();

    /**
     * Set the constraints for an eager load of the relation.
     *
     * @param  array  $models
     * @return void
     */
    abstract public function addEagerConstraints(array $models);

    /**
     * Initialize the relation on a set of models.
     *
     * @param  array  $models
     * @param  string  $relation
     * @return array
     */
    abstract public function initRelation(array $models, $relation);

    /**
     * Match the eagerly loaded results to their parents.
     *
     * @param  array  $models
     * @param  \App\Core\QueryBuilder  $results
     * @param  string  $relation
     * @return array
     */
    abstract public function match(array $models, $results, $relation);

    /**
     * Get the results of the relationship.
     *
     * @return mixed
     */
    abstract public function getResults();

    /**
     * Get the query instance.
     *
     * @return \App\Core\QueryBuilder
     */
    public function getQuery()
    {
        return $this->query;
    }

    /**
     * Get the parent model of the relation.
     *
     * @return \App\Models\Model
     */
    public function getParent()
    {
        return $this->parent;
    }

    /**
     * Get the related model of the relation.
     *
     * @return \App\Models\Model
     */
    public function getRelated()
    {
        return $this->related;
    }

    /**
     * Get the local key of the relation.
     *
     * @return string
     */
    public function getLocalKey()
    {
        return $this->parent->getKeyName();
    }

    /**
     * Get the foreign key of the relation.
     *
     * @return string
     */
    public function getForeignKey()
    {
        return $this->parent->getForeignKey();
    }

    /**
     * Handle dynamic method calls to the relationship.
     *
     * @param  string  $method
     * @param  array  $parameters
     * @return mixed
     */
    public function __call($method, $parameters)
    {
        $result = $this->query->{$method}(...$parameters);

        if ($result === $this->query) {
            return $this;
        }

        return $result;
    }
}

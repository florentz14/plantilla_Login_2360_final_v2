<?php

namespace App\Models\Concerns;

use Closure;

/**
 * Trait for managing global scopes
 */
trait HasGlobalScopes
{
    /**
     * The array of global scopes on the model.
     *
     * @var array
     */
    protected static $globalScopes = [];

    /**
     * The array of global scopes on the model.
     *
     * @var array
     */
    protected static $globalScopeApplied = [];

    /**
     * Register a new global scope on the model.
     *
     * @param  string  $identifier
     * @param  \Closure|\Illuminate\Database\Eloquent\Scope  $scope
     * @return void
     */
    public static function addGlobalScope($identifier, $scope)
    {
        static::$globalScopes[static::class][$identifier] = $scope;
    }

    /**
     * Determine if a model has a global scope.
     *
     * @param  string  $identifier
     * @return bool
     */
    public static function hasGlobalScope($identifier)
    {
        return !is_null(static::getGlobalScope($identifier));
    }

    /**
     * Get a global scope registered with the model.
     *
     * @param  string  $identifier
     * @return \Illuminate\Database\Eloquent\Scope|\Closure|null
     */
    public static function getGlobalScope($identifier)
    {
        return static::$globalScopes[static::class][$identifier] ?? null;
    }

    /**
     * Get the global scopes for this class instance.
     *
     * @return array
     */
    public function getGlobalScopes()
    {
        return static::$globalScopes[static::class] ?? [];
    }

    /**
     * Apply all of the global scopes to an Eloquent builder.
     *
     * @param  \App\Core\QueryBuilder  $builder
     * @return \App\Core\QueryBuilder
     */
    public function applyGlobalScopes($builder)
    {
        foreach ($this->getGlobalScopes() as $identifier => $scope) {
            if ($this->shouldApplyGlobalScope($identifier)) {
                $this->applyGlobalScope($scope, $builder);
            }
        }

        return $builder;
    }

    /**
     * Determine if the given global scope should be applied.
     *
     * @param  string  $identifier
     * @return bool
     */
    protected function shouldApplyGlobalScope($identifier)
    {
        return !in_array($identifier, static::$globalScopeApplied);
    }

    /**
     * Apply a single global scope to an Eloquent builder.
     *
     * @param  \Closure|\Illuminate\Database\Eloquent\Scope  $scope
     * @param  \App\Core\QueryBuilder  $builder
     * @return void
     */
    protected function applyGlobalScope($scope, $builder)
    {
        if ($scope instanceof Closure) {
            $scope($builder);
        } else {
            $scope->apply($builder, $this);
        }
    }

    /**
     * Remove all of the global scopes from an Eloquent builder.
     *
     * @param  \App\Core\QueryBuilder  $builder
     * @return \App\Core\QueryBuilder
     */
    public function removeGlobalScopes($builder)
    {
        if (!isset(static::$globalScopes[static::class])) {
            return $builder;
        }

        foreach (static::$globalScopes[static::class] as $identifier => $scope) {
            $this->removeGlobalScope($scope, $builder);
        }

        return $builder;
    }

    /**
     * Remove a single global scope from an Eloquent builder.
     *
     * @param  \Closure|\Illuminate\Database\Eloquent\Scope  $scope
     * @param  \App\Core\QueryBuilder  $builder
     * @return void
     */
    protected function removeGlobalScope($scope, $builder)
    {
        if ($scope instanceof Closure) {
            $scope($builder);
        } else {
            $scope->remove($builder, $this);
        }
    }
}

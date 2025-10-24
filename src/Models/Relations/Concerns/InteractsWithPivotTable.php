<?php

namespace App\Models\Relations\Concerns;

use App\Models\Relations\Pivot;

/**
 * Trait for interacting with pivot table relationships
 */
trait InteractsWithPivotTable
{
    /**
     * The pivot table columns to retrieve.
     *
     * @var array
     */
    protected $pivotColumns = [];

    /**
     * Any pivot table restrictions for where clauses.
     *
     * @var array
     */
    protected $pivotWheres = [];

    /**
     * Any pivot table restrictions for whereIn clauses.
     *
     * @var array
     */
    protected $pivotWhereIns = [];

    /**
     * Any pivot table restrictions for whereNull clauses.
     *
     * @var array
     */
    protected $pivotWhereNulls = [];

    /**
     * The custom pivot model class.
     *
     * @var string
     */
    protected $using;

    /**
     * Set the columns to be selected.
     *
     * @param array $columns
     * @return $this
     */
    public function withPivot(array $columns): static
    {
        $this->pivotColumns = array_merge($this->pivotColumns, $columns);
        return $this;
    }

    /**
     * Set the pivot table restrictions for where clauses.
     *
     * @param string $column
     * @param mixed $operator
     * @param mixed $value
     * @param string $boolean
     * @return $this
     */
    public function wherePivot(string $column, $operator, $value = null, string $boolean = 'and'): static
    {
        $this->pivotWheres[] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => $boolean
        ];
        return $this;
    }

    /**
     * Set the pivot table restrictions for whereIn clauses.
     *
     * @param string $column
     * @param array $values
     * @param string $boolean
     * @return $this
     */
    public function wherePivotIn(string $column, array $values, string $boolean = 'and'): static
    {
        $this->pivotWhereIns[] = [
            'column' => $column,
            'values' => $values,
            'boolean' => $boolean
        ];
        return $this;
    }

    /**
     * Set the pivot table restrictions for whereNull clauses.
     *
     * @param string $column
     * @param string $boolean
     * @return $this
     */
    public function wherePivotNull(string $column, string $boolean = 'and'): static
    {
        $this->pivotWhereNulls[] = [
            'column' => $column,
            'boolean' => $boolean
        ];
        return $this;
    }

    /**
     * Specify the custom pivot model to use for the relationship.
     *
     * @param string $class
     * @return $this
     */
    public function using(string $class): static
    {
        $this->using = $class;
        return $this;
    }

    /**
     * Create a new pivot model instance.
     *
     * @param array $attributes
     * @param bool $exists
     * @return \App\Models\Relations\Pivot
     */
    public function newPivot(array $attributes = [], $exists = false): Pivot
    {
        $pivot = $this->related->newPivot(
            $this->parent, $attributes, $this->table, $exists
        );

        return $pivot->setPivotKeys(
            $this->foreignPivotKey, $this->relatedPivotKey
        );
    }

    /**
     * Create a new existing pivot model instance.
     *
     * @param array $attributes
     * @return \App\Models\Relations\Pivot
     */
    public function newExistingPivot(array $attributes = []): Pivot
    {
        return $this->newPivot($attributes, true);
    }

    /**
     * Get the pivot table columns to retrieve.
     *
     * @return array
     */
    public function getPivotColumns(): array
    {
        return $this->pivotColumns;
    }

    /**
     * Get the pivot table restrictions.
     *
     * @return array
     */
    public function getPivotWheres(): array
    {
        return $this->pivotWheres;
    }

    /**
     * Get the pivot table whereIn restrictions.
     *
     * @return array
     */
    public function getPivotWhereIns(): array
    {
        return $this->pivotWhereIns;
    }

    /**
     * Get the pivot table whereNull restrictions.
     *
     * @return array
     */
    public function getPivotWhereNulls(): array
    {
        return $this->pivotWhereNulls;
    }
}

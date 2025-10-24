<?php

declare(strict_types=1);

namespace App\Http\Support;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use JsonSerializable;
use Traversable;

/**
 * Clase Collection personalizada que imita Illuminate\Database\Eloquent\Collection
 * 
 * @template TKey of array-key
 * @template TValue
 * @implements ArrayAccess<TKey, TValue>
 * @implements IteratorAggregate<TKey, TValue>
 */
class Collection implements ArrayAccess, Countable, IteratorAggregate, JsonSerializable
{
    /**
     * Los elementos contenidos en la colección.
     *
     * @var array<TKey, TValue>
     */
    protected array $items = [];

    /**
     * Crea una nueva instancia de colección.
     *
     * @param array<TKey, TValue> $items
     */
    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    /**
     * Crea una nueva instancia de colección.
     *
     * @param array<TKey, TValue> $items
     * @return static<TKey, TValue>
     */
    public static function make(array $items = []): static
    {
        return new static($items);
    }

    /**
     * Crea una nueva instancia de colección desde un array.
     * Compatible con Illuminate\Database\Eloquent\Collection
     *
     * @param array<TKey, TValue> $items
     * @return static<TKey, TValue>
     */
    public static function fromArray(array $items): static
    {
        return new static($items);
    }

    /**
     * Crea una nueva instancia de colección vacía.
     * Compatible con Illuminate\Database\Eloquent\Collection
     *
     * @return static<TKey, TValue>
     */
    public static function empty(): static
    {
        return new static([]);
    }

    /**
     * Obtiene todos los elementos de la colección.
     *
     * @return array<TKey, TValue>
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * Obtiene el primer elemento de la colección.
     *
     * @return TValue|null
     */
    public function first()
    {
        return $this->items[array_key_first($this->items)] ?? null;
    }

    /**
     * Obtiene el último elemento de la colección.
     *
     * @return TValue|null
     */
    public function last()
    {
        return $this->items[array_key_last($this->items)] ?? null;
    }

    /**
     * Obtiene el elemento en el índice especificado.
     *
     * @param TKey $key
     * @param TValue|null $default
     * @return TValue|null
     */
    public function get($key, $default = null)
    {
        return $this->items[$key] ?? $default;
    }

    /**
     * Establece un elemento en el índice especificado.
     *
     * @param TKey $key
     * @param TValue $value
     * @return void
     */
    public function put($key, $value): void
    {
        $this->items[$key] = $value;
    }

    /**
     * Agrega un elemento al final de la colección.
     *
     * @param TValue $value
     * @return $this
     */
    public function push($value): static
    {
        $this->items[] = $value;
        return $this;
    }

    /**
     * Agrega un elemento al principio de la colección.
     *
     * @param TValue $value
     * @return $this
     */
    public function prepend($value): static
    {
        array_unshift($this->items, $value);
        return $this;
    }

    /**
     * Elimina y devuelve el último elemento de la colección.
     *
     * @return TValue|null
     */
    public function pop()
    {
        return array_pop($this->items);
    }

    /**
     * Elimina y devuelve el primer elemento de la colección.
     *
     * @return TValue|null
     */
    public function shift()
    {
        return array_shift($this->items);
    }

    /**
     * Obtiene el número de elementos en la colección.
     *
     * @return int
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Verifica si la colección está vacía.
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    /**
     * Verifica si la colección no está vacía.
     *
     * @return bool
     */
    public function isNotEmpty(): bool
    {
        return !$this->isEmpty();
    }

    /**
     * Verifica si la colección contiene un elemento específico.
     *
     * @param TValue $value
     * @return bool
     */
    public function contains($value): bool
    {
        return in_array($value, $this->items, true);
    }

    /**
     * Verifica si la colección contiene una clave específica.
     *
     * @param TKey $key
     * @return bool
     */
    public function has($key): bool
    {
        return array_key_exists($key, $this->items);
    }

    /**
     * Obtiene las claves de la colección.
     *
     * @return static<int, TKey>
     */
    public function keys(): static
    {
        return new static(array_keys($this->items));
    }

    /**
     * Obtiene los valores de la colección.
     *
     * @return static<int, TValue>
     */
    public function values(): static
    {
        return new static(array_values($this->items));
    }

    /**
     * Filtra la colección usando una función de callback.
     *
     * @param callable(TValue, TKey): bool|null $callback
     * @return static<TKey, TValue>
     */
    public function filter(?callable $callback = null): static
    {
        if ($callback === null) {
            return new static(array_filter($this->items));
        }

        return new static(array_filter($this->items, $callback, ARRAY_FILTER_USE_BOTH));
    }

    /**
     * Aplica una función de callback a cada elemento de la colección.
     *
     * @param callable(TValue, TKey): mixed $callback
     * @return static<TKey, mixed>
     */
    public function map(callable $callback): static
    {
        $keys = array_keys($this->items);
        $items = array_map($callback, $this->items, $keys);

        return new static(array_combine($keys, $items));
    }

    /**
     * Reduce la colección a un solo valor.
     *
     * @param callable(mixed, TValue, TKey): mixed $callback
     * @param mixed $initial
     * @return mixed
     */
    public function reduce(callable $callback, $initial = null)
    {
        return array_reduce($this->items, $callback, $initial);
    }

    /**
     * Obtiene los elementos únicos de la colección.
     *
     * @param string|callable|null $key
     * @return static<TKey, TValue>
     */
    public function unique($key = null): static
    {
        if ($key === null) {
            return new static(array_unique($this->items, SORT_REGULAR));
        }
        
        $seen = [];
        $result = [];
        
        foreach ($this->items as $itemKey => $item) {
            if (is_callable($key)) {
                $comparisonValue = $key($item);
            } else {
                if (is_object($item)) {
                    $comparisonValue = isset($item->{$key}) ? $item->{$key} : null;
                } else {
                    $comparisonValue = isset($item[$key]) ? $item[$key] : null;
                }
            }
            
            if (!in_array($comparisonValue, $seen, true)) {
                $seen[] = $comparisonValue;
                $result[$itemKey] = $item;
            }
        }
        
        return new static($result);
    }

    /**
     * Ordena la colección usando una función de comparación.
     *
     * @param callable(TValue, TValue): int|null $callback
     * @return static<TKey, TValue>
     */
    public function sort(?callable $callback = null): static
    {
        $items = $this->items;

        if ($callback) {
            uasort($items, $callback);
        } else {
            asort($items);
        }

        return new static($items);
    }

    /**
     * Ordena la colección por una clave específica.
     *
     * @param string|callable $key
     * @param int $direction
     * @return static<TKey, TValue>
     */
    public function sortBy($key, int $direction = SORT_ASC): static
    {
        $items = $this->items;

        if (is_callable($key)) {
            uasort($items, function ($a, $b) use ($key, $direction) {
                $result = $key($a) <=> $key($b);
                return $direction === SORT_DESC ? -$result : $result;
            });
        } else {
            uasort($items, function ($a, $b) use ($key, $direction) {
                $aValue = is_object($a) ? $a->{$key} : $a[$key];
                $bValue = is_object($b) ? $b->{$key} : $b[$key];
                $result = $aValue <=> $bValue;
                return $direction === SORT_DESC ? -$result : $result;
            });
        }

        return new static($items);
    }

    /**
     * Revierte el orden de los elementos de la colección.
     *
     * @return static<TKey, TValue>
     */
    public function reverse(): static
    {
        return new static(array_reverse($this->items, true));
    }

    /**
     * Obtiene un fragmento de la colección.
     *
     * @param int $offset
     * @param int|null $length
     * @return static<TKey, TValue>
     */
    public function slice(int $offset, ?int $length = null): static
    {
        return new static(array_slice($this->items, $offset, $length, true));
    }

    /**
     * Obtiene los primeros N elementos de la colección.
     *
     * @param int $limit
     * @return static<TKey, TValue>
     */
    public function take(int $limit): static
    {
        return $this->slice(0, $limit);
    }

    /**
     * Obtiene los últimos N elementos de la colección.
     *
     * @param int $limit
     * @return static<TKey, TValue>
     */
    public function takeLast(int $limit): static
    {
        return $this->slice(-$limit);
    }

    /**
     * Obtiene los elementos que no están en la colección dada.
     *
     * @param array<TValue> $items
     * @return static<TKey, TValue>
     */
    public function diff(array $items): static
    {
        return new static(array_diff($this->items, $items));
    }

    /**
     * Obtiene la intersección de la colección con la colección dada.
     *
     * @param array<TValue> $items
     * @return static<TKey, TValue>
     */
    public function intersect(array $items): static
    {
        return new static(array_intersect($this->items, $items));
    }

    /**
     * Fusiona la colección con la colección dada.
     *
     * @param array<TValue>|Collection<TValue> $items
     * @return static<TKey, TValue>
     */
    public function merge($items): static
    {
        if ($items instanceof Collection) {
            $items = $items->all();
        }
        
        return new static(array_merge($this->items, $items));
    }

    /**
     * Convierte la colección en un array plano.
     *
     * @return static<int, mixed>
     */
    public function flatten(): static
    {
        $result = [];
        foreach ($this->items as $item) {
            if (is_array($item) || $item instanceof Collection) {
                $result = array_merge($result, (array) $item);
            } else {
                $result[] = $item;
            }
        }
        return new static($result);
    }

    /**
     * Agrupa los elementos de la colección por una clave.
     *
     * @param string|callable $key
     * @return static<string, static<TKey, TValue>>
     */
    public function groupBy($key): static
    {
        $groups = [];

        foreach ($this->items as $itemKey => $item) {
            if (is_callable($key)) {
                $groupKey = $key($item);
            } else {
                $groupKey = is_object($item) ? $item->{$key} : $item[$key];
            }

            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = [];
            }

            $groups[$groupKey][$itemKey] = $item;
        }

        return new static(array_map(fn($group) => new static($group), $groups));
    }

    /**
     * Obtiene la suma de los valores de la colección.
     *
     * @param string|callable|null $key
     * @return int|float
     */
    public function sum($key = null)
    {
        if ($key === null) {
            return array_sum($this->items);
        }

        return $this->reduce(function ($carry, $item) use ($key) {
            $value = is_callable($key) ? $key($item) : (is_object($item) ? $item->{$key} : $item[$key]);
            return $carry + $value;
        }, 0);
    }

    /**
     * Obtiene el promedio de los valores de la colección.
     *
     * @param string|callable|null $key
     * @return int|float
     */
    public function avg($key = null)
    {
        $count = $this->count();
        if ($count === 0) {
            return 0;
        }

        return $this->sum($key) / $count;
    }

    /**
     * Obtiene el valor máximo de la colección.
     *
     * @param string|callable|null $key
     * @return mixed
     */
    public function max($key = null)
    {
        if ($key === null) {
            return max($this->items);
        }

        return $this->reduce(function ($carry, $item) use ($key) {
            $value = is_callable($key) ? $key($item) : (is_object($item) ? $item->{$key} : $item[$key]);
            return $carry === null || $value > $carry ? $value : $carry;
        });
    }

    /**
     * Obtiene el valor mínimo de la colección.
     *
     * @param string|callable|null $key
     * @return mixed
     */
    public function min($key = null)
    {
        if ($key === null) {
            return min($this->items);
        }

        return $this->reduce(function ($carry, $item) use ($key) {
            $value = is_callable($key) ? $key($item) : (is_object($item) ? $item->{$key} : $item[$key]);
            return $carry === null || $value < $carry ? $value : $carry;
        });
    }

    /**
     * Convierte la colección en un array asociativo usando una clave.
     *
     * @param string|callable $key
     * @return static<TKey, TValue>
     */
    public function keyBy($key): static
    {
        $result = [];

        foreach ($this->items as $item) {
            if (is_callable($key)) {
                $keyValue = $key($item);
            } else {
                $keyValue = is_object($item) ? $item->{$key} : $item[$key];
            }

            $result[$keyValue] = $item;
        }

        return new static($result);
    }

    /**
     * Obtiene los valores de una clave específica de todos los elementos.
     *
     * @param string|callable $key
     * @return static<int, mixed>
     */
    public function pluck($key): static
    {
        $result = [];

        foreach ($this->items as $item) {
            if (is_callable($key)) {
                $result[] = $key($item);
            } else {
                $result[] = is_object($item) ? $item->{$key} : $item[$key];
            }
        }

        return new static($result);
    }

    /**
     * Convierte la colección en un array.
     *
     * @return array<TKey, TValue>
     */
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * Convierte la colección en JSON.
     *
     * @param int $options
     * @return string
     */
    public function toJson(int $options = 0): string
    {
        return json_encode($this->items, $options);
    }

    /**
     * Implementación de ArrayAccess
     */
    public function offsetExists($offset): bool
    {
        return $this->has($offset);
    }

    public function offsetGet($offset): mixed
    {
        return $this->get($offset);
    }

    public function offsetSet($offset, $value): void
    {
        if ($offset === null) {
            $this->push($value);
        } else {
            $this->put($offset, $value);
        }
    }

    public function offsetUnset($offset): void
    {
        unset($this->items[$offset]);
    }

    /**
     * Implementación de IteratorAggregate
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    /**
     * Implementación de JsonSerializable
     */
    public function jsonSerialize(): array
    {
        return $this->items;
    }

    /**
     * Convierte la colección en string.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * Obtiene un elemento de la colección.
     *
     * @param TKey $key
     * @return TValue|null
     */
    public function __get($key)
    {
        return $this->get($key);
    }

    /**
     * Establece un elemento de la colección.
     *
     * @param TKey $key
     * @param TValue $value
     * @return void
     */
    public function __set($key, $value): void
    {
        $this->put($key, $value);
    }

    /**
     * Verifica si un elemento existe en la colección.
     *
     * @param TKey $key
     * @return bool
     */
    public function __isset($key): bool
    {
        return $this->has($key);
    }

    /**
     * Elimina un elemento de la colección.
     *
     * @param TKey $key
     * @return void
     */
    public function __unset($key): void
    {
        unset($this->items[$key]);
    }

}

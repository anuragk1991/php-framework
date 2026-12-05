<?php

namespace App;

use ArrayAccess;

/**
 * A small lazy service container.
 *
 * Callable entries are treated as factories and resolved once. Other values
 * are returned as-is, which makes scalar configuration safe to store.
 */
class Container implements ArrayAccess
{
    protected $items = [];
    protected $cache = [];

    public function __construct($items = [])
    {
        foreach ($items as $key => $value) {
            $this->offsetSet($key, $value);
        }
    }

    public function __get($property)
    {
        return $this->offsetGet($property);
    }

    public function offsetSet($property, $value)
    {
        $this->items[$property] = $value;
        unset($this->cache[$property]);
    }

    public function offsetGet($property)
    {
        if (!$this->offsetExists($property)) {
            return null;
        }

        if (array_key_exists($property, $this->cache)) {
            return $this->cache[$property];
        }

        $item = $this->items[$property];
        if (is_callable($item)) {
            $item = call_user_func($item, $this);
        }

        $this->cache[$property] = $item;

        return $item;
    }

    public function offsetExists($property)
    {
        return array_key_exists($property, $this->items);
    }

    /**
     * Check whether an entry is registered without resolving its factory.
     */
    public function has($property)
    {
        return $this->offsetExists($property);
    }

    public function offsetUnset($property)
    {
        unset($this->items[$property], $this->cache[$property]);
    }
}

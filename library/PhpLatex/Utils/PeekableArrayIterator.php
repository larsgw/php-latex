<?php

class PhpLatex_Utils_PeekableArrayIterator
    implements Iterator, Countable, ArrayAccess, PhpLatex_Utils_PeekableIterator
{
    /**
     * @var array
     */
    protected $_array;

    public function __construct(array $array = array())
    {
        $this->_array = $array;

        // reset internal array pointer, otherwise current position will
        // be copied from the original array!
        reset($this->_array);
    }

    public function current(): mixed
    {
        return current($this->_array);
    }

    public function key(): mixed
    {
        return key($this->_array);
    }

    public function next(): void
    {
        next($this->_array);
    }

    public function rewind(): void
    {
        reset($this->_array);
    }

    public function valid(): bool
    {
        return key($this->_array) !== null;
    }

    public function count(): int
    {
        return count($this->_array);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->_array[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return isset($this->_array[$offset]) ? $this->_array[$offset] : null;
    }

    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->_array[] = $value;
        } else {
            $this->_array[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->_array[$offset]);
    }

    public function __isset(mixed $offset): bool
    {
        return $this->offsetExists($offset);
    }

    public function __unset(mixed $offset): void
    {
        $this->offsetUnset($offset);
    }

    public function peek(): mixed
    {
        if ($this->valid()) {
            $value = next($this->_array);
            prev($this->_array);
            return $value;
        }
        return false;
    }

    public function hasNext(): bool
    {
        if ($this->valid()) {
            next($this->_array);
            $result = $this->valid();
            prev($this->_array);
            return $result;
        }
        return false;
    }
}

<?php

namespace App\Models;

use ArrayAccess;
use Countable;
use IteratorAggregate;
use JsonSerializable;
use Stringable;
use Traversable;
use ArrayIterator;

class SiteSettingItem implements Stringable, ArrayAccess, IteratorAggregate, Countable, JsonSerializable
{
    public mixed $value;
    public ?string $raw;
    public ?string $type;

    public function __construct(mixed $value, ?string $raw = null, ?string $type = null)
    {
        $this->value = $value;
        $this->raw = $raw;
        $this->type = $type;
    }

    public function __toString(): string
    {
        if (is_string($this->value) || is_numeric($this->value)) {
            return (string) $this->value;
        }

        if (is_bool($this->value)) {
            return $this->value ? '1' : '0';
        }

        return json_encode($this->value, JSON_UNESCAPED_UNICODE) ?: '';
    }

    public function __get(string $name): mixed
    {
        if ($name === 'value') {
            return $this->value;
        }

        if (is_array($this->value) && array_key_exists($name, $this->value)) {
            return $this->value[$name];
        }

        return null;
    }

    public function __isset(string $name): bool
    {
        if ($name === 'value') {
            return true;
        }

        return is_array($this->value) && isset($this->value[$name]);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator(is_array($this->value) ? $this->value : []);
    }

    public function offsetExists(mixed $offset): bool
    {
        return is_array($this->value) && isset($this->value[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return is_array($this->value) ? ($this->value[$offset] ?? null) : null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (is_array($this->value)) {
            $this->value[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        if (is_array($this->value)) {
            unset($this->value[$offset]);
        }
    }

    public function count(): int
    {
        return is_countable($this->value) ? count($this->value) : 0;
    }

    public function jsonSerialize(): mixed
    {
        return $this->value;
    }
}
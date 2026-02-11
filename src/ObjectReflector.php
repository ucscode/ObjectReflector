<?php

namespace Ucscode\ObjectReflector;

class ObjectReflector
{
    protected \ReflectionObject $reflection;

    public function __construct(protected object $target)
    {
        $this->reflection = new \ReflectionObject($target);
    }

    /**
     * Unified Get: Access any property visibility directly.
     * PHP 8.1+ handles visibility bypass automatically.
     */
    public function get(string $name): mixed
    {
        return $this->reflection->getProperty($name)->getValue($this->target);
    }

    /**
     * Unified Set: Access any property visibility directly.
     */
    public function set(string $name, mixed $value): static
    {
        $this->reflection->getProperty($name)->setValue($this->target, $value);

        return $this;
    }

    /**
     * Variadic Call (like call_user_func)
     */
    public function call(string $method, mixed ...$args): mixed
    {
        return $this->callArray($method, $args);
    }

    /**
     * Array-based Call (like call_user_func_array)
     */
    public function callArray(string $method, array $args = []): mixed
    {
        $reflectionMethod = $this->reflection->getMethod($method);

        return $reflectionMethod->invokeArgs(
            $reflectionMethod->isStatic() ? null : $this->target,
            $args
        );
    }

    /**
     * Dive into a child object property and return a new Reflector.
     */
    public function reflect(string $propertyName): self
    {
        $child = $this->get($propertyName);

        if (!is_object($child)) {
            throw new \RuntimeException("Property '{$propertyName}' is not an object.");
        }

        return new self($child);
    }
}

<?php

declare(strict_types=1);

namespace KendoPhp\Core;

/**
 * Represents raw JavaScript code that must not be JSON-encoded.
 */
final class JsExpression
{
    public function __construct(private readonly string $expression)
    {
    }

    public static function raw(string $expression): self
    {
        return new self($expression);
    }

    public function expression(): string
    {
        return $this->expression;
    }
}

<?php

declare(strict_types=1);

namespace Bensedev\TypeGuard\Exceptions;

use InvalidArgumentException;

class TypeMismatchException extends InvalidArgumentException
{
    public static function expectedType(string $expectedType, mixed $actualValue): self
    {
        $actualType = get_debug_type($actualValue);

        return new self(
            \sprintf(
                'Expected value of type "%s", but got "%s"',
                $expectedType,
                $actualType
            )
        );
    }
}

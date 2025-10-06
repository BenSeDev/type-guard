<?php

declare(strict_types=1);

namespace Bensedev\TypeGuard;

use Bensedev\TypeGuard\Exceptions\TypeMismatchException;

/**
 * Guard provides strict type validation.
 * Throws TypeMismatchException on type mismatch.
 */
final readonly class Guard
{
    /**
     * Guard that value is a string, or throw exception.
     *
     * @throws TypeMismatchException
     */
    public static function string(mixed $value): string
    {
        if (! \is_string($value)) {
            throw TypeMismatchException::expectedType('string', $value);
        }

        return $value;
    }

    /**
     * Guard that value is an integer, or throw exception.
     *
     * @throws TypeMismatchException
     */
    public static function int(mixed $value): int
    {
        if (! \is_int($value)) {
            throw TypeMismatchException::expectedType('int', $value);
        }

        return $value;
    }

    /**
     * Guard that value is a float, or throw exception.
     * Accepts both float and int values.
     *
     * @throws TypeMismatchException
     */
    public static function float(mixed $value): float
    {
        if (! \is_float($value) && ! \is_int($value)) {
            throw TypeMismatchException::expectedType('float', $value);
        }

        return (float) $value;
    }

    /**
     * Guard that value is a boolean, or throw exception.
     *
     * @throws TypeMismatchException
     */
    public static function bool(mixed $value): bool
    {
        if (! \is_bool($value)) {
            throw TypeMismatchException::expectedType('bool', $value);
        }

        return $value;
    }

    /**
     * Guard that value is an array, or throw exception.
     *
     * @return array<array-key, mixed>
     *
     * @throws TypeMismatchException
     */
    public static function array(mixed $value): array
    {
        if (! \is_array($value)) {
            throw TypeMismatchException::expectedType('array', $value);
        }

        return $value;
    }
}

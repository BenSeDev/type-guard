<?php

declare(strict_types=1);

use Bensedev\TypeGuard\Exceptions\TypeMismatchException;
use Bensedev\TypeGuard\Guard;

describe('Guard::string()', function () {
    test('returns string when value is string', function () {
        expect(Guard::string('hello'))->toBe('hello');
    });

    test('throws exception when value is not string', function () {
        Guard::string(123);
    })->throws(TypeMismatchException::class, 'Expected value of type "string", but got "int"');

    test('throws exception for various non-string types', function (mixed $value, string $expectedType) {
        Guard::string($value);
    })->with([
        [123, 'int'],
        [3.14, 'float'],
        [true, 'bool'],
        [[], 'array'],
        [null, 'null'],
    ])->throws(TypeMismatchException::class);
});

describe('Guard::int()', function () {
    test('returns int when value is int', function () {
        expect(Guard::int(42))->toBe(42);
    });

    test('throws exception when value is not int', function () {
        Guard::int('123');
    })->throws(TypeMismatchException::class, 'Expected value of type "int", but got "string"');

    test('throws exception for various non-int types', function (mixed $value) {
        Guard::int($value);
    })->with([
        ['123'],
        [3.14],
        [true],
        [[]],
        [null],
    ])->throws(TypeMismatchException::class);
});

describe('Guard::float()', function () {
    test('returns float when value is float', function () {
        expect(Guard::float(3.14))->toBe(3.14);
    });

    test('accepts int and converts to float', function () {
        expect(Guard::float(42))->toBe(42.0);
    });

    test('throws exception when value is not float or int', function () {
        Guard::float('3.14');
    })->throws(TypeMismatchException::class, 'Expected value of type "float", but got "string"');

    test('throws exception for various non-numeric types', function (mixed $value) {
        Guard::float($value);
    })->with([
        ['3.14'],
        [true],
        [[]],
        [null],
    ])->throws(TypeMismatchException::class);
});

describe('Guard::bool()', function () {
    test('returns bool when value is bool', function () {
        expect(Guard::bool(true))
            ->toBeTrue()
            ->and(Guard::bool(false))->toBeFalse()
        ;
    });

    test('throws exception when value is not bool', function () {
        Guard::bool(1);
    })->throws(TypeMismatchException::class, 'Expected value of type "bool", but got "int"');

    test('throws exception for various non-bool types', function (mixed $value) {
        Guard::bool($value);
    })->with([
        [1],
        [0],
        ['true'],
        ['false'],
        [[]],
        [null],
    ])->throws(TypeMismatchException::class);
});

describe('Guard::array()', function () {
    test('returns array when value is array', function () {
        expect(Guard::array([1, 2, 3]))->toBe([1, 2, 3]);
    });

    test('throws exception when value is not array', function () {
        Guard::array('not array');
    })->throws(TypeMismatchException::class, 'Expected value of type "array", but got "string"');

    test('throws exception for various non-array types', function (mixed $value) {
        Guard::array($value);
    })->with([
        ['string'],
        [123],
        [3.14],
        [true],
        [null],
    ])->throws(TypeMismatchException::class);

    test('preserves array keys', function () {
        $input = ['key' => 'value', 'foo' => 'bar'];

        expect(Guard::array($input))->toBe($input);
    });
});

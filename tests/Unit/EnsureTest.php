<?php

declare(strict_types=1);

use Bensedev\TypeGuard\Ensure;

describe('Ensure::string()', function () {
    test('returns string when value is string', function () {
        expect(Ensure::string('hello'))->toBe('hello');
    });

    test('returns default when value is not string', function () {
        expect(Ensure::string(123))
            ->toBe('')
            ->and(Ensure::string(123, 'default'))->toBe('default')
            ->and(Ensure::string(null))->toBe('')
            ->and(Ensure::string(true))->toBe('')
            ->and(Ensure::string([]))->toBe('')
        ;
    });

    test('returns empty string as default', function () {
        expect(Ensure::string(null))->toBe('');
    });
});

describe('Ensure::int()', function () {
    test('returns int when value is int', function () {
        expect(Ensure::int(42))->toBe(42);
    });

    test('returns default when value is not int', function () {
        expect(Ensure::int('123'))
            ->toBe(0)
            ->and(Ensure::int('123', 999))->toBe(999)
            ->and(Ensure::int(null))->toBe(0)
            ->and(Ensure::int(true))->toBe(0)
            ->and(Ensure::int([]))->toBe(0)
            ->and(Ensure::int(3.14))->toBe(0)
        ;
    });

    test('returns zero as default', function () {
        expect(Ensure::int(null))->toBe(0);
    });
});

describe('Ensure::float()', function () {
    test('returns float when value is float', function () {
        expect(Ensure::float(3.14))->toBe(3.14);
    });

    test('accepts int and converts to float', function () {
        expect(Ensure::float(42))->toBe(42.0);
    });

    test('returns default when value is not float or int', function () {
        expect(Ensure::float('3.14'))
            ->toBe(0.0)
            ->and(Ensure::float('3.14', 9.99))->toBe(9.99)
            ->and(Ensure::float(null))->toBe(0.0)
            ->and(Ensure::float(true))->toBe(0.0)
            ->and(Ensure::float([]))->toBe(0.0)
        ;
    });

    test('returns zero as default', function () {
        expect(Ensure::float(null))->toBe(0.0);
    });
});

describe('Ensure::bool()', function () {
    test('returns bool when value is bool', function () {
        expect(Ensure::bool(true))
            ->toBeTrue()
            ->and(Ensure::bool(false))->toBeFalse()
        ;
    });

    test('returns default when value is not bool', function () {
        expect(Ensure::bool(1))
            ->toBeFalse()
            ->and(Ensure::bool(1, true))->toBeTrue()
            ->and(Ensure::bool('true'))->toBeFalse()
            ->and(Ensure::bool(null))->toBeFalse()
            ->and(Ensure::bool([]))->toBeFalse()
        ;
    });

    test('returns false as default', function () {
        expect(Ensure::bool(null))->toBeFalse();
    });
});

describe('Ensure::array()', function () {
    test('returns array when value is array', function () {
        expect(Ensure::array([1, 2, 3]))->toBe([1, 2, 3]);
    });

    test('returns default when value is not array', function () {
        expect(Ensure::array('not array'))
            ->toBe([])
            ->and(Ensure::array('not array', ['default']))->toBe(['default'])
            ->and(Ensure::array(null))->toBe([])
            ->and(Ensure::array(123))->toBe([])
            ->and(Ensure::array(true))->toBe([])
        ;
    });

    test('returns empty array as default', function () {
        expect(Ensure::array(null))->toBe([]);
    });

    test('preserves array keys', function () {
        $input = ['key' => 'value', 'foo' => 'bar'];

        expect(Ensure::array($input))->toBe($input);
    });
});

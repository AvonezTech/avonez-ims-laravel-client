<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\Data\Platform\Branch;
use AvonezImsClient\AvonezImsClient\Enums\PaymentMethod;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use Carbon\CarbonImmutable;

it('reads a string, and an absent key as null', function (): void {
    expect(Cast::string(['name' => 'Drink'], 'name'))->toBe('Drink')
        ->and(Cast::string([], 'name'))->toBeNull()
        ->and(Cast::string(['name' => null], 'name'))->toBeNull()
        ->and(Cast::string(['name' => ''], 'name'))->toBeNull();
});

it('reads a number IMS sent as a string, as a string', function (): void {
    expect(Cast::string(['amount' => '650.00'], 'amount'))->toBe('650.00')
        ->and(Cast::string(['quantity' => 12], 'quantity'))->toBe('12');
});

it('reads an array where a string was asked for as null, rather than breaking', function (): void {
    expect(Cast::string(['name' => ['nested']], 'name'))->toBeNull();
});

it('falls back where a required string is missing', function (): void {
    expect(Cast::requiredString(['name' => 'Drink'], 'name'))->toBe('Drink')
        ->and(Cast::requiredString([], 'name'))->toBe('')
        ->and(Cast::requiredString([], 'name', 'Unnamed'))->toBe('Unnamed');
});

it('reads an int, including one IMS sent as a string', function (): void {
    expect(Cast::int(['id' => 4], 'id'))->toBe(4)
        ->and(Cast::int(['id' => '4'], 'id'))->toBe(4)
        ->and(Cast::int([], 'id'))->toBeNull()
        ->and(Cast::int(['id' => null], 'id'))->toBeNull()
        ->and(Cast::int(['id' => 'four'], 'id'))->toBeNull();
});

it('falls back where a required int is missing', function (): void {
    expect(Cast::requiredInt(['id' => 4], 'id'))->toBe(4)
        ->and(Cast::requiredInt([], 'id'))->toBe(0)
        ->and(Cast::requiredInt([], 'id', -1))->toBe(-1);
});

it('reads a float', function (): void {
    expect(Cast::float(['value' => '13.5000'], 'value'))->toBe(13.5)
        ->and(Cast::float(['value' => 2], 'value'))->toBe(2.0)
        ->and(Cast::float([], 'value'))->toBeNull()
        ->and(Cast::float(['value' => 'lots'], 'value'))->toBeNull();
});

it('reads a boolean however IMS wrote it', function (): void {
    expect(Cast::bool(['is_active' => true], 'is_active'))->toBeTrue()
        ->and(Cast::bool(['is_active' => 1], 'is_active'))->toBeTrue()
        ->and(Cast::bool(['is_active' => '1'], 'is_active'))->toBeTrue()
        ->and(Cast::bool(['is_active' => 'true'], 'is_active'))->toBeTrue()
        ->and(Cast::bool(['is_active' => false], 'is_active'))->toBeFalse()
        ->and(Cast::bool(['is_active' => 0], 'is_active'))->toBeFalse();
});

it('takes the default where a boolean is absent', function (): void {
    expect(Cast::bool([], 'is_active'))->toBeFalse()
        ->and(Cast::bool([], 'is_active', true))->toBeTrue()
        ->and(Cast::bool(['is_active' => null], 'is_active', true))->toBeTrue();
});

it('tells an absent boolean from a false one where that matters', function (): void {
    expect(Cast::nullableBool([], 'is_known'))->toBeNull()
        ->and(Cast::nullableBool(['is_known' => null], 'is_known'))->toBeNull()
        ->and(Cast::nullableBool(['is_known' => false], 'is_known'))->toBeFalse()
        ->and(Cast::nullableBool(['is_known' => true], 'is_known'))->toBeTrue();
});

it('reads a timestamp as an immutable date', function (): void {
    $date = Cast::date(['created_at' => '2026-12-08T09:04:20+00:00'], 'created_at');

    expect($date)->toBeInstanceOf(CarbonImmutable::class)
        ->and($date->toIso8601String())->toBe('2026-12-08T09:04:20+00:00');
});

it('reads an absent or unreadable timestamp as null', function (): void {
    expect(Cast::date([], 'created_at'))->toBeNull()
        ->and(Cast::date(['created_at' => null], 'created_at'))->toBeNull()
        ->and(Cast::date(['created_at' => 'the other day'], 'created_at'))->toBeNull();
});

it('reads an array, and anything else as an empty one', function (): void {
    expect(Cast::array(['specifications' => ['volume' => '750 ml']], 'specifications'))
        ->toBe(['volume' => '750 ml'])
        ->and(Cast::array(['specifications' => []], 'specifications'))->toBe([])
        ->and(Cast::array([], 'specifications'))->toBe([])
        ->and(Cast::array(['specifications' => 'none'], 'specifications'))->toBe([]);
});

it('reads a list of strings, dropping what is not one', function (): void {
    expect(Cast::strings(['measurement_units' => ['volume', 'count']], 'measurement_units'))
        ->toBe(['volume', 'count'])
        ->and(Cast::strings(['units' => ['volume', ['nested'], 12]], 'units'))->toBe(['volume', '12'])
        ->and(Cast::strings([], 'units'))->toBe([]);
});

it('reads a list of ids', function (): void {
    expect(Cast::ints(['customer_ids' => [1, '2', 'three', null]], 'customer_ids'))->toBe([1, 2])
        ->and(Cast::ints([], 'customer_ids'))->toBe([]);
});

it('reads an enum case', function (): void {
    expect(Cast::enum(['method' => 'cash'], 'method', PaymentMethod::class))->toBe(PaymentMethod::Cash)
        ->and(Cast::enum([], 'method', PaymentMethod::class))->toBeNull();
});

it('reads a value this client does not know yet as null, keeping the payload readable', function (): void {
    // A new IMS payment method must not break a client built before it.
    expect(Cast::enum(['method' => 'seashells'], 'method', PaymentMethod::class))->toBeNull();
});

it('hydrates a nested object', function (): void {
    $branch = Cast::object(['branch' => ['id' => 2, 'name' => 'Chitwan Branch']], 'branch', Branch::from(...));

    expect($branch)->toBeInstanceOf(Branch::class)
        ->and($branch->name)->toBe('Chitwan Branch');
});

it('reads a relation IMS did not load as null', function (): void {
    expect(Cast::object([], 'branch', Branch::from(...)))->toBeNull()
        ->and(Cast::object(['branch' => null], 'branch', Branch::from(...)))->toBeNull()
        ->and(Cast::object(['branch' => []], 'branch', Branch::from(...)))->toBeNull()
        ->and(Cast::object(['branch' => 2], 'branch', Branch::from(...)))->toBeNull();
});

it('hydrates a list of nested objects', function (): void {
    $branches = Cast::objects([
        'branches' => [['id' => 1, 'name' => 'Main'], ['id' => 2, 'name' => 'Chitwan']],
    ], 'branches', Branch::from(...));

    expect($branches)->toHaveCount(2)
        ->and($branches[1]->name)->toBe('Chitwan');
});

it('reads an unloaded list relation as an empty list, so a caller may always iterate', function (): void {
    expect(Cast::objects([], 'branches', Branch::from(...)))->toBe([])
        ->and(Cast::objects(['branches' => null], 'branches', Branch::from(...)))->toBe([])
        ->and(Cast::objects(['branches' => ['nonsense']], 'branches', Branch::from(...)))->toBe([]);
});

it('says whether IMS sent a key at all', function (): void {
    expect(Cast::has(['parent' => ['id' => 1]], 'parent'))->toBeTrue()
        ->and(Cast::has(['parent' => null], 'parent'))->toBeFalse()
        ->and(Cast::has([], 'parent'))->toBeFalse();
});

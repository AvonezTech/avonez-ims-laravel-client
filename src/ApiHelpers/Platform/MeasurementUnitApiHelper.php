<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Platform;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Platform\MeasurementUnit;
use AvonezImsClient\AvonezImsClient\Support\Query;
use Illuminate\Support\Collection;

/**
 * Every unit IMS counts in, grouped by what it measures.
 *
 * A quantity in IMS is never a bare number: it is a number and one of these
 * codes. Units within the same measurement — grams and kilos — convert
 * freely. Units across measurements — millilitres and pieces — only convert
 * for a product that declares the bridge itself, in its `unit_conversions`.
 *
 * ```php
 * AvonezImsClient::measurementUnits()->codes();
 * // ['count-pcs', 'count-dzn', 'weight-kg', ...]
 *
 * AvonezImsClient::measurementUnits()->baseFor('weight')?->code;  // weight-kg
 * ```
 *
 * The answer is cached. Use `fresh()` to go to IMS regardless.
 */
final class MeasurementUnitApiHelper extends ApiHelper
{
    private const string PATH = 'measurement-units';

    /**
     * Every unit, flattened, each carrying the measurement it belongs to.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, MeasurementUnit>
     */
    public function all(array|Query $query = []): Collection
    {
        $units = $this->oneCached(self::PATH, $query, static function (array $data): Collection {
            /** @var Collection<int, MeasurementUnit> $flat */
            $flat = new Collection;

            foreach ($data as $measurement => $entries) {
                if (! is_array($entries)) {
                    continue;
                }

                foreach ($entries as $entry) {
                    if (is_array($entry)) {
                        /** @var array<string, mixed> $entry */
                        $flat->push(MeasurementUnit::from([...$entry, 'measurement' => (string) $measurement]));
                    }
                }
            }

            return $flat;
        });

        return $units ?? new Collection;
    }

    /**
     * Every unit, grouped by what it measures: count, weight, volume.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<string, Collection<int, MeasurementUnit>>
     */
    public function grouped(array|Query $query = []): Collection
    {
        return $this->all($query)
            ->groupBy(static fn (MeasurementUnit $unit): string => $unit->measurement ?? 'other')
            ->map(static fn (Collection $units): Collection => $units->values());
    }

    /**
     * Only the units of one measurement.
     *
     * @return Collection<int, MeasurementUnit>
     */
    public function forMeasurement(string $measurement): Collection
    {
        return $this->all()
            ->filter(static fn (MeasurementUnit $unit): bool => $unit->measurement === $measurement)
            ->values();
    }

    /**
     * One unit by its code.
     */
    public function find(string $code): ?MeasurementUnit
    {
        return $this->all()->first(static fn (MeasurementUnit $unit): bool => $unit->code === $code);
    }

    /**
     * The base unit of one measurement, which is what the others convert
     * through.
     */
    public function baseFor(string $measurement): ?MeasurementUnit
    {
        return $this->forMeasurement($measurement)
            ->first(static fn (MeasurementUnit $unit): bool => $unit->isBase);
    }

    /**
     * Every code IMS accepts, for validating one of your own.
     *
     * @return list<string>
     */
    public function codes(): array
    {
        return array_values(
            $this->all()->map(static fn (MeasurementUnit $unit): string => $unit->code)->all(),
        );
    }

    /**
     * Whether IMS counts in this unit at all.
     */
    public function accepts(string $code): bool
    {
        return in_array($code, $this->codes(), strict: true);
    }
}

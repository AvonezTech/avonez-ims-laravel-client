<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Shared;

use AvonezImsClient\AvonezImsClient\Enums\AdjustmentType;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * One charge, discount or tax on a document or one of its lines.
 *
 * `scope` says whether it reached the line or the bill as a whole, and `source`
 * whether it came from the catalogue or was keyed in by hand.
 */
final readonly class BillingLine
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly ?string $name,
        /** Percentage or fixed sum. */
        public readonly ?AdjustmentType $type,
        public readonly ?string $value,
        public readonly ?string $amount,
        public readonly ?string $currency,
        public readonly ?string $scope,
        public readonly ?string $source,
        public readonly ?string $code,
        public readonly ?int $order,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            name: Cast::string($data, 'name'),
            type: Cast::enum($data, 'type', AdjustmentType::class),
            value: Cast::string($data, 'value'),
            amount: Cast::string($data, 'amount'),
            currency: Cast::string($data, 'currency'),
            scope: Cast::string($data, 'scope'),
            source: Cast::string($data, 'source'),
            code: Cast::string($data, 'code'),
            order: Cast::int($data, 'order'),
            raw: $data,
        );
    }
}

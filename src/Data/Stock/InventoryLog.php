<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Stock;

use AvonezImsClient\AvonezImsClient\Enums\InventoryAction;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * One movement of a batch: what it held before, what it holds now, under what
 * action and why.
 *
 * This is the record an integration reconciles against. Do not diff snapshots —
 * read the log.
 */
final readonly class InventoryLog
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $inventoryId,
        public readonly ?int $sourceInventoryId,
        public readonly ?InventoryAction $action,
        public readonly ?string $actionLabel,
        public readonly ?string $reason,
        public readonly ?string $previousQuantity,
        public readonly ?string $previousMeasurementUnit,
        public readonly ?string $updatedQuantity,
        public readonly ?string $updatedMeasurementUnit,
        public readonly ?string $cost,
        public readonly ?string $costCurrency,
        public readonly ?string $description,
        public readonly ?int $userId,
        public readonly ?CarbonImmutable $reconciledAt,
        public readonly ?int $organizationId,
        public readonly ?int $branchId,
        public readonly ?CarbonImmutable $createdAt,
        public readonly ?CarbonImmutable $updatedAt,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            id: Cast::requiredInt($data, 'id'),
            inventoryId: Cast::int($data, 'inventory_id'),
            sourceInventoryId: Cast::int($data, 'source_inventory_id'),
            action: Cast::enum($data, 'action', InventoryAction::class),
            actionLabel: Cast::string($data, 'action_label'),
            reason: Cast::string($data, 'reason'),
            previousQuantity: Cast::string($data, 'previous_quantity'),
            previousMeasurementUnit: Cast::string($data, 'previous_measurement_unit'),
            updatedQuantity: Cast::string($data, 'updated_quantity'),
            updatedMeasurementUnit: Cast::string($data, 'updated_measurement_unit'),
            cost: Cast::string($data, 'cost'),
            costCurrency: Cast::string($data, 'cost_currency'),
            description: Cast::string($data, 'description'),
            userId: Cast::int($data, 'user_id'),
            reconciledAt: Cast::date($data, 'reconciled_at'),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }

    /**
     * How much the batch moved by, where both figures are readable.
     */
    public function change(): ?float
    {
        if (! is_numeric($this->previousQuantity) || ! is_numeric($this->updatedQuantity)) {
            return null;
        }

        return (float) $this->updatedQuantity - (float) $this->previousQuantity;
    }
}

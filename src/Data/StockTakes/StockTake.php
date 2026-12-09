<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\StockTakes;

use AvonezImsClient\AvonezImsClient\Enums\StockTakeStatus;
use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;
use Carbon\CarbonImmutable;

/**
 * A count of one branch's shelves.
 *
 * Counting is deliberately in four steps, because a count that writes to stock
 * as it goes cannot be checked before it is believed: open the take, list the
 * batches onto it, record the counts as many times as it takes, then post it.
 * Nothing in stock changes until it is posted.
 *
 * Posting brings every counted batch to what was found: a shortfall goes out as
 * wastage with the reason `lost`, so the loss reads on the profit and loss and
 * the wastage report like any other write-off, and a surplus comes in as an
 * adjustment. The comparison is made against what each batch holds at the
 * moment of posting, not when it was listed — so post as soon as the counting
 * is done.
 *
 * A posted take cannot change and cannot be deleted. It is the record of what
 * was found.
 */
final readonly class StockTake
{
    use HasRawPayload;

    /**
     * @param  list<StockTakeLine>  $lines
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $reference,
        public readonly ?StockTakeStatus $status,
        public readonly ?string $statusLabel,
        public readonly bool $isDraft,
        public readonly ?string $note,
        public readonly ?CarbonImmutable $postedAt,
        public readonly ?int $postedBy,
        public readonly ?int $userId,
        /** Only filled where you asked with include(lines). */
        public readonly array $lines,
        public readonly ?int $linesCount,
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
            reference: Cast::string($data, 'reference'),
            status: Cast::enum($data, 'status', StockTakeStatus::class),
            statusLabel: Cast::string($data, 'status_label'),
            isDraft: Cast::bool($data, 'is_draft'),
            note: Cast::string($data, 'note'),
            postedAt: Cast::date($data, 'posted_at'),
            postedBy: Cast::int($data, 'posted_by'),
            userId: Cast::int($data, 'user_id'),
            lines: Cast::objects($data, 'lines', StockTakeLine::from(...)),
            linesCount: Cast::int($data, 'lines_count'),
            organizationId: Cast::int($data, 'organization_id'),
            branchId: Cast::int($data, 'branch_id'),
            createdAt: Cast::date($data, 'created_at'),
            updatedAt: Cast::date($data, 'updated_at'),
            raw: $data,
        );
    }

    /**
     * Whether it is on the record and can no longer change.
     */
    public function isPosted(): bool
    {
        return $this->status === StockTakeStatus::Posted;
    }
}

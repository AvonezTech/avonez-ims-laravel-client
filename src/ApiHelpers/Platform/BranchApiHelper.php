<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Platform;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Platform\Branch;
use AvonezImsClient\AvonezImsClient\Support\Query;
use Illuminate\Support\Collection;

/**
 * The branches of this business.
 *
 * Send one of these — its id or its slug — as the branch on any request that
 * works in a single branch: `AvonezImsClient::forBranch('kathmandu')`.
 *
 * Recording a sale, opening a batch and counting stock all require one. A
 * report or a stock level without one is read across the whole business.
 *
 * The answer is cached. Use `fresh()` to go to IMS regardless.
 */
final class BranchApiHelper extends ApiHelper
{
    private const string PATH = 'branches';

    /**
     * Every branch the key may work in.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, Branch>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->listCached(self::PATH, $query, Branch::from(...));
    }

    /**
     * One branch by its id or its slug.
     */
    public function find(int|string $branch): ?Branch
    {
        return $this->all()->first(
            static fn (Branch $candidate): bool => $candidate->id === $branch
                || (string) $candidate->id === (string) $branch
                || $candidate->slug === $branch,
        );
    }

    /**
     * Only the branches still trading.
     *
     * @return Collection<int, Branch>
     */
    public function active(): Collection
    {
        return $this->all()->filter(static fn (Branch $branch): bool => $branch->isActive())->values();
    }
}

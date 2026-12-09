<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\Data\StockTakes\ListedLines;
use AvonezImsClient\AvonezImsClient\Data\StockTakes\StockTake;
use AvonezImsClient\AvonezImsClient\Data\StockTakes\StockTakeLine;
use AvonezImsClient\AvonezImsClient\Data\Transfers\InventoryTransfer;
use AvonezImsClient\AvonezImsClient\Enums\StockTakeStatus;
use AvonezImsClient\AvonezImsClient\Enums\TransferStatus;

it('lists transfers between branches, with the batches travelling', function (): void {
    fakeIms('transfers');

    $transfer = ims()->transfers()->list()->first();

    expect($transfer)->toBeInstanceOf(InventoryTransfer::class)
        ->and($transfer->reference)->toBe('TRF-000044')
        ->and($transfer->sourceBranchId)->toBe(2)
        ->and($transfer->destinationBranchId)->toBe(3)
        ->and($transfer->status)->toBe(TransferStatus::Received)
        ->and($transfer->statusLabel)->toBe('Received')
        ->and($transfer->note)->toBe('Weekly top-up for the new shop.')
        ->and($transfer->dispatchedAt?->toDateString())->toBe('2026-12-07')
        ->and($transfer->receivedAt?->toDateString())->toBe('2026-12-07')
        ->and($transfer->cancelledAt)->toBeNull()
        ->and($transfer->isReceived())->toBeTrue()
        ->and($transfer->isDraft())->toBeFalse()
        ->and($transfer->isInTransit())->toBeFalse()
        ->and($transfer->items)->toHaveCount(1)
        ->and($transfer->items[0]->sourceInventoryId)->toBe(318)
        ->and($transfer->items[0]->destinationInventoryId)->toBe(740)
        ->and($transfer->items[0]->quantity)->toBe('12.00')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/transfers?per_page=100');
});

it('narrows transfers to a status', function (): void {
    fakeIms('transfers');
    ims()->transfers()->drafts();
    expect(sentRequest()->url())->toContain('filter%5Bstatus%5D=draft');

    fakeIms('transfers');
    ims()->transfers()->inTransit();
    expect(sentRequest()->url())->toContain('filter%5Bstatus%5D=dispatched');

    fakeIms('transfers');
    ims()->transfers()->withStatus(TransferStatus::Cancelled);
    expect(sentRequest()->url())->toContain('filter%5Bstatus%5D=cancelled');
});

it('starts a transfer as a draft, naming the batch each line takes from', function (): void {
    fakeIms('transfer');

    $transfer = ims()->transfers()->create(
        sourceBranchId: 2,
        destinationBranchId: 3,
        items: [['source_inventory_id' => 318, 'quantity' => 12]],
        note: 'Weekly top-up for the new shop.',
    );

    expect($transfer)->toBeInstanceOf(InventoryTransfer::class)
        ->and(sentRequest()->method())->toBe('POST')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/transfers')
        ->and(sentRequest()->data())->toBe([
            'source_branch_id' => 2,
            'destination_branch_id' => 3,
            'items' => [['source_inventory_id' => 318, 'quantity' => 12]],
            'note' => 'Weekly top-up for the new shop.',
        ]);
});

it('leaves the note out where none was given', function (): void {
    fakeIms('transfer');

    ims()->transfers()->create(2, 3, [['source_inventory_id' => 318, 'quantity' => 12]]);

    expect(sentRequest()->data())->not->toHaveKey('note');
});

it('sends, receives and calls off a transfer', function (): void {
    fakeIms('transfer');
    ims()->transfers()->dispatch(44);
    expect(sentRequest()->method())->toBe('POST')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/transfers/44/dispatch');

    fakeIms('transfer');
    ims()->transfers()->receive(44);
    expect(sentRequest()->url())->toBe('https://ims.example.test/api/v1/transfers/44/receive');

    fakeIms('transfer');
    ims()->transfers()->cancel(44);
    expect(sentRequest()->url())->toBe('https://ims.example.test/api/v1/transfers/44/cancel');
});

it('reads a transfer with both branches and its lines', function (): void {
    fakeIms('transfer');

    ims()->transfers()->findWithEverything(44);

    expect(sentRequest()->url())
        ->toBe('https://ims.example.test/api/v1/transfers/44?include=items%2CsourceBranch%2CdestinationBranch');
});

it('reads how a transfer stands at each step', function (string $status, string $question): void {
    $body = imsFixture('transfer');
    $body['data']['status'] = $status;

    fakeIms($body);

    expect(ims()->transfers()->find(44)?->{$question}())->toBeTrue();
})->with([
    ['draft', 'isDraft'],
    ['dispatched', 'isInTransit'],
    ['received', 'isReceived'],
]);

it('lists stock takes', function (): void {
    fakeIms('stock-takes');

    $take = ims()->stockTakes()->list()->first();

    expect($take)->toBeInstanceOf(StockTake::class)
        ->and($take->reference)->toBe('TAKE-000012')
        ->and($take->status)->toBe(StockTakeStatus::Draft)
        ->and($take->isDraft)->toBeTrue()
        ->and($take->isPosted())->toBeFalse()
        ->and($take->note)->toBe('Month end, dry store only.')
        ->and($take->postedAt)->toBeNull()
        ->and($take->linesCount)->toBe(2)
        ->and($take->lines)->toBe([])
        ->and($take->branchId)->toBe(2)
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/stock-takes?per_page=100');
});

it('narrows stock takes to counting or counted', function (): void {
    fakeIms('stock-takes');
    ims()->stockTakes()->drafts();
    expect(sentRequest()->url())->toContain('filter%5Bstatus%5D=draft');

    fakeIms('stock-takes');
    ims()->stockTakes()->posted();
    expect(sentRequest()->url())->toContain('filter%5Bstatus%5D=posted');
});

it('starts a stock take', function (): void {
    fakeIms(['data' => imsFixture('stock-takes')['data'][0]], 201);

    ims()->stockTakes()->create('Month end, dry store only.');

    expect(sentRequest()->method())->toBe('POST')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/stock-takes')
        ->and(sentRequest()->data())->toBe(['note' => 'Month end, dry store only.']);
});

it('puts the branch batches onto a take, narrowed where asked', function (): void {
    fakeIms('listed-lines');

    $listed = ims()->stockTakes()->listBatches(12, categoryIds: [4, 5], storageAreaIds: [1]);

    expect($listed)->toBeInstanceOf(ListedLines::class)
        ->and($listed->listed)->toBe(48)
        ->and($listed->linesCount)->toBe(48)
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/stock-takes/12/lines')
        ->and(sentRequest()->data())->toBe([
            'category_ids' => [4, 5],
            'storage_area_ids' => [1],
        ]);
});

it('puts every batch on where nothing was named', function (): void {
    fakeIms('listed-lines');

    ims()->stockTakes()->listBatches(12);

    expect(sentRequest()->data())->toBe([]);
});

it('reads the lines of a take, counted and not', function (): void {
    fakeIms('stock-take-lines');

    $lines = ims()->stockTakes()->lines(12);

    expect($lines->first())->toBeInstanceOf(StockTakeLine::class)
        ->and($lines->first()->inventoryId)->toBe(318)
        ->and($lines->first()->countedQuantity)->toBe('22.00')
        ->and($lines->first()->isCounted())->toBeTrue()
        ->and($lines->first()->note)->toBe('Counted on the shelf, 2 missing.')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/stock-takes/12/lines?per_page=100');
});

it('reads only the lines nobody has counted yet', function (): void {
    fakeIms('stock-take-lines');

    ims()->stockTakes()->uncountedLines(12);

    expect(sentRequest()->url())->toContain('filter%5Bcounted%5D=0')
        ->and(sentRequest()->url())->toContain('per_page=all');
});

it('sends what was found', function (): void {
    fakeIms('stock-take-lines');

    $lines = ims()->stockTakes()->recordCounts(12, [
        ['id' => 3301, 'counted_quantity' => 22, 'note' => 'Counted on the shelf, 2 missing.'],
        ['inventory_id' => 402, 'counted_quantity' => null],
    ]);

    expect($lines->first())->toBeInstanceOf(StockTakeLine::class)
        // IMS takes counts as a PATCH: a count amends the lines already listed.
        ->and(sentRequest()->method())->toBe('PATCH')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/stock-takes/12/counts')
        ->and(sentRequest()->data()['lines'][1])->toBe(['inventory_id' => 402, 'counted_quantity' => null]);
});

it('posts a take, and reads back the lines it moved', function (): void {
    fakeIms('stock-take-with-lines');

    $take = ims()->stockTakes()->post(12);

    expect($take)->toBeInstanceOf(StockTake::class)
        ->and($take->lines)->toHaveCount(2)
        ->and($take->lines[0]->isCounted())->toBeTrue()
        ->and($take->lines[1]->isCounted())->toBeFalse()
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/stock-takes/12/post');
});

it('reads a posted take as posted', function (): void {
    $body = imsFixture('stock-takes');
    $body['data'][0]['status'] = 'posted';
    $body['data'][0]['is_draft'] = false;
    $body['data'][0]['posted_at'] = '2026-12-08T11:00:00+00:00';

    fakeIms($body);

    $take = ims()->stockTakes()->list()->first();

    expect($take->isPosted())->toBeTrue()
        ->and($take->status)->toBe(StockTakeStatus::Posted)
        ->and($take->postedAt?->toDateString())->toBe('2026-12-08');
});

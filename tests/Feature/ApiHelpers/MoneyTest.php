<?php

declare(strict_types=1);

use AvonezImsClient\AvonezImsClient\Data\Money\Payment;
use AvonezImsClient\AvonezImsClient\Data\Money\PaymentLog;
use AvonezImsClient\AvonezImsClient\Enums\PayableType;
use AvonezImsClient\AvonezImsClient\Enums\PaymentDirection;
use AvonezImsClient\AvonezImsClient\Enums\PaymentMethod;
use AvonezImsClient\AvonezImsClient\Enums\PaymentStatus;

it('lists payments, each saying what it is against and whether it counts', function (): void {
    fakeIms('payments');

    $payment = ims()->payments()->list()->first();

    expect($payment)->toBeInstanceOf(Payment::class)
        ->and($payment->reference)->toBe('PAY-00003')
        ->and($payment->payableType)->toBe(PayableType::Sale)
        ->and($payment->payableId)->toBe(1)
        ->and($payment->customerId)->toBe(2)
        ->and($payment->supplierId)->toBeNull()
        ->and($payment->direction)->toBe(PaymentDirection::Received)
        ->and($payment->method)->toBe(PaymentMethod::Cash)
        ->and($payment->status)->toBe(PaymentStatus::Completed)
        ->and($payment->currency)->toBe('USD')
        ->and($payment->amount)->toBe('3000.00')
        ->and($payment->paidAt?->toDateString())->toBe('2026-12-08')
        ->and($payment->isSettlement)->toBeTrue()
        ->and($payment->isOutstandingCredit)->toBeFalse()
        ->and($payment->isOverdue)->toBeFalse()
        ->and($payment->daysOverdue)->toBe(0)
        ->and($payment->isStandalone())->toBeFalse()
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/payments?per_page=100');
});

it('narrows payments to the state the caller cares about', function (): void {
    fakeIms('payments');
    ims()->payments()->settled();
    expect(sentRequest()->url())->toContain('filter%5Bstate%5D=settled');

    fakeIms('payments');
    ims()->payments()->outstanding();
    expect(sentRequest()->url())->toContain('filter%5Bstate%5D=outstanding');

    fakeIms('payments');
    ims()->payments()->overdue();
    expect(sentRequest()->url())->toContain('filter%5Bstate%5D=overdue');

    fakeIms('payments');
    ims()->payments()->standalone();
    expect(sentRequest()->url())->toContain('filter%5Bstandalone%5D=1');
});

it('reads the money on one document', function (): void {
    fakeIms('payments');

    ims()->payments()->forDocument(PayableType::Sale, 412);

    expect(sentRequest()->url())->toContain('filter%5Bpayable_type%5D=sale')
        ->and(sentRequest()->url())->toContain('filter%5Bpayable_id%5D=412');
});

it('reads the money with one customer or supplier', function (): void {
    fakeIms('payments');
    ims()->payments()->forCustomer(2);
    expect(sentRequest()->url())->toContain('filter%5Bcustomer_id%5D=2');

    fakeIms('payments');
    ims()->payments()->forSupplier(7);
    expect(sentRequest()->url())->toContain('filter%5Bsupplier_id%5D=7');
});

it('reads a span of days of payments', function (): void {
    fakeIms('payments');

    ims()->payments()->between('2026-12-01', '2026-12-31');

    expect(sentRequest()->url())->toContain('from=2026-12-01')
        ->and(sentRequest()->url())->toContain('until=2026-12-31');
});

it('records a payment that stands on its own', function (): void {
    fakeIms(['data' => imsFixture('payments')['data'][0]], 201);

    ims()->payments()->create([
        'customer_id' => 2,
        'direction' => PaymentDirection::Received->value,
        'method' => PaymentMethod::Cash->value,
        'amount' => 3000,
        'currency' => 'USD',
    ]);

    expect(sentRequest()->method())->toBe('POST')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/payments')
        ->and(sentRequest()->data()['direction'])->toBe('received');
});

it('turns an expected payment into money taken', function (): void {
    fakeIms(['data' => imsFixture('payments')['data'][0]]);

    ims()->payments()->complete(3, '2026-12-10T09:00:00+00:00');

    expect(sentRequest()->method())->toBe('PUT')
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/payments/3')
        ->and(sentRequest()->data())->toBe([
            'status' => 'completed',
            'paid_at' => '2026-12-10T09:00:00+00:00',
        ]);
});

it('sets a payment status without saying when it was paid', function (): void {
    fakeIms(['data' => imsFixture('payments')['data'][0]]);

    ims()->payments()->setStatus(3, PaymentStatus::Refunded);

    expect(sentRequest()->data())->toBe(['status' => 'refunded']);
});

it('reads what was changed about a payment', function (): void {
    fakeIms('payment-logs');

    $log = ims()->payments()->logs(1204)->first();

    expect($log)->toBeInstanceOf(PaymentLog::class)
        ->and($log->paymentId)->toBe(1204)
        ->and($log->action)->toBe('status-changed')
        ->and($log->previousStatus)->toBe(PaymentStatus::Pending)
        ->and($log->updatedStatus)->toBe(PaymentStatus::Completed)
        ->and($log->previousAmount)->toBe('300.00')
        ->and($log->changes)->toBe(['status' => ['from' => 'pending', 'to' => 'completed']])
        ->and(sentRequest()->url())->toBe('https://ims.example.test/api/v1/payments/1204/logs?per_page=100');
});

it('removes a payment, which IMS does not soft delete', function (): void {
    fakeIms(['message' => 'Payment 3 deleted.', 'restorable' => false]);

    $result = ims()->payments()->delete(3);

    expect($result->restorable)->toBeFalse()
        ->and(sentRequest()->method())->toBe('DELETE');
});

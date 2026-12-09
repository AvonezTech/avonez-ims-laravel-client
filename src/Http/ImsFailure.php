<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Http;

use AvonezImsClient\AvonezImsClient\Exceptions\ImsException;

/**
 * Why a lenient call did not go through.
 *
 * By default this client throws, and an application catches. Turn that off —
 * `IMS_THROW=false`, or `->lenient()` on a helper — and a failed call answers
 * null instead, and the helper keeps the reason here.
 *
 * ```php
 * $categories = AvonezImsClient::categories()->lenient();
 *
 * if (! $categories->create(['name' => 'Beverages'])) {
 *     report($categories->failure()?->message());
 * }
 * ```
 */
final class ImsFailure
{
    /**
     * @param  array<string, mixed>  $body
     * @param  array<string, list<string>>  $errors
     */
    public function __construct(
        private readonly int $status,
        private readonly string $message,
        private readonly array $errors = [],
        private readonly array $body = [],
        private readonly ?int $retryAfter = null,
        private readonly ?string $method = null,
        private readonly ?string $url = null,
        private readonly ?ImsException $exception = null,
    ) {}

    public static function fromResponse(ImsResponse $response, ImsException $exception): self
    {
        return new self(
            status: $response->status(),
            message: $exception->getMessage(),
            errors: $response->errors(),
            body: $response->body(),
            retryAfter: $response->retryAfter(),
            method: $response->method(),
            url: $response->url(),
            exception: $exception,
        );
    }

    public static function fromException(ImsException $exception): self
    {
        return new self(
            status: $exception->status(),
            message: $exception->getMessage(),
            errors: $exception->errors(),
            body: $exception->body(),
            method: $exception->method(),
            url: $exception->url(),
            exception: $exception,
        );
    }

    /**
     * The HTTP status, or 0 where the request never reached IMS.
     */
    public function status(): int
    {
        return $this->status;
    }

    public function message(): string
    {
        return $this->message;
    }

    /**
     * @return array<string, list<string>>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    public function errorFor(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    public function body(): array
    {
        return $this->body;
    }

    /**
     * IMS refused the payload, or refused the trade on a business rule.
     */
    public function isValidation(): bool
    {
        return $this->status === 422;
    }

    public function isUnauthenticated(): bool
    {
        return $this->status === 401;
    }

    public function isForbidden(): bool
    {
        return $this->status === 403;
    }

    public function isNotFound(): bool
    {
        return $this->status === 404;
    }

    public function isRateLimited(): bool
    {
        return $this->status === 429;
    }

    public function isServerError(): bool
    {
        return $this->status >= 500;
    }

    /**
     * Never arrived: no network, no DNS, a timeout.
     */
    public function isConnectionError(): bool
    {
        return $this->status === 0;
    }

    public function retryAfter(): ?int
    {
        return $this->retryAfter;
    }

    public function method(): ?string
    {
        return $this->method;
    }

    public function url(): ?string
    {
        return $this->url;
    }

    /**
     * The exception this failure would have been, had throwing been left on.
     */
    public function exception(): ?ImsException
    {
        return $this->exception;
    }
}

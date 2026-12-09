<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Exceptions;

/**
 * Too many requests for the key's allowance (429).
 */
class ImsRateLimitException extends ImsException
{
    /**
     * @param  array<string, mixed>  $body
     * @param  array<string, list<string>>  $errors
     */
    public function __construct(
        string $message,
        int $status = 429,
        array $body = [],
        array $errors = [],
        ?string $method = null,
        ?string $url = null,
        private readonly ?int $retryAfter = null,
        private readonly ?int $limit = null,
        private readonly ?int $remaining = null,
    ) {
        parent::__construct($message, $status, $body, $errors, $method, $url);
    }

    /**
     * How many seconds to wait before trying again, where IMS said.
     */
    public function retryAfter(): ?int
    {
        return $this->retryAfter;
    }

    /**
     * The key's allowance per window, from `X-RateLimit-Limit`.
     */
    public function limit(): ?int
    {
        return $this->limit;
    }

    /**
     * What was left of the allowance, from `X-RateLimit-Remaining`.
     */
    public function remaining(): ?int
    {
        return $this->remaining;
    }
}

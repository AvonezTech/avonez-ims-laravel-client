<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Exceptions;

use RuntimeException;

/**
 * The base of every error this client raises.
 */
class ImsException extends RuntimeException
{
    /**
     * @param  array<string, mixed>  $body  The decoded response body, where there was one.
     * @param  array<string, list<string>>  $errors  Field errors, as Laravel states them.
     */
    public function __construct(
        string $message,
        protected int $status = 0,
        protected array $body = [],
        protected array $errors = [],
        protected ?string $method = null,
        protected ?string $url = null,
    ) {
        parent::__construct($message, $status);
    }

    /**
     * The HTTP status IMS answered with, or 0 where the request never arrived.
     */
    public function status(): int
    {
        return $this->status;
    }

    /**
     * The whole decoded response body.
     *
     * @return array<string, mixed>
     */
    public function body(): array
    {
        return $this->body;
    }

    /**
     * The field errors, keyed by field.
     *
     * @return array<string, list<string>>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * The first error recorded against a field, where there is one.
     */
    public function errorFor(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    public function method(): ?string
    {
        return $this->method;
    }

    public function url(): ?string
    {
        return $this->url;
    }
}

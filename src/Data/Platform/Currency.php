<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * A currency the business trades in.
 *
 * Money is never summed across currencies anywhere in IMS, so every figure it
 * answers with belongs to exactly one of these.
 */
final readonly class Currency
{
    use HasRawPayload;

    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $code,
        public readonly ?string $name,
        public readonly ?string $symbol,
        public readonly ?string $label,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            code: Cast::requiredString($data, 'code'),
            name: Cast::string($data, 'name'),
            symbol: Cast::string($data, 'symbol'),
            label: Cast::string($data, 'label'),
            raw: $data,
        );
    }

    /**
     * What to show a person. IMS answers some endpoints with a ready-made
     * label and others with a name and a symbol, so this picks whichever it
     * sent, and falls back to the code, which is always there.
     */
    public function display(): string
    {
        return $this->label ?? $this->name ?? $this->code;
    }
}

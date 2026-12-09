<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Data\Platform;

use AvonezImsClient\AvonezImsClient\Support\Cast;
use AvonezImsClient\AvonezImsClient\Support\Concerns\HasRawPayload;

/**
 * The settings of one part of IMS, grouped as its own screens group them.
 */
final readonly class SettingGroup
{
    use HasRawPayload;

    /**
     * @param  list<Setting>  $settings
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $group,
        public readonly ?string $label,
        public readonly array $settings,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            group: Cast::requiredString($data, 'group'),
            label: Cast::string($data, 'label'),
            settings: Cast::objects($data, 'settings', Setting::from(...)),
            raw: $data,
        );
    }

    /**
     * One setting of this group, by key.
     */
    public function get(string $key): ?Setting
    {
        foreach ($this->settings as $setting) {
            if ($setting->key === $key) {
                return $setting;
            }
        }

        return null;
    }
}

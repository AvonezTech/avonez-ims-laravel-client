<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\ApiHelpers\Platform;

use AvonezImsClient\AvonezImsClient\ApiHelpers\ApiHelper;
use AvonezImsClient\AvonezImsClient\Data\Platform\Setting;
use AvonezImsClient\AvonezImsClient\Data\Platform\SettingGroup;
use AvonezImsClient\AvonezImsClient\Support\Query;
use Illuminate\Support\Collection;

/**
 * The settings in force, read-only.
 *
 * The business's own screens are where settings are changed. This is here so
 * an integration can behave the way the business has asked — its default
 * currency, whether its catalogue is shared between branches, how long before
 * expiry counts as expiring soon.
 *
 * `scope` is where the value in force came from: `organization` has been set
 * for the business, and no scope at all is the default written into IMS.
 *
 * ```php
 * // Whether products belong to a branch or to the whole business.
 * AvonezImsClient::settings()->value('products_managed_at');  // 'branch'
 * ```
 *
 * The answer is cached. Use `fresh()` to go to IMS regardless.
 */
final class SettingApiHelper extends ApiHelper
{
    private const string PATH = 'settings';

    /**
     * Every setting, grouped as the business's own screens group them.
     *
     * @param  array<string, mixed>|Query  $query
     * @return Collection<int, SettingGroup>
     */
    public function all(array|Query $query = []): Collection
    {
        return $this->listCached(self::PATH, $query, SettingGroup::from(...));
    }

    /**
     * One group of settings, by key: `catalog`, say.
     */
    public function group(string $group): ?SettingGroup
    {
        return $this->all()->first(static fn (SettingGroup $candidate): bool => $candidate->group === $group);
    }

    /**
     * One setting, wherever it is grouped.
     */
    public function get(string $key): ?Setting
    {
        foreach ($this->all() as $group) {
            $setting = $group->get($key);

            if ($setting instanceof Setting) {
                return $setting;
            }
        }

        return null;
    }

    /**
     * The value of one setting. Its type is whatever the setting says it is.
     */
    public function value(string $key, mixed $default = null): mixed
    {
        $setting = $this->get($key);

        return $setting instanceof Setting ? $setting->value() : $default;
    }

    /**
     * One setting read as a flag.
     */
    public function enabled(string $key): bool
    {
        return $this->get($key)?->asBool() ?? false;
    }

    /**
     * Every setting flattened to key and value, which is the form most
     * integrations actually want.
     *
     * @return Collection<string, mixed>
     */
    public function flat(): Collection
    {
        /** @var Collection<string, mixed> $flat */
        $flat = new Collection;

        foreach ($this->all() as $group) {
            foreach ($group->settings as $setting) {
                $flat->put($setting->key, $setting->value());
            }
        }

        return $flat;
    }
}

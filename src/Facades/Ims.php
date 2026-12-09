<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Facades;

/**
 * A shorter name for the same client, for an application that reaches for it
 * often.
 *
 * ```php
 * use AvonezImsClient\AvonezImsClient\Facades\Ims;
 *
 * Ims::forBranch(2)->sales()->create([...]);
 * ```
 *
 * @see \AvonezImsClient\AvonezImsClient\AvonezImsClient
 */
class Ims extends AvonezImsClient {}

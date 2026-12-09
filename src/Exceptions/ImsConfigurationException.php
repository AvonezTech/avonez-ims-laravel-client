<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Exceptions;

/**
 * The client has not been given what it needs to call IMS at all.
 */
class ImsConfigurationException extends ImsException
{
    public static function missingToken(): self
    {
        return new self(
            'No IMS API token is configured. Set IMS_TOKEN in your .env, '
            .'or pass one with AvonezImsClient::withToken().',
        );
    }

    public static function missingUrl(): self
    {
        return new self(
            'No IMS URL is configured. Set IMS_URL in your .env, '
            .'or pass one with AvonezImsClient::withUrl().',
        );
    }
}

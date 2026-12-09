<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Exceptions;

/**
 * The API key may not do this, or the plan does not include it (403).
 */
class ImsAuthorizationException extends ImsException {}

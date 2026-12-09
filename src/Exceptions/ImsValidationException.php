<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Exceptions;

/**
 * IMS refused the payload (422), or refused the trade on a business rule.
 */
class ImsValidationException extends ImsException {}

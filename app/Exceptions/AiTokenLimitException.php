<?php

namespace App\Exceptions;

use RuntimeException;

/** Thrown when a student exceeds their daily AI token allowance. */
class AiTokenLimitException extends RuntimeException
{
}

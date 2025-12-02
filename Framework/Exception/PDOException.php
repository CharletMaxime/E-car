<?php

namespace Exception;

use Throwable;

/**
 * Class PDOException that send an exception with an error code
 */
class PDOException extends \Exception
{
    public function __construct(string $message = "The connection to the database has failed", int $code = 500, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
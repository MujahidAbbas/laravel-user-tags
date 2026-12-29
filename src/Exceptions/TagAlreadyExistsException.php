<?php

namespace MujahidAbbas\LaravelUserTags\Exceptions;

use Exception;

class TagAlreadyExistsException extends Exception
{
    /**
     * Create a new exception instance.
     */
    public function __construct(
        string $message = 'The user already has a tag with this name.',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

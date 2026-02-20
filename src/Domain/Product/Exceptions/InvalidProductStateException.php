<?php

namespace Domain\Product\Exceptions;

use DomainException;

final class InvalidProductStateException extends DomainException
{
    public static function emptyTitle(): self
    {
        return new self('Product title cannot be empty.');
    }
}

<?php

namespace Domain\Product\Exceptions;

use DomainException;

final class InvalidPriceException extends DomainException
{
    public static function negative(): self
    {
        return new self('Price cannot be negative.');
    }
}

<?php

namespace App\Exceptions;

use Exception;

class PincodeNotFoundException extends Exception
{
    public static function withMessage(): self
    {
        return new self('Pincode and country combination not found', 404);
    }
}


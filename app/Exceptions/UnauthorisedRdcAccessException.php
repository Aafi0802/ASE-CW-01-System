<?php // app/Exceptions/UnauthorisedRdcAccessException.php
namespace App\Exceptions;

use RuntimeException;

class UnauthorisedRdcAccessException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct("You do not have access to this RDC's data");
    }
}

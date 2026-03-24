<?php // app/Exceptions/InvalidOrderStatusException.php
namespace App\Exceptions;

use RuntimeException;

class InvalidOrderStatusException extends RuntimeException
{
    public function __construct(string $action, string $currentStatus)
    {
        parent::__construct("Cannot {$action} an order with status '{$currentStatus}'");
    }
}

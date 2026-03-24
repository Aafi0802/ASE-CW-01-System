<?php // app/Exceptions/InsufficientStockException.php
namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public int $productId,
        public int $rdcId,
        public int $requested,
        public int $available
    ) {
        parent::__construct(
            "Insufficient stock for product #{$productId} at RDC #{$rdcId}. Requested: {$requested}, Available: {$available}"
        );
    }

    public function getProductId(): int { return $this->productId; }
    public function getRdcId(): int { return $this->rdcId; }
    public function getRequestedQty(): int { return $this->requested; }
    public function getAvailableQty(): int { return $this->available; }
}

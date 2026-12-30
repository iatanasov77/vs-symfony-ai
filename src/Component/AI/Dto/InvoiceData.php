<?php namespace App\Component\AI\Dto;

final readonly class InvoiceData
{
    /**
     * @param list<string> $items
     */
    public function __construct(
        public string $vendorName,
        public string $invoiceNumber,
        public float $totalAmount,
        public string $currency,
        public array $items,
    ) {
    }
}

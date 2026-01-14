<?php

namespace mylistryx\WildberriesApi\DTO\Marketplace;

class AddStockData
{
    /**
     * @param string $sku
     * @param int    $amount
     */
    public function __construct(
        private string $sku,
        private int $amount
    ) {

    }

    /**
     * @return string
     */
    public function getSku(): string
    {
        return $this->sku;
    }

    /**
     * @return int
     */
    public function getAmount(): int
    {
        return $this->amount;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'sku' => $this->getSku(),
            'amount' => $this->getAmount(),
        ];
    }
}

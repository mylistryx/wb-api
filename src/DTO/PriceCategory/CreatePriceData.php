<?php

namespace mylistryx\WildberriesApi\DTO\PriceCategory;

class CreatePriceData
{
    /**
     * @param int | null $nmId
     * @param int | null $price
     */
    public function __construct(
        private ?int $nmId,
        private ?int $price,
    ) {

    }

    /**
     * @return int | null
     */
    public function getNmId(): ?int
    {
        return $this->nmId;
    }

    /**
     * @return int | null
     */
    public function getPrice(): ?int
    {
        return $this->price;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'nmId' => $this->getNmId(),
            'price' => $this->getPrice(),
        ];
    }
}

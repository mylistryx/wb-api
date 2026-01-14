<?php

namespace mylistryx\WildberriesApi\DTO\PromoCodesAndDiscountsCategory;

class UpdateDiscountsData
{
    public function __construct(
        private readonly int $nmID,
        private readonly ?int $price = null,
        private readonly ?int $discount = null,
    ) {

    }

    public function getNmID(): int
    {
        return $this->nmID;
    }

    public function getDiscount(): ?int
    {
        return $this->discount;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function toArray(): array
    {
        $arg = [
            'nmID' => $this->nmID,
        ];
        if ($this->discount){
            $arg['discount'] = $this->discount;
        }
        if ($this->price){
            $arg['price'] = $this->price;
        }
        return $arg;
    }
}

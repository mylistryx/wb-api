<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

use mylistryx\WildberriesApi\Enum\BtypeEnum;

class DepositBudgetData
{
    /**
     * @param int       $sum
     * @param BtypeEnum $type
     * @param bool      $return
     */
    public function __construct(
        private readonly int $sum,
        private readonly BtypeEnum $type,
        private readonly bool $return = true
    ) {
    }

    /**
     * @return int
     */
    public function getSum(): int
    {
        return $this->sum;
    }

    /**
     * @return BtypeEnum
     */
    public function getType(): BtypeEnum
    {
        return $this->type;
    }

    /**
     * @return bool
     */
    public function isReturn(): bool
    {
        return $this->return;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'sum' => $this->getSum(),
            'type' => $this->getType()->value,
            'return' => $this->isReturn(),
        ];
    }
}

<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

class IntervalData
{
    /**
     * @param int $begin
     * @param int $end
     */
    public function __construct(
        private readonly int $begin,
        private readonly int $end,
    ) {
    }

    /**
     * @return int
     */
    public function getBegin(): int
    {
        return $this->begin;
    }

    /**
     * @return int
     */
    public function getEnd(): int
    {
        return $this->end;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'begin' => $this->getBegin(),
            'end' => $this->getEnd(),
        ];
    }
}

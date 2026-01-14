<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

class ActiveData
{
    /**
     * @param int  $nm
     * @param bool $active
     */
    public function __construct(
        private readonly int  $nm,
        private readonly bool $active,
    ) {
    }

    /**
     * @return int
     */
    public function getNm(): int
    {
        return $this->nm;
    }

    /**
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'nm' => $this->getNm(),
            'active' => $this->isActive(),
        ];
    }
}

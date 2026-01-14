<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

use mylistryx\WildberriesApi\Enum\AdTypeEnum;

class UpdateAdCpmData
{
    /**
     * @param int        $advertId
     * @param int        $cpm
     * @param AdTypeEnum $type
     * @param int        $param
     * @param int | null $instrument
     */
    public function __construct(
        private readonly int $advertId,
        private readonly int $cpm,
        private readonly AdTypeEnum $type,
        private readonly int $param,
        private readonly ?int $instrument = 4,
    ) {
    }

    /**
     * @return int
     */
    public function getAdvertId(): int
    {
        return $this->advertId;
    }

    /**
     * @return int
     */
    public function getCpm(): int
    {
        return $this->cpm;
    }

    /**
     * @return AdTypeEnum
     */
    public function getType(): AdTypeEnum
    {
        return $this->type;
    }

    /**
     * @return int
     */
    public function getParam(): int
    {
        return $this->param;
    }

    /**
     * @return int | null
     */
    public function getInstrument(): ?int
    {
        return $this->instrument;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'advertId' => $this->getAdvertId(),
            'type' => $this->getType()->value,
            'cpm' => $this->getCpm(),
            'param' => $this->getParam(),
        ];

        if (is_null($this->getInstrument()) === false) {
            $data['instrument'] = $this->getInstrument();
        }

        return $data;
    }
}
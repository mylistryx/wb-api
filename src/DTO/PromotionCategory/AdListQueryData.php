<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

use mylistryx\WildberriesApi\Enum\AdOrderEnum;
use mylistryx\WildberriesApi\Enum\AdStatusEnum;
use mylistryx\WildberriesApi\Enum\AdTypeEnum;
use mylistryx\WildberriesApi\Enum\OrderByModeEnum;

class AdListQueryData
{
    /**
     * @param AdStatusEnum | null    $status
     * @param AdTypeEnum | null      $type
     * @param int | null             $limit
     * @param int | null             $offset
     * @param AdOrderEnum | null     $order
     * @param OrderByModeEnum | null $direction
     */
    public function __construct(
        private readonly ?AdStatusEnum $status = null,
        private readonly ?AdTypeEnum $type = null,
        private readonly ?int $limit = 1000,
        private readonly ?int $offset = 0,
        private readonly ?AdOrderEnum $order = null,
        private readonly ?OrderByModeEnum $direction = null
    ) {
    }

    /**
     * @return AdStatusEnum | null
     */
    public function getStatus(): ?AdStatusEnum
    {
        return $this->status;
    }

    /**
     * @return AdTypeEnum | null
     */
    public function getType(): ?AdTypeEnum
    {
        return $this->type;
    }

    /**
     * @return int | null
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }

    /**
     * @return int | null
     */
    public function getOffset(): ?int
    {
        return $this->offset;
    }

    /**
     * @return AdOrderEnum | null
     */
    public function getOrder(): ?AdOrderEnum
    {
        return $this->order;
    }

    /**
     * @return OrderByModeEnum | null
     */
    public function getDirection(): ?OrderByModeEnum
    {
        return $this->direction;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'limit' => $this->getLimit(),
            'offset' => $this->getOffset(),
        ];

        if (is_null($this->getStatus()) === false) {
            $data['status'] = $this->getStatus()->value;
        }

        if (is_null($this->getType()) === false) {
            $data['type'] = $this->getType()->value;
        }

        if (is_null($this->getOrder()) === false) {
            $data['order'] = $this->getOrder()->value;
        }

        if (is_null($this->getDirection()) === false) {
            $data['direction'] = $this->getDirection()->value;
        }

        return $data;
    }
}

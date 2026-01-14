<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

use mylistryx\WildberriesApi\Enum\MediaAdvertOrderEnum;
use mylistryx\WildberriesApi\Enum\MediaAdvertStatusEnum;
use mylistryx\WildberriesApi\Enum\MediaAdvertTypeEnum;
use mylistryx\WildberriesApi\Enum\OrderByModeEnum;

class MediaAdvertsData
{
    /**
     * @param MediaAdvertStatusEnum | null $status
     * @param MediaAdvertTypeEnum | null   $type
     * @param int                          $limit
     * @param int                          $offset
     * @param MediaAdvertOrderEnum | null  $order
     * @param OrderByModeEnum | null       $direction
     */
    public function __construct(
        private readonly ?MediaAdvertStatusEnum $status = null,
        private readonly ?MediaAdvertTypeEnum $type = null,
        private readonly int $limit = 1000,
        private readonly int $offset = 0,
        private readonly ?MediaAdvertOrderEnum $order = null,
        private readonly ?OrderByModeEnum $direction = null,
    ) {
    }

    /**
     * @return MediaAdvertStatusEnum | null
     */
    public function getStatus(): ?MediaAdvertStatusEnum
    {
        return $this->status;
    }

    /**
     * @return MediaAdvertTypeEnum | null
     */
    public function getType(): ?MediaAdvertTypeEnum
    {
        return $this->type;
    }

    /**
     * @return int
     */
    public function getLimit(): int
    {
        return $this->limit;
    }

    /**
     * @return int
     */
    public function getOffset(): int
    {
        return $this->offset;
    }

    /**
     * @return MediaAdvertOrderEnum | null
     */
    public function getOrder(): ?MediaAdvertOrderEnum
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

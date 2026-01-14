<?php

namespace mylistryx\WildberriesApi\DTO\AnalyticsCategory;

use mylistryx\WildberriesApi\Enum\OrderByFieldEnum;
use mylistryx\WildberriesApi\Enum\OrderByModeEnum;

class NmReportOrderByData
{
    /**
     * @param OrderByFieldEnum $field
     * @param OrderByModeEnum  $mode
     */
    public function __construct(
        private readonly OrderByFieldEnum $field,
        private readonly OrderByModeEnum $mode,
    ) {
    }

    /**
     * @return OrderByFieldEnum
     */
    public function getField(): OrderByFieldEnum
    {
        return $this->field;
    }

    /**
     * @return OrderByModeEnum
     */
    public function getMode(): OrderByModeEnum
    {
        return $this->mode;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'field' => $this->getField()->value,
            'mode' => $this->getMode()->value,
        ];
    }
}

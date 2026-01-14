<?php

namespace mylistryx\WildberriesApi\DTO\AnalyticsCategory;

use mylistryx\WildberriesApi\Enum\AggregationLevelEnum;

class NmReportDetailGroupedHistoryData
{
    /**
     * @param NmReportDetailPeriodData    $period
     * @param array | null                $brandNames
     * @param array | null                $objectIds
     * @param array | null                $tagIds
     * @param string | null               $timezone
     * @param AggregationLevelEnum | null $aggregationLevel
     */
    public function __construct(
        private readonly NmReportDetailPeriodData $period,
        private readonly ?array $brandNames = null,
        private readonly ?array $objectIds = null,
        private readonly ?array $tagIds = null,
        private readonly ?string $timezone = null,
        private readonly ?AggregationLevelEnum $aggregationLevel = null,
    ) {
    }

    /**
     * @return NmReportDetailPeriodData
     */
    public function getPeriod(): NmReportDetailPeriodData
    {
        return $this->period;
    }

    /**
     * @return array | null
     */
    public function getBrandNames(): ?array
    {
        return $this->brandNames;
    }

    /**
     * @return array | null
     */
    public function getObjectIds(): ?array
    {
        return $this->objectIds;
    }

    /**
     * @return array | null
     */
    public function getTagIds(): ?array
    {
        return $this->tagIds;
    }

    /**
     * @return string | null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    /**
     * @return AggregationLevelEnum | null
     */
    public function getAggregationLevel(): ?AggregationLevelEnum
    {
        return $this->aggregationLevel;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'period' => $this->getPeriod()->toArray(),
        ];

        if (is_null($this->getBrandNames()) === false) {
            $data['brandNames'] = $this->getBrandNames();
        }

        if (is_null($this->getObjectIds()) === false) {
            $data['objectIDs'] = $this->getObjectIds();
        }

        if (is_null($this->getTagIds()) === false) {
            $data['tagIDs'] = $this->getTagIds();
        }

        if (is_null($this->getTimezone()) === false) {
            $data['timezone'] = $this->getTimezone();
        }

        if (is_null($this->getAggregationLevel()) === false) {
            $data['aggregationLevel'] = $this->getAggregationLevel()->value;
        }

        return $data;
    }
}

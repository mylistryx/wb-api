<?php

namespace mylistryx\WildberriesApi\DTO\AnalyticsCategory;

use mylistryx\WildberriesApi\Enum\AggregationLevelEnum;

class NmReportDetailHistoryData
{
    /**
     * @param NmReportDetailPeriodData    $period
     * @param array | null                $nmIds
     * @param string | null               $timezone
     * @param AggregationLevelEnum | null $aggregationLevel
     */
    public function __construct(
        private readonly NmReportDetailPeriodData $period,
        private readonly ?array  $nmIds = null,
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
    public function getNmIds(): ?array
    {
        return $this->nmIds;
    }

    /**
     * @return AggregationLevelEnum | null
     */
    public function getAggregationLevel(): ?AggregationLevelEnum
    {
        return $this->aggregationLevel;
    }

    /**
     * @return string | null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'period' => $this->getPeriod()->toArray(),
            'nmIDs' => $this->getNmIds(),
        ];

        if (is_null($this->getTimezone()) === false) {
            $data['timezone'] = $this->getTimezone();
        }

        if (is_null($this->getAggregationLevel()) === false) {
            $data['aggregationLevel'] = $this->getAggregationLevel()->value;
        }

        return $data;
    }
}

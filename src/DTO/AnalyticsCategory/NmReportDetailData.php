<?php

namespace mylistryx\WildberriesApi\DTO\AnalyticsCategory;

class NmReportDetailData
{
    /**
     * @param NmReportDetailPeriodData   $period
     * @param int                        $page
     * @param array | null               $brandNames
     * @param array | null               $objectIds
     * @param array | null               $tagIds
     * @param array | null               $nmIds
     * @param string | null              $timezone
     * @param NmReportOrderByData | null $orderBy
     */
    public function __construct(
        private readonly NmReportDetailPeriodData $period,
        private readonly int $page = 1,
        private readonly ?array $brandNames = null,
        private readonly ?array $objectIds = null,
        private readonly ?array $tagIds = null,
        private readonly ?array $nmIds = null,
        private readonly ?string $timezone = null,
        private readonly ?NmReportOrderByData $orderBy = null,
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
     * @return int
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * @return array | null
     */
    public function getNmIds(): ?array
    {
        return $this->nmIds;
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
     * @return NmReportOrderByData | null
     */
    public function getOrderBy(): ?NmReportOrderByData
    {
        return $this->orderBy;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'period' => $this->getPeriod()->toArray(),
            'page' => $this->getPage(),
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

        if (is_null($this->getNmIds()) === false) {
            $data['nmIDs'] = $this->getNmIds();
        }

        if (is_null($this->getTimezone()) === false) {
            $data['timezone'] = $this->getTimezone();
        }

        if (is_null($this->getOrderBy()) === false) {
            $data['orderBy'] = $this->getOrderBy()->toArray();
        }

        return $data;
    }
}

<?php

namespace mylistryx\WildberriesApi\DTO\AnalyticsCategory;

use DateTimeImmutable;

class NmReportDetailPeriodData
{
    /**
     * @param DateTimeImmutable $begin
     * @param DateTimeImmutable $end
     */
    public function __construct(
        private readonly DateTimeImmutable $begin,
        private readonly DateTimeImmutable $end,
    ) {
    }

    /**
     * @return DateTimeImmutable
     */
    public function getBegin(): DateTimeImmutable
    {
        return $this->begin;
    }

    /**
     * @return DateTimeImmutable
     */
    public function getEnd(): DateTimeImmutable
    {
        return $this->end;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'begin' => $this->getBegin()->format('Y-m-d H:i:s'),
            'end' => $this->getEnd()->format('Y-m-d H:i:s'),
        ];
    }
}

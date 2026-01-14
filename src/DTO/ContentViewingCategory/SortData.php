<?php

namespace mylistryx\WildberriesApi\DTO\ContentViewingCategory;

class SortData
{
    /**
     * @param string $sortColumn
     * @param bool $ascending
     */
    public function __construct(
        private readonly string $sortColumn,
        private readonly bool $ascending = false,
    ) {
    }

    /**
     * @return string
     */
    public function getSortColumn(): string
    {
        return $this->sortColumn;
    }

    /**
     * @return bool
     */
    public function isAscending(): bool
    {
        return $this->ascending;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'sortColumn' => $this->getSortColumn(),
            'ascending' => $this->isAscending(),
        ];
    }
}

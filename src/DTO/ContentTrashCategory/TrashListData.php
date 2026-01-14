<?php

namespace mylistryx\WildberriesApi\DTO\ContentTrashCategory;

class TrashListData
{
    /**
     * @param int           $offset
     * @param int           $limit
     * @param string | null $sortColumn
     * @param string | null $searchValue
     * @param bool | null   $ascending
     */
    public function __construct(
        private readonly int $offset = 0,
        private readonly int $limit = 1000,
        private readonly ?string $sortColumn = null,
        private readonly ?string $searchValue = null,
        private readonly ?bool $ascending = null,
    ) {
    }

    /**
     * @return int
     */
    public function getOffset(): int
    {
        return $this->offset;
    }

    /**
     * @return int
     */
    public function getLimit(): int
    {
        return $this->limit;
    }

    /**
     * @return string | null
     */
    public function getSortColumn(): ?string
    {
        return $this->sortColumn;
    }

    /**
     * @return string | null
     */
    public function getSearchValue(): ?string
    {
        return $this->searchValue;
    }

    /**
     * @return bool | null
     */
    public function getAscending(): ?bool
    {
        return $this->ascending;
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

        if (is_null($this->getSortColumn()) === false) {
            $data['sortColumn'] = $this->getSortColumn();
        }

        if (is_null($this->getAscending()) === false) {
            $data['ascending'] = $this->getAscending();
        }

        if (is_null($this->getSearchValue()) === false) {
            $data['searchValue'] = $this->getSearchValue();
        }

        return $data;
    }
}

<?php

namespace mylistryx\WildberriesApi\DTO\ContentViewingCategory;

use DateTimeImmutable;
use DateTimeInterface;

class CursorData
{
    /**
     * @param int                      $limit
     * @param int | null               $nmId
     * @param DateTimeImmutable | null $updatedAt
     */
    public function __construct(
        private readonly int $limit = 1000,
        private readonly ?int $nmId = null,
        private readonly ?DateTimeImmutable $updatedAt = null
    ) {
    }

    /**
     * @return int
     */
    public function getLimit(): int
    {
        return $this->limit;
    }

    /**
     * @return int | null
     */
    public function getNmId(): ?int
    {
        return $this->nmId;
    }

    /**
     * @return DateTimeImmutable | null
     */
    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'limit' => $this->getLimit(),
        ];

        if (is_null($this->getNmId()) === false) {
            $data['nmID'] = $this->getNmId();
        }

        if (is_null($this->getUpdatedAt()) === false) {
            $data['updatedAt'] = $this->getUpdatedAt()->format(DateTimeInterface::RFC3339);
        }

        return $data;
    }
}

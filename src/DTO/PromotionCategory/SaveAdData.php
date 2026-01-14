<?php

namespace mylistryx\WildberriesApi\DTO\PromotionCategory;

use mylistryx\WildberriesApi\Enum\BtypeEnum;

class SaveAdData
{
    /**
     * @param string    $name
     * @param int       $subjectId
     * @param int       $sum
     * @param BtypeEnum $btype
     * @param bool      $onPause
     * @param int       $type
     */
    public function __construct(
        private readonly string $name,
        private readonly int $subjectId,
        private readonly int $sum,
        private readonly BtypeEnum $btype,
        private readonly bool $onPause = false,
        private readonly int $type = 8,
    ) {
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return int
     */
    public function getSubjectId(): int
    {
        return $this->subjectId;
    }

    /**
     * @return int
     */
    public function getSum(): int
    {
        return $this->sum;
    }

    /**
     * @return BtypeEnum
     */
    public function getBtype(): BtypeEnum
    {
        return $this->btype;
    }

    /**
     * @return bool
     */
    public function isOnPause(): bool
    {
        return $this->onPause;
    }

    /**
     * @return int
     */
    public function getType(): int
    {
        return $this->type;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'type' => $this->getType(),
            'name' => $this->getName(),
            'subjectId' => $this->getSubjectId(),
            'sum' => $this->getSum(),
            'btype' => $this->getBtype()->value,
            'on_pause' => $this->isOnPause(),
        ];
    }
}

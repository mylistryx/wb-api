<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class CountQuestionsData
{
    /**
     * @param int | null $dateFrom
     * @param int | null $dateTo
     * @param bool | null $isAnswered
     */
    public function __construct(
        private readonly ?int $dateFrom = null,
        private readonly ?int $dateTo = null,
        private readonly ?bool $isAnswered = null,
    ) {
    }

    /**
     * @return int | null
     */
    public function getDateFrom(): ?int
    {
        return $this->dateFrom;
    }

    /**
     * @return int | null
     */
    public function getDateTo(): ?int
    {
        return $this->dateTo;
    }

    /**
     * @return bool | null
     */
    public function getIsAnswered(): ?bool
    {
        return $this->isAnswered;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [];

        if (is_null($this->getDateFrom()) === false) {
            $data['dateFrom'] = $this->getDateFrom();
        }

        if (is_null($this->getDateTo()) === false) {
            $data['dateTo'] = $this->getDateTo();
        }

        if (is_null($this->getIsAnswered()) === false) {
            $data['isAnswered'] = $this->getIsAnswered();
        }

        return $data;
    }
}

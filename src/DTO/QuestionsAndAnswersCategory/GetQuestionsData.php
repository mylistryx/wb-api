<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class GetQuestionsData
{
    /**
     * @param bool          $isAnswered
     * @param int           $take
     * @param int           $skip
     * @param int | null    $nmId
     * @param string | null $order
     * @param int | null    $dateFrom
     * @param int | null    $dateTo
     */
    public function __construct(
        private readonly bool $isAnswered,
        private readonly int $take,
        private readonly int $skip,
        private readonly ?int $nmId = null,
        private readonly ?string $order = null,
        private readonly ?int $dateFrom = null,
        private readonly ?int $dateTo = null,
    ) {
    }

    /**
     * @return bool
     */
    public function isAnswered(): bool
    {
        return $this->isAnswered;
    }

    /**
     * @return int
     */
    public function getTake(): int
    {
        return $this->take;
    }

    /**
     * @return int
     */
    public function getSkip(): int
    {
        return $this->skip;
    }

    /**
     * @return int | null
     */
    public function getNmId(): ?int
    {
        return $this->nmId;
    }

    /**
     * @return string | null
     */
    public function getOrder(): ?string
    {
        return $this->order;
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
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'isAnswered' => $this->isAnswered(),
            'take' => $this->getTake(),
            'skip' => $this->getSkip(),
        ];

        if (is_null($this->getNmId()) == false) {
            $data['nmId'] = $this->getNmId();
        }

        if (is_null($this->getOrder()) == false) {
            $data['order'] = $this->getOrder();
        }

        if (is_null($this->getDateFrom()) == false) {
            $data['dateFrom'] = $this->getDateFrom();
        }

        if (is_null($this->getDateTo()) == false) {
            $data['dateTo'] = $this->getDateTo();
        }

        return $data;
    }
}
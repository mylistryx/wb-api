<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class ArchiveFeedbackData
{
    /**
     * @param int           $take
     * @param int           $skip
     * @param int | null    $nmId
     * @param string | null $order
     */
    public function __construct(
        private readonly int $take,
        private readonly int $skip,
        private readonly ?int $nmId = null,
        private readonly ?string $order = null,
    ) {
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
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'take' => $this->getTake(),
            'skip' => $this->getSkip(),
        ];

        if (is_null($this->getNmId()) == false) {
            $data['nmId'] = $this->getNmId();
        }

        if (is_null($this->getOrder()) == false) {
            $data['order'] = $this->getOrder();
        }
        
        return $data;
    }
}
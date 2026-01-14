<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class UpdateQuestionsData
{
    /**
     * @param int $id
     * @param bool | null $wasViewed
     * @param AnswerData | null $answer
     * @param string | null $state
     */
    public function __construct(
         private readonly int $id,
         private readonly ?bool $wasViewed = null,
         private readonly ?AnswerData $answer = null,
         private readonly ?string $state = null,
    ) {
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return bool | null
     */
    public function getWasViewed(): ?bool
    {
        return $this->wasViewed;
    }

    /**
     * @return AnswerData | null
     */
    public function getAnswer(): ?AnswerData
    {
        return $this->answer;
    }

    /**
     * @return string | null
     */
    public function getState(): ?string
    {
        return $this->state;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'id' => $this->getId(),
        ];

        if (is_null($this->getWasViewed()) === false) {
            $data['wasViewed'] = $this->getWasViewed();
        }

        if (is_null($this->getAnswer()) === false) {
            $data['answer'] = $this->getAnswer()->toArray();
        }

        if (is_null($this->getState()) === false) {
            $data['state'] = $this->getState();
        }

        return $data;
    }
}

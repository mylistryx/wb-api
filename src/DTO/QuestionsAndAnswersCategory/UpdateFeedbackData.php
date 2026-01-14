<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class UpdateFeedbackData
{
    /**
     * @param int           $id
     * @param bool | null   $wasViewed
     * @param string | null $text
     */
    public function __construct(
        private readonly int $id,
        private readonly ?bool $wasViewed = null,
        private readonly ?string $text = null,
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
     * @return string | null
     */
    public function getText(): ?string
    {
        return $this->text;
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

        if (is_null($this->getText()) === false) {
            $data['text'] = $this->getText();
        }

        return $data;
    }
}

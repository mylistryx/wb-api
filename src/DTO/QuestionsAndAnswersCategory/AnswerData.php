<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class AnswerData
{
    /**
     * @param string $text
     */
    public function __construct(
        private readonly string $text,
    ) {
    }

    /**
     * @return string
     */
    public function getText(): string
    {
        return $this->text;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'text' => $this->getText()
        ];
    }
}
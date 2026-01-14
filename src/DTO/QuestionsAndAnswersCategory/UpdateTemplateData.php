<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

class UpdateTemplateData
{
    /**
     * @param string $name
     * @param int    $templateId
     * @param string $text
     */
    public function __construct(
        private readonly string $name,
        private readonly int $templateId,
        private readonly string $text,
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
    public function getTemplateId(): int
    {
        return $this->templateId;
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
            'name' => $this->getName(),
            'templateID' => $this->getTemplateId(),
            'text' => $this->getText(),
        ];
    }
}

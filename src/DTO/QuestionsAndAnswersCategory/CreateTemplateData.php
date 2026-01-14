<?php

namespace mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory;

use mylistryx\WildberriesApi\Enum\TemplateTypeEnum;

class CreateTemplateData
{
    /**
     * @param string           $name
     * @param TemplateTypeEnum $templateType
     * @param string           $text
     */
    public function __construct(
        private readonly string $name,
        private readonly TemplateTypeEnum $templateType,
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
     * @return TemplateTypeEnum
     */
    public function getTemplateType(): TemplateTypeEnum
    {
        return $this->templateType;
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
            'templateType' => $this->getTemplateType()->value,
            'text' => $this->getText(),
        ];
    }
}

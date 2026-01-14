<?php

namespace mylistryx\WildberriesApi\DTO\ContentViewingCategory;

use mylistryx\WildberriesApi\Enum\WithPhotoFilterEnum;

class FilterData
{
    /**
     * @param WithPhotoFilterEnum $withPhoto
     * @param string|null $textSearch
     * @param bool $allowedCategoriesOnly
     * @param array|null $tagIds
     */
    public function __construct(
        private readonly WithPhotoFilterEnum $withPhoto = WithPhotoFilterEnum::ALL_KT,
        private readonly ?string $textSearch = null,
        private readonly ?bool $allowedCategoriesOnly = null,
        private readonly ?array $tagIds = null
    ) {
    }

    /**
     * @return WithPhotoFilterEnum
     */
    public function getWithPhoto(): WithPhotoFilterEnum
    {
        return $this->withPhoto;
    }

    /**
     * @return string | null
     */
    public function getTextSearch(): ?string
    {
        return $this->textSearch;
    }

    /**
     * @return bool
     */
    public function isAllowedCategoriesOnly(): bool
    {
        return $this->allowedCategoriesOnly;
    }

    /**
     * @return array | null
     */
    public function getTagIds(): ?array
    {
        return $this->tagIds;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data = [
            'withPhoto' => $this->getWithPhoto()->value
        ];

        if (is_null($this->getTagIds()) === false) {
            $data['tagIDs'] = $this->getTagIds();
        }

        if (is_null($this->getTextSearch()) === false) {
            $data['textSearch'] = $this->getTextSearch();
        }

        if (is_null($this->isAllowedCategoriesOnly()) === false) {
            $data['allowedCategoriesOnly'] = $this->isAllowedCategoriesOnly();
        }

        return $data;
    }
}

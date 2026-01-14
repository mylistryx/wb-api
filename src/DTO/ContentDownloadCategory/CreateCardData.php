<?php

namespace mylistryx\WildberriesApi\DTO\ContentDownloadCategory;

class CreateCardData
{
    /**
     * @param string | null $vendorCode
     * @param array | null  $sizes
     * @param array | null  $characteristics
     */
    public function __construct(
        private ?string $vendorCode,
        private ?array $sizes,
        private ?array $characteristics
    ) {

    }

    /**
     * @return string | null
     */
    public function getVendorCode(): ?string
    {
        return $this->vendorCode;
    }

    /**
     * @return array | null
     */
    public function getSizes(): ?array
    {
        return $this->sizes;
    }

    /**
     * @return array | null
     */
    public function getCharacteristics(): ?array
    {
        return $this->characteristics;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'vendorCode' => $this->getVendorCode(),
            'sizes' => $this->getSizes(),
            'characteristics' => $this->getCharacteristics(),
        ];
    }
}
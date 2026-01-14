<?php

namespace mylistryx\WildberriesApi\DTO\ContentDownloadCategory;

class UpdateCardData
{
    /**
     * @param int           $nmId
     * @param string        $vendorCode
     * @param array         $sizes
     * @param array         $characteristics
     * @param int | null    $imtId
     * @param int | null    $objectId
     * @param string | null $object
     * @param array | null  $mediaFiles
     */
    public function __construct(
        private readonly int $nmId,
        private readonly string $vendorCode,
        private readonly array $sizes,
        private readonly array $characteristics,
        private readonly ?int $imtId = null,
        private readonly ?int $objectId = null,
        private readonly ?string $object = null,
        private readonly ?array $mediaFiles = null,
    ) {

    }

    /**
     * @return int
     */
    public function getNmId(): int
    {
        return $this->nmId;
    }

    /**
     * @return string
     */
    public function getVendorCode(): string
    {
        return $this->vendorCode;
    }

    /**
     * @return array
     */
    public function getSizes(): array
    {
        return $this->sizes;
    }

    /**
     * @return array
     */
    public function getCharacteristics(): array
    {
        return $this->characteristics;
    }

    /**
     * @return int | null
     */
    public function getImtId(): ?int
    {
        return $this->imtId;
    }

    /**
     * @return int | null
     */
    public function getObjectId(): ?int
    {
        return $this->objectId;
    }

    /**
     * @return string | null
     */
    public function getObject(): ?string
    {
        return $this->object;
    }

    /**
     * @return array | null
     */
    public function getMediaFiles(): ?array
    {
        return $this->mediaFiles;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'imtID' => $this->getImtId(),
            'nmID' => $this->getNmId(),
            'vendorCode' => $this->getVendorCode(),
            'sizes' => $this->getSizes(),
            'object' => $this->getObject(),
            'objectID' => $this->getObjectId(),
            'characteristics' => $this->getCharacteristics(),
            'mediaFiles' => $this->getMediaFiles(),
        ];
    }
}

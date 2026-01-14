<?php

namespace mylistryx\WildberriesApi\DTO\Marketplace;

class SgtinData
{

    /**
     * @param string $code
     */
    public function __construct(
        private readonly string $code,
    ) {
    }

    /**
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'code' => $this->getCode(),
        ];
    }
}
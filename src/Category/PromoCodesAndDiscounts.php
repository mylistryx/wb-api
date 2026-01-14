<?php

namespace mylistryx\WildberriesApi\Category;

use DateTimeImmutable;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\PromoCodesAndDiscountsCategory\UpdateDiscountsData;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;

class PromoCodesAndDiscounts extends AbstractApiCategory
{
    private const UPDATE_DISCOUNTS_URL = 'https://discounts-prices-api.wb.ru/api/v2/upload/task';

    /**
     * POST https://discounts-prices-api.wb.ru/api/v2/upload/task
     * Установить цены и скидки
     *
     * @param UpdateDiscountsData[] $updateDiscountsData
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updatePriceAndDiscount(array $updateDiscountsData): array
    {
        $url = self::UPDATE_DISCOUNTS_URL;
        $body = [];

        foreach ($updateDiscountsData as $updateData) {
            if (!$updateData instanceof UpdateDiscountsData) {
                throw new BadRequestException(
                    'Для установки скидок Wildberries необходимо передавать массив объектов ' . UpdateDiscountsData::class,
                    400
                );
            }

            $body[] = $updateData->toArray();
        }

        return $this->apiClient->post($url, ['data' => $body]);
    }
}
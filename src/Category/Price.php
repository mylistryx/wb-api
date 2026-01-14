<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\PriceCategory\CreatePriceData;
use mylistryx\WildberriesApi\Enum\QuantityEnum;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class Price extends AbstractApiCategory
{
    private const PRICE_INFO_URL = '/public/api/v1/info';
    private const CREATE_PRICE_URL = '/public/api/v1/prices';
    private const GET_GOODS = '/api/v2/list/goods/filter';

    /**
     * GET https://discounts-prices-api.wb.ru/api/v2/list/goods/filter
     *
     * Получить товары и цены
     *
     * @param int $limit
     * @param int $offset
     * @param int|null $filterNmID
     * @return array
     * @throws BadRequestException
     * @throws GuzzleException
     */
    public function getGoods(int $limit = 1000, int $offset = 0, int $filterNmID = null): array
    {
        $query = [
            'limit' => $limit,
            'offset' => $offset,
            'filterNmID' => $filterNmID,
        ];

        return $this->apiClient->get(self::GET_GOODS, $query);
    }


    /**
     * @deprecated
     * GET https://suppliers-api.wildberries.ru/public/api/v1/info
     *
     * Получение информации о ценах.
     *
     * @param QuantityEnum $quantity
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getPriceInfo(QuantityEnum $quantity): array
    {
        $query = [
            'quantity' => $quantity->value,
        ];

        return $this->apiClient->get(self::PRICE_INFO_URL, $query);
    }

    /**
     * @deprecated
     * POST https://suppliers-api.wildberries.ru/public/api/v1/prices
     * Загрузка цен
     *
     * @param CreatePriceData[] $pricesData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createPrice(array $pricesData): array
    {
        $body = [];

        foreach ($pricesData as $createPriceData) {
            if (!$createPriceData instanceof CreatePriceData) {
                throw new BadRequestException(
                    'Для загрузки цен Wildberries необходимо передавать массив объектов \mylistryx\WildberriesApi\DTO\PriceCategory\CreatePriceData',
                    400
                );
            }

            $body[] = $createPriceData->toArray();
        }

        return $this->apiClient->post(self::CREATE_PRICE_URL, $body);
    }
}
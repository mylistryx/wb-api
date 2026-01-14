<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\ContentViewingCategory\CursorData;
use mylistryx\WildberriesApi\DTO\ContentViewingCategory\FilterData;
use mylistryx\WildberriesApi\DTO\ContentViewingCategory\SortData;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class ContentViewing extends AbstractApiCategory
{
    private const NOMENCLATURE_LIST = '/content/v1/cards/cursor/list';
    private const NOMENCLATURE_WITH_ERROR_LIST = '/content/v1/cards/error/list';
    private const CARD_BY_ARTICLE = '/content/v1/cards/filter';
    private const LIMITS = '/content/v1/cards/limits';

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/cursor/list
     *
     * Список НМ
     *
     * Важно! Карточки, находящиеся в корзине, в ответе метода не выдаются.
     * Получить такие карточки можно только методом "Список НМ, находящихся в корзине".
     *
     * @param CursorData      $cursorData
     * @param FilterData      $filterData
     * @param SortData | null $sortData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getNomenclatureList(
        CursorData $cursorData,
        FilterData $filterData,
        ?SortData $sortData = null
    ): array {
        $body = [
            'sort' => [
                'cursor' => $cursorData->toArray(),
                'filter' => $filterData->toArray(),
            ],
        ];

        if (is_null($sortData) === false) {
            $body['sort']['sort'] = $sortData->toArray();
        }

        return $this->apiClient->post(self::NOMENCLATURE_LIST, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/filter
     *
     * Получение КТ по артикулам продавца
     *
     * @param array $vendorCodes
     * @param bool  $allowedCategoriesOnly
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getCardsByVendorCodes(array $vendorCodes = [], bool $allowedCategoriesOnly = false): array
    {
        $body = [
            'vendorCodes' => $vendorCodes,
            'allowedCategoriesOnly' => $allowedCategoriesOnly,
        ];

        return $this->apiClient->post(self::CARD_BY_ARTICLE, $body);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/cards/error/list
     *
     * Список несозданных НМ с ошибками
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getNomenclatureWithErrorList(): array
    {
        return $this->apiClient->get(self::NOMENCLATURE_WITH_ERROR_LIST);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/cards/limits
     *
     * Метод позволяет получить отдельно бесплатные и платные лимиты продавца на создание карточек товаров.
     * Формула для получения количества карточек, которые можно создать:
     * (freeLimits + paidLimits) - Количество созданных карточек.
     * Созданными считаются все карточки,
     * которые можно получить методами "Список НМ" и "Список НМ, находящихся в корзине".
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getLimits(): array
    {
        return $this->apiClient->get(self::LIMITS);
    }
}

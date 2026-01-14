<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class ContentConfigurator extends AbstractApiCategory
{
    private const CATEGORY_LIST_URL = '/content/v1/object/all';
    private const PARENT_CATEGORY_LIST_URL = '/content/v1/object/parent/all';
    private const CHARACTERISTICS_BY_NAME_URL = '/content/v1/object/characteristics/list/filter';
    private const CHARACTERISTICS_BY_OBJECT_NAME_URL = '/content/v1/object/characteristics/{objectName}';
    private const COLORS_LIST_URL = '/content/v1/directory/colors';
    private const KINDS_LIST_URL = '/content/v1/directory/kinds';
    private const COUNTRIES_LIST_URL = '/content/v1/directory/countries';
    private const SEASONS_LIST_URL = '/content/v1/directory/seasons';
    private const TNVED_LIST_URL = '/content/v1/directory/tnved';

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/object/all
     *
     * Категория товаров
     *
     * @param string $name - Поиск по названию категории
     * @param int    $top - Количество запрашиваемых значений
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getCategoryList(string $name, int $top = 1000): array
    {
        $query = [
            'name' => $name,
            'top' => $top,
        ];

        return $this->apiClient->get(self::CATEGORY_LIST_URL, $query);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/object/parent/all
     *
     * Родительские категории товаров
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getParentCategoryList(): array
    {
        return $this->apiClient->get(self::PARENT_CATEGORY_LIST_URL);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/object/characteristics/list/filter
     *
     * Характеристики для создания КТ по всем подкатегориям
     *
     * @param string $name - Поиск по родительской категории.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getCharacteristicsByName(string $name): array
    {
        $query = [
            'name' => $name,
        ];

        return $this->apiClient->get(self::CHARACTERISTICS_BY_NAME_URL, $query);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/object/characteristics/{objectName}
     *
     * Характеристики для создания КТ для категории товара
     *
     * @param string $objectName - Поиск по наименованию категории
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getCharacteristicsByObjectName(string $objectName): array
    {
        $url = str_replace('{objectName}', $objectName, self::CHARACTERISTICS_BY_OBJECT_NAME_URL);

        return $this->apiClient->get($url);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/directory/colors
     *
     * Цвет
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getColorsList(): array
    {
        return $this->apiClient->get(self::COLORS_LIST_URL);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/directory/kinds
     *
     * Пол
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getKindsList(): array
    {
        return $this->apiClient->get(self::KINDS_LIST_URL);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/directory/countries
     *
     * Страна производства
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getCountriesList(): array
    {
        return $this->apiClient->get(self::COUNTRIES_LIST_URL);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/directory/seasons
     *
     * Страна производства
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getSeasonsList(): array
    {
        return $this->apiClient->get(self::SEASONS_LIST_URL);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/directory/tnved
     *
     * ТНВЭД код
     *
     * @param string | null $objectName
     * @param string | null $tnvedsLike
     *
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getTnvedList(?string $objectName = null, ?string $tnvedsLike = null): array
    {
        $query = [
            'objectName' => $objectName,
            'tnvedsLike' => $tnvedsLike,
        ];

        return $this->apiClient->get(self::TNVED_LIST_URL, $query);
    }
}

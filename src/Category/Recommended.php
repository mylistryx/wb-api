<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class Recommended extends AbstractApiCategory
{
    /**
     * Получение списка рекомендаций
     */
    private const GET_RECOMMENDED_LIST = '/api/v1/list';
    
    /**
     * Добавление рекомендаций
     */
    private const ADD_RECOMMENDED = '/api/v1/ins';

    /**
     * Управление рекомендациями
     */
    private const SET_RECOMMENDED = '/api/v1/set';

    /**
     * Удаление рекомендаций
     */
    private const DELETE_RECOMMENDED = '/api/v1/del';

    /**
     * GET https://recommend-api.wb.ru/api/v1/list
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    private function getRecommendedList(): array
    {
        return $this->apiClient->get(self::GET_RECOMMENDED_LIST);
    }

    /**
     * POST https://recommend-api.wildberries.ru/api/v1/ins
     *
     * Метод позволяет добавить рекомендации к товару.
     * `ВАЖНО!` Если запрос прошел успешно (код ответа 200), а рекомендации не добавилась,
     * то Вам необходимо проверить корректность отправленных значений.
     * На данный момент в методе не предусмотрена валидация значений параметров.
     * Тщательно проверяйте данные перед отправкой.
     *
     * @param int   $nmId
     * @param array $recomNmIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    private function addRecommended(int $nmId, array $recomNmIds = []): array
    {
        $body = [
            'nm' => $nmId,
            'recom' => $recomNmIds
        ];

        return $this->apiClient->post(self::ADD_RECOMMENDED, $body);
    }

    /**
     * POST https://recommend-api.wildberries.ru/api/v1/set
     *
     * @param int   $nmId
     * @param array $recomNmIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    private function setRecommended(int $nmId, array $recomNmIds = []): array
    {
        $body = [
            'nm' => $nmId,
            'recom' => $recomNmIds
        ];

        return $this->apiClient->post(self::SET_RECOMMENDED, $body);
    }

    /**
     * POST https://recommend-api.wildberries.ru/api/v1/del
     *
     * Метод позволяет удалить рекомендации.
     * `ВАЖНО!` Если запрос прошел успешно (код ответа 200), а рекомендации не добавилась,
     * то Вам необходимо проверить корректность отправленных значений.
     * На данный момент в методе не предусмотрена валидация значений параметров.
     * Тщательно проверяйте данные перед отправкой.
     *
     * @param int   $nmId
     * @param array $recomNmIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    private function deleteRecommended(int $nmId, array $recomNmIds = []): array
    {
        $body = [
            'nm' => $nmId,
            'recom' => $recomNmIds
        ];

        return $this->apiClient->post(self::DELETE_RECOMMENDED, $body);
    }
}
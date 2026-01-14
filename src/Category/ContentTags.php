<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\Enum\ColorEnum;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class ContentTags extends AbstractApiCategory
{
    private const GET_TAGS = '/content/v1/tags';
    private const CREATE_TAG = '/content/v1/tag';
    private const UPDATE_TAG = '/content/v1/tag/{id}';
    private const DELETE_TAG = '/content/v1/tag/{id}';
    private const LINK_TAGS = '/content/v1/tag/nomenclature/link';

    /**
     * GET https://suppliers-api.wildberries.ru/content/v1/tags
     *
     * Список тегов
     *
     * Метод позволяет получить список существующих тегов продавца.
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function getTags(): array
    {
        return $this->apiClient->get(self::GET_TAGS);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/tag
     *
     * Создание тэга
     *
     * Метод позволяет создать тег.
     * Завести можно 8 тегов.
     * Максимальная длина тега 15 символов.
     *
     * @param ColorEnum $color
     * @param string    $name
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createTag(ColorEnum $color, string $name): array
    {
        $body = [
            'color' => $color->value,
            'name' => $name,
        ];

        return $this->apiClient->post(self::CREATE_TAG, $body);
    }

    /**
     * PATCH https://suppliers-api.wildberries.ru/content/v1/tag/{id}
     *
     * Изменение тега
     *
     * Метод позволяет изменять информацию о теге (имя и цвет).
     *
     * @param int       $id
     * @param ColorEnum $color
     * @param string    $name
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updateTag(int $id, ColorEnum $color, string $name): array
    {
        $url = str_replace('{id}', $id, self::UPDATE_TAG);

        $body = [
            'color' => $color->value,
            'name' => $name,
        ];

        return $this->apiClient->patch($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/content/v1/tag/{id}
     *
     * Удаление тега
     *
     * Метод позволяет удалить тег.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteTag(int $id): array
    {
        $url = str_replace('{id}', $id, self::DELETE_TAG);

        return $this->apiClient->delete($url);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/tag/nomenclature/link
     *
     * Управление тегами в КТ
     *
     * Метод позволяет добавить теги к КТ и снять их с КТ.
     * При снятии тега с КТ сам тег не удаляется.
     * К карточке можно добавить 8 тегов.
     *
     * Что бы снять теги с КТ, необходимо передать пустой массив.
     * Чтобы добавить теги к уже имеющимся в КТ, необходимо в запросе передать новые теги и теги, которые уже есть в КТ.
     *
     * @param int   $nmId
     * @param array $tagsIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function linkTags(int $nmId, array $tagsIds = []): array
    {
        $body = [
            'nmID' => $nmId,
            'tagsIDs' => $tagsIds,
        ];

        return $this->apiClient->post(self::LINK_TAGS, $body);
    }
}

<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\ContentTrashCategory\TrashListData;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;

class ContentTrash extends AbstractApiCategory
{
    private const TRASH_LIST = '/content/v1/cards/trash/list';

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/trash/list
     *
     * @param TrashListData $trashListData
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException
     */
    public function trashList(TrashListData $trashListData): array
    {
        $body = [
            'sort' => $trashListData->toArray(),
        ];

        return $this->apiClient->post(self::TRASH_LIST, $body);
    }
}

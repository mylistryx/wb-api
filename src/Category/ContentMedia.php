<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class ContentMedia extends AbstractApiCategory
{
    private const MEDIA_SAVE_URL = '/content/v1/media/save';
    private const SET_MEDIA_FILE_URL = '/content/v1/media/file';

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/media/save
     *
     * Изменение медиа контента КТ
     *
     * @param string $vendorCode
     * @param array  $paths
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException
     */
    public function saveMedia(string $vendorCode, array $paths): array
    {
        $body = [
            'vendorCode' => $vendorCode,
            'data' => $paths,
        ];

        return $this->apiClient->post(self::MEDIA_SAVE_URL, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/media/file
     *
     * Добавление медиа контента в КТ
     *
     * TODO Обязательно протестировать
     *
     * @param string $vendorCode
     * @param int    $photoNumber
     * @param string $fileContent
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function setMediaFileUrl(string $vendorCode, int $photoNumber, string $fileContent): array
    {
        $headers = [
            'X-Vendor-Code' => $vendorCode,
            'X-Photo-Number' => $photoNumber,
        ];

        $options = [
            'multipart' => [
                [
                    'name' => 'uploadFile',
                    'contents' => $fileContent,
                ]
            ],
            'headers' => $headers
        ];

        $response = $this->apiClient->getClient()->post(self::SET_MEDIA_FILE_URL, $options);

        return $this->apiClient->getResponse($response);
    }
}
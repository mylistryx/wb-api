<?php

namespace mylistryx\WildberriesApi\Old;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;
use yii\web\TooManyRequestsHttpException;

class WildberriesContentApi
{
    private const NOMENCLATURE_LIST = '/content/v2/get/cards/list';
    private const NOMENCLATURE_WITH_ERROR_LIST = '/content/v2/cards/error/list';
    private const CARD_BY_ARTICLE = '/content/v1/cards/filter';
    private const GENERATE_BARCODE = '/content/v1/barcodes';
    private const STOCKS = '/api/v3/stocks/{warehouseId}';

    private const BAD_REQUEST = 400;
    private const FORBIDDEN = 403;
    private const TOO_MANY_REQUESTS = 429;

    /**
     * @var GuzzleClient
     */
    private GuzzleClient $client;

    /**
     * @param string $wildberriesContentApiHost
     * @param string $wildberriesContentApiToken
     */
    public function __construct(
        private string $wildberriesContentApiHost,
        private string $wildberriesContentApiToken
    )
    {
        $this->client = new GuzzleClient([
            'base_uri' => $this->wildberriesContentApiHost,
            'http_errors' => false,
            'headers' => [
                'Authorization' => $this->wildberriesContentApiToken,
                'ContentDownload-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'connect_timeout' => 3,
        ]);
    }

    /**
     * @param int $limit
     * @param string|null $updatedAt
     * @param int|null $nmID
     * @param string $searchValue
     * @param string $sortColumn
     * @param bool $ascending
     *
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function getNomenclatureList(
        int    $limit = 100,
        string $updatedAt = null,
        int    $nmID = null,
        string $searchValue = '',
        string $sortColumn = '',
        bool   $ascending = false
    ): array
    {
        $body = [
            "settings" => [
                "sort" => [
                    "ascending" => $ascending
                ],
                "filter" => [
                    "textSearch" => $searchValue,
                    "allowedCategoriesOnly" => true,
                    "tagIDs" => [],
                    "objectIDs" => [],
                    "brands" => [],
                    "imtID" => 0,
                    "withPhoto" => -1
                ],
                "cursor" => [
                    "updatedAt" => $updatedAt,
                    "nmID" => $nmID,
                    "limit" => $limit
                ]
            ]
        ];

        return $this->post(self::NOMENCLATURE_LIST, $body);
    }

    /**
     * @param array $vendorCodes
     *
     * @return array
     *
     * @throws GuzzleException
     */
    public function getCardsByVendorCodes(array $vendorCodes = []): array
    {
        $body = [
            'vendorCodes' => $vendorCodes
        ];

        return $this->post(self::CARD_BY_ARTICLE, $body);
    }

    /**
     * @return array
     *
     * @throws GuzzleException
     */
    public function getNomenclatureWithErrorList(): array
    {
        return $this->get(self::NOMENCLATURE_WITH_ERROR_LIST);
    }

    /**
     * @param array $items
     * @param int $warehouseId
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function setStocks(array $items, int $warehouseId): array
    {
        $result = [];
        if (isset($items[0]) && is_array($items[0])) {
            foreach ($items as $item) {
                $body[] = (object)$item;
            }
        } else {
            $body = [
                (object)$items
            ];
        }
        $chunk = array_chunk($body, 1000);
        foreach ($chunk as $item) {
            $result = $this->put(str_replace(self::STOCKS, '{warehouseId}', $warehouseId), $item);
        }

        return $result;
    }


    /**
     * @param string $uri
     * @param array $body
     *
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     *
     */
    private function post(string $uri, array $body): array
    {
        $response = $this->client->post($uri, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $uri
     * @param array $body
     *
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    private function put(string $uri, array $body): array
    {
        $response = $this->client->put($uri, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $uri
     * @param array $query
     *
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    private function get(string $uri, array $query = []): array
    {
        $response = $this->client->get($uri, ['query' => $query]);

        return $this->getResponse($response);
    }

    /**
     * @param ResponseInterface $response
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws ManyRequestException
     */
    private function getResponse(ResponseInterface $response): array
    {
        $content = $response->getBody()->getContents();

        $responseCode = $response->getStatusCode();

        return match ($responseCode) {
            self::BAD_REQUEST => throw new BadRequestException($content, $responseCode),
            self::FORBIDDEN => throw new ForbiddenException($content, $responseCode),
            self::TOO_MANY_REQUESTS => throw new ManyRequestException($content, $responseCode),
            default => json_decode((string)$content, true) ?? [],
        };
    }
}
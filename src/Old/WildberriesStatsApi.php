<?php

namespace mylistryx\WildberriesApi\Old;

use DateTime;
use Exception;
use GuzzleHttp\Client;

class WildberriesStatsApi
{
    /**
     * @var Client
     */
    private Client $client;

    /**
     * @var array
     */
    private array $headers = [
        'ContentDownload-Type' => 'application/json',
        'Accept' => 'application/json',
    ];

    /**
     * @param string $wildberriesStatsHost
     * @param string $token
     */
    public function __construct(private string $wildberriesStatsHost, private string $token) {
        $this->client = new Client([
            'base_uri' => $this->wildberriesStatsHost,
            'http_errors' => false,
            'headers' => $this->headers,
            'connect_timeout' => 3
        ]);
    }

    /**
     * Получение информации об остатках
     *
     * @param string | null $dateFrom
     * @return array
     * @throws Exception
     */
    public function getStocksInfo(?string $dateFrom = null): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ? (new DateTime())->format('Y-m-d') : (new DateTime($dateFrom))->format('Y-m-d'),
        ];

        return $this->request('/api/v1/supplier/stocks', $query);
    }

    /**
     * Получение информации о заказах
     *
     * @param string | null $dateFrom
     * @param int | null    $flag
     * @return array
     *
     * @throws Exception
     */
    public function getOrdersInfo(?string $dateFrom = null, ?int $flag = 0): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ? (new DateTime())->format('Y-m-d') : (new DateTime($dateFrom))->format('Y-m-d'),
            'flag' => $flag,
        ];

        return $this->request('/api/v1/supplier/orders', $query);
    }

    /**
     * Получение информации о продажах wildberries
     *
     * @param string | null $dateFrom
     * @param int | null    $flag
     *
     * @return array
     *
     * @throws Exception
     */
    public function getSalesInfo(?string $dateFrom = null, ?int $flag = 1): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ? (new DateTime())->format('Y-m-d') : (new DateTime($dateFrom))->format('Y-m-d'),
            'flag' => $flag,
        ];

        return $this->request('/api/v1/supplier/sales', $query);
    }

    /**
     * @param string | null $dateFrom
     * @return array
     * @throws Exception
     */
    public function getIncomesInfo(?string $dateFrom = null): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ? (new DateTime())->format('Y-m-d') : (new DateTime($dateFrom))->format('Y-m-d'),
        ];

        return $this->request('/api/v1/supplier/incomes', $query);
    }

    /**
     * @param DateTime|null $dateFrom
     * @param DateTime|null $dateTo
     * @param int|null      $rrdid
     * @param int | null    $limit
     *
     * @return array
     * @throws Exception
     */
    public function getReportDetail(?DateTime $dateFrom = null, ?DateTime $dateTo = null, ?int $rrdid = 0, ?int $limit = 1000): array {
        $query = [
            'dateFrom' => $dateFrom->format('Y-m-d'),
            'dateTo' => $dateTo->format('Y-m-d'),
            'key' => $this->token,
            'rrdid' => $rrdid,
            'limit' => $limit,
        ];

        return $this->request('/api/v1/supplier/reportDetailByPeriod', $query);
    }

    /**
     * Получение отчетов по КиЗам wildberries
     *
     * @param string | null $dateFrom
     * @return array
     * @throws Exception
     */
    public function getKizReports(?string $dateFrom = null): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ? (new DateTime())->format('Y-m-d') : (new DateTime($dateFrom))->format('Y-m-d')
        ];

        return $this->request('/api/v1/supplier/excise-goods', $query);
    }

    private function request($uri, $query) {
        $query['key'] = $this->token;

        do {
            $response = $this->client->get($uri, [
                'query' => $query,
            ]);
            // 10 секунд пауза, если превысили лимит запросов в минуту
            if ($oneMoreTry = ($response->getStatusCode() == 429)) {
                sleep(10);
            }

        } while ( $oneMoreTry );

        $result = $response->getBody()?->getContents();

        if (isset($result[0]) && $result[0] == 'supplier key not found') {
            return throw new Exception('Ошибка авторизации, проверьте ключ');
        }

        if ($response->getStatusCode() === 400) {
            return throw new Exception('Bad Request');
        }

        return json_decode((string)$result, true) ?? [];
    }
}

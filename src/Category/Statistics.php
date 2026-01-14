<?php

namespace mylistryx\WildberriesApi\Category;

use DateTime;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\Exception\BadRequestException;

class Statistics extends AbstractStatsApiCategory
{
    private const GET_STOCKS_INFO_URL = '/api/v1/supplier/stocks';
    private const GET_ORDERS_INFO_URL = '/api/v1/supplier/orders';
    private const GET_SALES_INFO_URL = '/api/v1/supplier/sales';
    private const GET_INCOMES_INFO_URL = '/api/v1/supplier/incomes';
    private const GET_REPORT_DETAIL_URL = '/api/v1/supplier/reportDetailByPeriod';
    private const GET_REPORT_DETAIL_V2_URL = '/api/v2/supplier/reportDetailByPeriod';
    private const GET_REPORT_DETAIL_V3_URL = '/api/v3/supplier/reportDetailByPeriod';
    private const GET_REPORT_DETAIL_V4_URL = '/api/v4/supplier/reportDetailByPeriod';
    private const GET_REPORT_DETAIL_V5_URL = '/api/v5/supplier/reportDetailByPeriod';

    /**
     * GET  https://statistics-api.wildberries.ru/api/v1/supplier/stocks
     *
     * Получение информации об остатках
     *
     * @param string | null $dateFrom
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     */
    public function getStocksInfo(?string $dateFrom = null): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ?
                (new DateTime())->format('Y-m-d') :
                (new DateTime($dateFrom))->format('Y-m-d'),
        ];

        return $this->apiClient->get(self::GET_STOCKS_INFO_URL, $query);
    }

    /**
     * GET  https://statistics-api.wildberries.ru/api/v1/supplier/orders
     *
     * Получение информации о заказах
     *
     * @param string | null $dateFrom
     * @param int | null    $flag
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     */
    public function getOrdersInfo(?string $dateFrom = null, ?int $flag = 0): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ?
                (new DateTime())->format('Y-m-d') :
                (new DateTime($dateFrom))->format('Y-m-d'),
            'flag' => $flag,
        ];

        return $this->apiClient->get(self::GET_ORDERS_INFO_URL, $query);
    }

    /**
     * GET https://statistics-api.wildberries.ru/api/v1/supplier/sales
     *
     * Получение информации о продажах wildberries
     *
     * @param string | null $dateFrom
     * @param int | null    $flag
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     */
    public function getSalesInfo(?string $dateFrom = null, ?int $flag = 1): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ?
                (new DateTime())->format('Y-m-d') :
                (new DateTime($dateFrom))->format('Y-m-d'),
            'flag' => $flag,
        ];

        return $this->apiClient->get(self::GET_SALES_INFO_URL, $query);
    }

    /**
     * GET https://statistics-api.wildberries.ru/api/v1/supplier/incomes
     *
     * Поставки
     *
     * @param string | null $dateFrom
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     */
    public function getIncomesInfo(?string $dateFrom = null): array
    {
        $query = [
            'dateFrom' => is_null($dateFrom) ?
                (new DateTime())->format('Y-m-d') :
                (new DateTime($dateFrom))->format('Y-m-d'),
        ];

        return $this->apiClient->get(self::GET_INCOMES_INFO_URL, $query);
    }

    /**
     * GET  https://statistics-api.wildberries.ru/api/v1/supplier/reportDetailByPeriod
     *
     * Отчет о продажах по реализации
     *
     * @param DateTime   $dateFrom
     * @param DateTime   $dateTo
     * @param int | null $rrdid
     * @param int | null $limit
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     */
    public function getReportDetail(
        DateTime $dateFrom,
        DateTime $dateTo,
        ?int $rrdid = 0,
        ?int $limit = 1000
    ): array {
        $query = [
            'dateFrom' => $dateFrom->format('Y-m-d'),
            'dateTo' => $dateTo->format('Y-m-d'),
            'rrdid' => $rrdid,
            'limit' => $limit,
        ];

        $url = self::GET_REPORT_DETAIL_URL;
        if ($dateFrom->format('Y-m-d') >= '2023-11-27' && $dateFrom->format('Y-m-d') <= '2024-01-28') {
            $url = self::GET_REPORT_DETAIL_V2_URL;
        }elseif ($dateFrom->format('Y-m-d') >= '2024-01-29') {
            $url = self::GET_REPORT_DETAIL_V5_URL;
        }

        return $this->apiClient->get($url, $query);
    }
}

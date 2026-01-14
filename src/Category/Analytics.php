<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\AnalyticsCategory\NmReportDetailData;
use mylistryx\WildberriesApi\DTO\AnalyticsCategory\NmReportDetailGroupedHistoryData;
use mylistryx\WildberriesApi\DTO\AnalyticsCategory\NmReportDetailHistoryData;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;

class Analytics extends AbstractApiCategory
{
    private const NM_REPORT_DETAIL = '/content/v1/analytics/nm-report/detail';
    private const NM_REPORT_GROUPED = '/content/v1/analytics/nm-report/grouped';
    private const NM_REPORT_DETAIL_HISTORY = '/content/v1/analytics/nm-report/detail/history';
    private const NM_REPORT_GROUPED_HISTORY = '/content/v1/analytics/nm-report/grouped/history';

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/analytics/nm-report/detail
     *
     * Получение статистики КТ за выбранный период, по nmID/предметам/брендам/тегам
     *
     * Получение статистики КТ за выбранный период, по nmID/предметам/брендам/тегам.
     * Поля brandNames,objectIDs, tagIDs, nmIDs могут быть пустыми, тогда в ответе идут все карточки продавца.
     * При выборе нескольких полей в ответ приходят данные по карточкам, у которых есть все выбранные поля.
     * Работает с пагинацией.
     *
     * @param NmReportDetailData $nmReportDetailData
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException
     */
    public function nmReportDetail(NmReportDetailData $nmReportDetailData): array
    {
        return $this->apiClient->post(self::NM_REPORT_DETAIL, $nmReportDetailData->toArray());
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/analytics/nm-report/grouped
     *
     * Получение статистики КТ за период, сгруппированный по предметам, брендам и тегам
     *
     * Получение статистики КТ за период, сгруппированный по предметам, брендам и тегам.
     * Поля brandNames, objectIDs, tagIDs могут быть пустыми, тогда группировка происходит по всем карточкам продавца.
     *
     * @param NmReportDetailData $nmReportDetailData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function nmReportGrouped(NmReportDetailData $nmReportDetailData): array
    {
        return $this->apiClient->post(self::NM_REPORT_GROUPED, $nmReportDetailData->toArray());
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/analytics/nm-report/detail/history
     *
     * Получение статистики КТ по дням/неделям/месяцам по выбранным nmID
     *
     * Получение статистики КТ по дням/неделям/месяцам по выбранным nmID
     *
     * @param NmReportDetailHistoryData $nmReportDetailHistoryData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function nmReportDetailHistory(NmReportDetailHistoryData $nmReportDetailHistoryData): array
    {
        return $this->apiClient->post(self::NM_REPORT_DETAIL_HISTORY, $nmReportDetailHistoryData->toArray());
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/analytics/nm-report/grouped/history
     *
     * Получение статистики КТ по дням/неделям/месяцам за период, сгруппированный по предметам, брендам и тегам
     *
     * Получение статистики КТ по дням/неделям/месяцам за период, сгруппированный по предметам, брендам и тегам.
     * Поля brandNames, objectIDs, tagIDs могут быть пустыми, тогда группировка происходит по всем карточкам продавца.
     * В запросе произведение количества предметов, брендов, тегов не должно быть больше 16.
     *
     * @param NmReportDetailGroupedHistoryData $nmReportDetailHistoryData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function nmReportGroupedHistory(NmReportDetailGroupedHistoryData $nmReportDetailHistoryData): array
    {
        return $this->apiClient->post(self::NM_REPORT_GROUPED_HISTORY, $nmReportDetailHistoryData->toArray());
    }
}

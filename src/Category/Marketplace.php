<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\Marketplace\AddStockData;
use mylistryx\WildberriesApi\DTO\Marketplace\CreatePassersData;
use mylistryx\WildberriesApi\DTO\Marketplace\SgtinData;
use mylistryx\WildberriesApi\Enum\BarcodeHeightEnum;
use mylistryx\WildberriesApi\Enum\BarcodeTypeEnum;
use mylistryx\WildberriesApi\Enum\BarcodeWidthEnum;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class Marketplace extends AbstractApiCategory
{ 
    private const TAKE_LIMIT = 1000;
    private const CREATE_SUPPLY_URL = '/api/v3/supplies';
    private const SUPPLIES_LIST_URL = '/api/v3/supplies';
    private const SUPPLY_INFO_URL = '/api/v3/supplies/{supplyId}';
    private const DELETE_SUPPLY_URL = '/api/v3/supplies/{supplyId}';
    private const SUPPLY_ORDERS_INFO_URL = '/api/v3/supplies/{supplyId}/orders';
    private const ADD_SUPPLY_ORDER_URL = '/api/v3/supplies/{supplyId}/orders/{orderId}';
    private const DELIVER_SUPPLY_URL = '/api/v3/supplies/{supplyId}/deliver';
    private const SUPPLY_BARCODE_INFO_URL = '/api/v3/supplies/{supplyId}/barcode';
    private const SUPPLY_TRBX = '/api/v3/supplies/{supplyId}/trbx';
    private const SUPPLY_ADD_TRBX = '/api/v3/supplies/{supplyId}/trbx';
    private const SUPPLY_DELETE_TRBX = '/api/v3/supplies/{supplyId}/trbx';
    private const ADD_SUPPLY_TO_TRBX = '/api/v3/supplies/{supplyId}/trbx/{trbxId}';
    private const DELETE_SUPPLY_FROM_TRBX = '/api/v3/supplies/{supplyId}/trbx/{trbxId}/orders/{orderId}';
    private const CANCEL_SUPPLY_URL = '/api/v3/orders/{orderId}/cancel';
    private const ORDERS_STATUS_INFO_URL = '/api/v3/orders/status';
    private const ORDERS_INFO_URL = '/api/v3/orders';
    private const NEW_ORDERS_INFO_URL = '/api/v3/orders/new';
    private const WAREHOUSES_LIST_URL = '/api/v3/warehouses';
    private const CREATE_WAREHOUSE = '/api/v3/warehouses';
    private const UPDATE_WAREHOUSE = '/api/v3/warehouses/{warehouseId}';
    private const DELETE_WAREHOUSE = '/api/v3/warehouses/{warehouseId}';
    private const UPDATE_STOCKS_URL = '/api/v3/stocks/{warehouseId}';
    private const DELETE_STOCKS_URL = '/api/v3/stocks/{warehouseId}';
    private const GET_STOCKS_URL = '/api/v3/stocks/{warehouseId}';
    private const META_SGTIN = '/api/v3/orders/{orderId}/meta/sgtin';
    private const STICKERS = '/api/v3/orders/stickers';
    private const META = '/api/v3/orders/{orderId}/meta';
    private const META_DELETE = '/api/v3/orders/{orderId}/meta';
    private const GET_TRBX_STICKERS = '/api/v3/supplies/{supplyId}/trbx/stickers';
    private const META_UIN = '/api/v3/orders/{orderId}/meta/uin';
    private const META_IMEI = '/api/v3/orders/{orderId}/meta/imei';
    private const META_GTIN = '/api/v3/orders/{orderId}/meta/gtin';
    private const EXTERNAL_STICKERS = '/api/v3/files/orders/external-stickers';
    private const GET_OFFICES = '/api/v3/offices';
    private const GET_OFFICES_WITH_PASSES = '/api/v3/passes/offices';
    private const GET_PASSES = '/api/v3/passes';
    private const CREATE_PASSES = '/api/v3/passes';
    private const UPDATE_PASSES = '/api/v3/passes/{passId}';
    private const DELETE_PASSES = '/api/v3/passes/{passId}';

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/passes
     *
     * Создать пропуск
     *
     * Создает пропуск продавца.
     * Пропуск действует 48 часов со времени создания. Метод ограничен одним вызовом в 10 минут.
     *
     * @param CreatePassersData $createPassesData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createPasses(
        CreatePassersData $createPassesData,
    ): array {

        $body = $createPassesData->toArray();

        return $this->apiClient->post(self::CREATE_PASSES, $body);
    }

    /**
     * PUT https://suppliers-api.wildberries.ru/api/v3/passes/{passId}
     *
     * Обновить пропуск
     *
     * Обновляет данные пропуска продавца.
     *
     * @param int               $passId
     * @param CreatePassersData $createPassesData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updatePasses(
        int $passId,
        CreatePassersData $createPassesData,
    ): array {
        $url = str_replace('{passId}', $passId, self::UPDATE_PASSES);

        $body = [
            $createPassesData->toArray(),
        ];

        return $this->apiClient->put($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/passes/{passId}
     *
     * Удалить пропуск
     *
     * Удаляет пропуск продавца.
     *
     * @param int $passId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deletePasses(
        int $passId,
    ): array {
        $url = str_replace('{passId}', $passId, self::DELETE_PASSES);

        return $this->apiClient->delete($url);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/offices
     *
     * Получить список складов WB
     *
     * Возвращает список всех складов WB для привязки к складам продавца.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getOffices(): array
    {
        return $this->apiClient->get(self::GET_OFFICES);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/passes/offices
     *
     * Получить список складов, для которых требуется пропуск
     *
     * Возвращает список складов для привязки к пропуску продавца.
     * Обратите внимание: данные, которые возвращает метод, могут меняться.
     * Рекомендуем периодически синхронизировать список.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getOfficesWithPasses(): array
    {
        return $this->apiClient->get(self::GET_OFFICES_WITH_PASSES);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/passes
     *
     * Получить список пропусков
     *
     * Возвращает список всех пропусков продавца.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getPasses(): array
    {
        return $this->apiClient->get(self::GET_PASSES);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/files/orders/external-stickers
     *
     * Получить список ссылок на этикетки для сборочных заданий, которые требуются при кроссбордере
     *
     * Возвращает список ссылок на этикетки для сборочных заданий, которые требуются при кроссбордере.
     *
     * Ограничения при работе с методом:
     *
     * Нельзя запросить больше 100 этикеток за раз (не более 100 идентификаторов сборочных заданий в запросе).
     * Метод возвращает этикетки только для сборочных заданий, находящихся на сборке (в статусе confirm).
     *
     * @param array $orders
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function externalStickers(
        array $orders,
    ): array {

        $body = [
            'orders' => $orders,
        ];

        return $this->apiClient->post(self::EXTERNAL_STICKERS, $body);
    }

    /**
     * PUT https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/meta/gtin
     *
     * Закрепить за сборочным заданием GTIN
     *
     * Обновляет GTIN сборочного задания. У одного сборочного задания может быть только один GTIN.
     * Добавлять маркировку можно только для заказов в статусе confirm
     *
     * @param int    $orderId
     * @param string $gtin
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function metaGtin(int $orderId, string $gtin): array
    {
        $url = str_replace('{orderId}', $orderId, self::META_GTIN);

        $body = [
            'gtin' => $gtin
        ];

        return $this->apiClient->put($url, $body);
    }

    /**
     * PUT https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/meta/imei
     *
     * Закрепить за сборочным заданием IMEI
     *
     * Обновляет IMEI сборочного задания. У одного сборочного задания может быть только один IMEI.
     * Добавлять маркировку можно только для заказов в статусе confirm.
     *
     * @param int    $orderId
     * @param string $imei
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function metaImei(int $orderId, string $imei): array
    {
        $url = str_replace('{orderId}', $orderId, self::META_IMEI);

        $body = [
            'imei' => $imei
        ];

        return $this->apiClient->put($url, $body);
    }

    /**
     * PUT https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/meta/uin
     *
     * Закрепить за сборочным заданием УИН (уникальный идентификационный номер)
     *
     * Обновляет УИН сборочного задания. У одного сборочного задания может быть только один УИН.
     * Добавлять маркировку можно только для заказов в статусе confirm.
     *
     * @param int    $orderId
     * @param string $uin
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function metaUin(int $orderId, string $uin): array
    {
        $url = str_replace('{orderId}', $orderId, self::META_UIN);

        $body = [
            'uin' => $uin
        ];

        return $this->apiClient->put($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/meta
     *
     * Удалить метаданные сборочного задания
     *
     * Удаляет значение метаданных заказа для переданного ключа.
     * Возможные метаданные imei, uin, gtin.
     * Передается только одно значение.Возвращает метаданные заказа. Возможные метаданные imei, uin, gtin.
     *
     * @param int    $orderId
     * @param string $key
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteMeta(int $orderId, string $key): array
    {
        $url = str_replace('{orderId}', $orderId, self::META_DELETE) . "?key=$key";

        return $this->apiClient->delete($url);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/meta
     *
     * Получить метаданные сборочного задания
     *
     * Возвращает метаданные заказа. Возможные метаданные imei, uin, gtin.
     *
     * @param int $orderId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function meta(int $orderId): array
    {
        $url = str_replace('{orderId}', $orderId, self::META);

        return $this->apiClient->get($url);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/orders/stickers
     *
     * Получить этикетки для сборочных заданий
     *
     * Возвращает список этикеток по переданному массиву сборочных заданий.
     * Можно запросить этикетку в формате svg, zplv (вертикальный), zplh (горизонтальный), png.
     *
     * Ограничения при работе с методом:
     *
     * Нельзя запросить больше 100 этикеток за раз (не более 100 идентификаторов сборочных заданий в запросе).
     * Метод возвращает этикетки только для сборочных заданий, находящихся на сборке (в статусе confirm).
     * Доступные размеры:
     * 580x400 пикселей, при параметрах width = 58, height = 40
     * 400x300 пикселей, при параметрах width = 40, height = 30
     *
     * @param array             $orders
     * @param BarcodeTypeEnum   $type
     * @param BarcodeWidthEnum  $width
     * @param BarcodeHeightEnum $height
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function stickers(
        array $orders,
        BarcodeTypeEnum $type,
        BarcodeWidthEnum $width,
        BarcodeHeightEnum $height
    ): array {
        $query = [
            'type' => $type->value,
            'width' => $width->value,
            'height' => $height->value,
        ];

        $url = self::STICKERS . '?' . http_build_query($query);

        $body = [
            'orders' => $orders,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/meta/sgtin
     *
     * Закрепить за сборочным заданием КиЗ (маркировку Честного знака)
     *
     * Метод позволяет закрепить за сборочным заданием КиЗ (маркировку Честного знака).
     * У одного сборочного задания не может быть больше 24 маркировок.
     * Добавлять маркировку можно только для заказов в статусе confirm.
     *
     *
     * Важно! Получить загруженные КиЗ можно только в личном кабинете. Для этого необходимо:
     *
     * 1. Зайти в раздел Маркетплейс - Сборочные задания
     * 2. Пройти в любую из перечисленных вкладок (На сборке, В доставке, Архив)
     * 3. Зайти в детализацию поставки
     * 4. Нажать кнопку "Выгрузить в Excel"
     * 5. В полученном файле открыть лист КИЗы
     * Получить загруженные КиЗ можно по всем заказам, кроме: Новые, Отменено продавцом.
     *
     * С правилами работы с КиЗ можно ознакомиться тут: https://честныйзнак.рф
     *
     * О реализации API-функционала для получения загруженных КиЗ будет сообщено в разделе Новости, на портале продавцов.
     *
     * @param int         $orderId
     * @param SgtinData[] $sgtins
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function metaSgtin(int $orderId, array $sgtins): array
    {
        $url = str_replace('{orderId}', $orderId, self::META_SGTIN);

        $sgtinsData = [];

        foreach ($sgtins as $sgtin) {
            if (!$sgtin instanceof SgtinData) {
                throw new BadRequestException(
                    'Для закрепления КиЗ необходимо передавать массив объектов ' . SgtinData::class,
                    400
                );
            }

            $sgtinsData[] = $sgtin->toArray();

        }

        $body = [
            'sgtin' => $sgtinsData,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/supplies
     *
     * Список поставок
     *
     * @param int $limit
     * @param int $next
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function suppliesList(int $next, int $limit = self::TAKE_LIMIT): array
    {
        $query = [
            'limit' => $limit,
            'next' => $next,
        ];

        return $this->apiClient->get(self::SUPPLIES_LIST_URL, $query);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/supplies
     *
     * Новая поставка
     *
     * @param string $name
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createSupply(string $name): array
    {
        $body = [
            'name' => $name,
        ];

        return $this->apiClient->post(self::CREATE_SUPPLY_URL, $body);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}
     *
     * Получить информацию о поставке
     *
     * Возвращает информацию о поставке.
     *
     * @param string $supplyId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function getSupplyInfo(string $supplyId): array
    {
        $url = str_replace('{supplyId}', $supplyId, self::SUPPLY_INFO_URL);

        return $this->apiClient->get($url);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}
     *
     * Удалить поставку
     *
     * Удаляет поставку, если она активна и за ней не закреплено ни одно сборочное задание.
     *
     * @param string $supplyId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteSupply(string $supplyId): array
    {
        $url = str_replace('{supplyId}', $supplyId, self::DELETE_SUPPLY_URL);

        return $this->apiClient->delete($url);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/orders
     *
     * Получить список заказов поставки
     *
     * @param string $supplyId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function getSupplyOrders(string $supplyId): array
    {
        $url = str_replace('{supplyId}', $supplyId, self::SUPPLY_ORDERS_INFO_URL);

        return $this->apiClient->get($url);
    }

    /**
     * PATCH https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/orders/{orderId}
     *
     * Добавить к поставке сборочное задание
     *
     * Добавляет к поставке сборочное задание и переводит его в статус confirm ("На сборке").
     * Также может перемещать сборочное задание между активными поставками, либо из закрытой в активную при условии,
     * что сборочное задание требует повторной отгрузки.
     * Добавить в поставку возможно только задания с соответствующим сКГТ-признаком (isLargeCargo),
     * либо если поставке ещё не присвоен сКГТ-признак (isLargeCargo = null).
     *
     * Важно!
     * В пустую поставку можно добавить сборочное задание любого габаритного типа.
     * После добавления первого задания поставка приобретает габаритный тип этого задания,
     * см. значение поля cargoType в ответе метода "Получить информацию о поставке".
     * После этого добавить в поставку можно только те задания, габаритный тип которых соответствует таковому у поставки.
     *
     * @param string $supplyId
     * @param int    $orderId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function addSupplyOrder(string $supplyId, int $orderId): array
    {
        $url = str_replace(['{supplyId}', '{orderId}'], [$supplyId, $orderId], self::ADD_SUPPLY_ORDER_URL);

        return $this->apiClient->patch($url);
    }

    /**
     * PATCH https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/deliver
     *
     * Передать поставку в доставку
     *
     * @param string $supplyId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deliverSupply(string $supplyId): array
    {
        $url = str_replace('{supplyId}', $supplyId, self::DELIVER_SUPPLY_URL);

        return $this->apiClient->patch($url);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/barcode
     *
     * Получить QR поставки
     *
     * Возвращает QR в svg, zplv (вертикальный), zplh (горизонтальный), png.
     * Можно получить, только если поставка передана в доставку.
     *
     * Доступные размеры:
     * 580x400 пикселей
     *
     * @param string          $supplyId
     * @param BarcodeTypeEnum $type
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getSupplyBarcode(
        string $supplyId,
        BarcodeTypeEnum $type,
    ): array {
        $url = str_replace('{supplyId}', $supplyId, self::SUPPLY_BARCODE_INFO_URL);

        $query = [
            'type' => $type->value,
        ];

        return $this->apiClient->get($url, $query);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/trbx/stickers
     *
     * Получить стикеры коробов поставки
     *
     * Возвращает стикеры QR в svg, zplv (вертикальный), zplh (горизонтальный), png.
     * Можно получить, только если в коробе есть заказы.
     *
     * Размер стикеров: 580x400 пикселей
     *
     * @param string          $supplyId
     * @param BarcodeTypeEnum $type
     * @param array           $trbxIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getTrbxStickers(
        string $supplyId,
        BarcodeTypeEnum $type,
        array $trbxIds,
    ): array {
        $url = str_replace('{supplyId}', $supplyId, self::GET_TRBX_STICKERS) . "?type={$type->value}";

        $body = [
            'trbxIds' => $trbxIds,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/trbx
     *
     * Получить список коробов поставки
     *
     * Возвращает список коробов и идентификаторы заказов, входящих в них.
     *
     * @param string $supplyId
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getSupplyTrbx(
        string $supplyId,
    ): array {
        $url = str_replace('{supplyId}', $supplyId, self::SUPPLY_TRBX);

        return $this->apiClient->get($url);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/trbx
     *
     * Добавить короба к поставке
     *
     * Добавляет требуемое количество коробов в поставку. Можно добавить, только пока поставка на сборке.
     *
     * @param string $supplyId
     * @param int    $amount
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getSupplyAddTrbx(
        string $supplyId,
        int $amount,
    ): array {
        $url = str_replace('{supplyId}', $supplyId, self::SUPPLY_ADD_TRBX);

        $body = [
            'amount' => $amount,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/trbx
     *
     * Удалить короба из поставки
     *
     * Убирает заказы из перечисленных коробов поставки и удаляет короба. Можно удалить, только пока поставка на сборке.
     *
     * @param string $supplyId
     * @param array  $trbxIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getSupplyDeleteTrbx(
        string $supplyId,
        array $trbxIds,
    ): array {
        $url = str_replace('{supplyId}', $supplyId, self::SUPPLY_DELETE_TRBX);

        $body = [
            'trbxIds' => $trbxIds,
        ];

        return $this->apiClient->delete($url, $body);
    }

    /**
     * PATCH https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/trbx/{trbxId}
     *
     * Добавить заказы к коробу
     *
     * Добавляет заказы в короб для выбранной поставки. Можно добавить, только пока поставка на сборке.
     *
     * @param string $supplyId
     * @param string $trbxId
     * @param array  $orderIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function addSupplyToTrbx(
        string $supplyId,
        string $trbxId,
        array $orderIds,
    ): array {
        $url = str_replace(['{supplyId}', '{trbxId}'], [$supplyId, $trbxId], self::ADD_SUPPLY_TO_TRBX);

        $body = [
            'orderIds' => $orderIds,
        ];

        return $this->apiClient->patch($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/supplies/{supplyId}/trbx/{trbxId}/orders/{orderId}
     *
     * Удалить заказ из короба
     *
     * Удаляет заказ из короба выбранной поставки. Можно удалить, только пока поставка на сборке.
     *
     * @param string $supplyId
     * @param string $trbxId
     * @param int    $orderId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteSupplyFromTrbx(
        string $supplyId,
        string $trbxId,
        int $orderId,
    ): array {
        $url = str_replace(
            ['{supplyId}', '{trbxId}', '{orderId}'],
            [$supplyId, $trbxId, $orderId],
            self::DELETE_SUPPLY_FROM_TRBX
        );

        return $this->apiClient->delete($url);
    }

    /**
     * PATCH https://suppliers-api.wildberries.ru/api/v3/orders/{orderId}/cancel
     *
     * Отменить сборочное задание
     *
     * @param int $orderId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function cancelOrder(int $orderId): array
    {
        $url = str_replace('{orderId}', $orderId, self::CANCEL_SUPPLY_URL);

        return $this->apiClient->patch($url);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/orders/status
     *
     * Получить статусы сборочных заданий
     *
     * @param array $orderIds
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getOrderStatus(array $orderIds): array
    {
        $body = [
            'orders' => $orderIds,
        ];

        return $this->apiClient->post(self::ORDERS_STATUS_INFO_URL, $body);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/orders
     *
     * Получить информацию по сборочным заданиям
     *
     * @param int        $limit
     * @param int        $next
     * @param int | null $dateFrom
     * @param int | null $dateTo
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getOrdersInfo(
        int $next,
        int $limit = self::TAKE_LIMIT,
        ?int $dateFrom = null,
        ?int $dateTo = null
    ): array {
        $query = [
            'limit' => $limit,
            'next' => $next,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ];

        return $this->apiClient->get(self::ORDERS_INFO_URL, $query);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/orders/new
     *
     * Получить список новых сборочных заданий
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getNewOrdersInfo(): array
    {
        return $this->apiClient->get(self::NEW_ORDERS_INFO_URL);
    }

    /**
     * GET https://suppliers-api.wildberries.ru/api/v3/warehouses
     *
     * Получить список складов продавца
     *
     * Возвращает список всех складов продавца.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getWarehouses(): array
    {
        return $this->apiClient->get(self::WAREHOUSES_LIST_URL);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/warehouses
     *
     * Создать склад продавца
     *
     * Создает склад продавца. Нельзя привязывать склад WB, который уже используется.
     *
     * @param string $name
     * @param int    $officeId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createWarehouse(string $name, int $officeId): array
    {
        $body = [
            'name' => $name,
            'officeId' => $officeId,
        ];

        return $this->apiClient->post(self::CREATE_WAREHOUSE, $body);
    }

    /**
     * PUT https://suppliers-api.wildberries.ru/api/v3/warehouses/{warehouseId}
     *
     * Обновить склад
     *
     * Обновляет склад продавца. Изменение выбранного склада WB допустимо раз в сутки.
     * Нельзя привязывать склад WB, который уже используется.
     *
     * @param string $name
     * @param int    $officeId
     * @param int    $warehouseId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updateWarehouse(int $warehouseId, string $name, int $officeId): array
    {
        $url = str_replace('{warehouseId}', $warehouseId, self::UPDATE_WAREHOUSE);

        $body = [
            'name' => $name,
            'officeId' => $officeId,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/warehouses/{warehouseId}
     *
     * Удалить склад продавца
     *
     * Удаляет склад продавца.
     *
     * @param int $warehouseId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteWarehouse(int $warehouseId): array
    {
        $url = str_replace('{warehouseId}', $warehouseId, self::DELETE_WAREHOUSE);

        return $this->apiClient->delete($url);
    }

    /**
     * PUT https://suppliers-api.wildberries.ru/api/v3/stocks/{warehouseId}
     *
     * Отменить сборочное задание
     *
     * @param int            $warehouseId
     * @param AddStockData[] $stocks
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updateStocks(int $warehouseId, array $stocks): array
    {
        $url = str_replace('{warehouseId}', $warehouseId, self::UPDATE_STOCKS_URL);

        $bodyData = [];

        foreach ($stocks as $stockData) {
            if (!$stockData instanceof AddStockData) {
                throw new BadRequestException(
                    'Для обновления остатков на складе необходимо передавать массив объектов ' . AddStockData::class,
                    400
                );
            }

            $bodyData[] = $stockData->toArray();
        }

        $body = [
            'stocks' => $bodyData,
        ];

        return $this->apiClient->put($url, $body);
    }

    /**
     * DELETE https://suppliers-api.wildberries.ru/api/v3/stocks/{warehouseId}
     *
     * Отменить сборочное задание
     *
     * @param int          $warehouseId
     * @param array | null $skus
     *
     * @return array
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteStocks(int $warehouseId, ?array $skus = []): array
    {
        $url = str_replace('{warehouseId}', $warehouseId, self::DELETE_STOCKS_URL);

        $body = [
            'skus' => $skus,
        ];

        return $this->apiClient->delete($url, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/api/v3/stocks/{warehouseId}
     *
     * Отменить сборочное задание
     *
     * @param int          $warehouseId
     * @param array | null $skus
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function getStocks(int $warehouseId, ?array $skus = []): array
    {
        $url = str_replace('{warehouseId}', $warehouseId, self::GET_STOCKS_URL);

        $body = [
            'skus' => $skus,
        ];

        return $this->apiClient->post($url, $body);
    }
}

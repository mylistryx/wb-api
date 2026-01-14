<?php

namespace mylistryx\WildberriesApi\Category;

use DateTimeImmutable;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\PromotionCategory\ActiveData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\AdListQueryData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\DepositBudgetData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\GetMediaAdvertsData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\IntervalData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\MediaAdvertsData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\SaveAdData;
use mylistryx\WildberriesApi\DTO\PromotionCategory\UpdateAdCpmData;
use mylistryx\WildberriesApi\Enum\AdStatusEnum;
use mylistryx\WildberriesApi\Enum\AdTypeEnum;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class Promotion extends AbstractApiCategory
{
    private const SAVE_AD = '/adv/v1/save-ad';
    private const DELETE_AD = '/adv/v0/delete';
    private const COUNT_AD = '/adv/v0/count';
    private const AD_LIST = '/adv/v0/adverts';
    private const AD_INFO = '/adv/v0/advert';
    private const AD_CPM = '/adv/v0/cpm';
    private const UPDATE_AD_CPM = '/adv/v0/cpm';
    private const ALL_CPM = '/adv/v0/allcpm';
    private const AD_START = '/adv/v0/start';
    private const AD_PAUSE = '/adv/v0/pause';
    private const AD_STOP = '/adv/v0/stop';
    private const AD_BALANCE = '/adv/v1/balance';
    private const AD_BUDGET = '/adv/v1/budget';
    private const AD_BUDGET_DEPOSIT = '/adv/v1/budget/deposit';
    private const AD_UPD_INTERVALS = '/adv/v1/upd/intervals';
    private const AD_UPD = '/adv/v1/upd';
    private const AD_PAYMENTS = '/adv/v1/payments';
    private const AD_RENAME = '/adv/v0/rename';
    private const AD_INTERVALS = '/adv/v0/intervals';
    private const AD_NM_ACTIVE = '/adv/v0/nmactive';
    private const GET_NM_TO_ADD = '/adv/v1/auto/getnmtoadd';
    private const AD_AUTO_UPDATE_NM = '/adv/v1/auto/updatenm';
    private const AD_AUTO_ACTIVE = '/adv/v1/auto/active';
    private const AD_SEARCH_SET_PLUS = '/adv/v1/search/set-plus';
    private const AD_SEARCH_SET_PLUS_SET = '/adv/v1/search/set-plus';
    private const AD_ACTIVE = '/adv/v0/active';
    private const AD_SEARCH_SET_PHRASE = '/adv/v1/search/set-phrase';
    private const AD_SEARCH_SET_STRONG = '/adv/v1/search/set-strong';
    private const AD_SEARCH_SET_EXCLUDED = '/adv/v1/search/set-excluded';
    private const AD_AUTO_SET_EXCLUDED = '/adv/v1/auto/set-excluded';
    private const AD_PARAMS_SUBJECT = '/adv/v0/params/subject';
    private const AD_PARAMS_MENU = '/adv/v0/params/menu';
    private const AD_PARAMS_SET = '/adv/v0/params/set';
    private const AD_SUPPLIER_SUBJECTS = '/adv/v1/supplier/subjects';
    private const AD_SUPPLIER_NMS = '/adv/v1/supplier/nms';
    private const AD_STAT_WORDS = '/adv/v1/stat/words';
    private const AD_AUTO_STAT_WORDS = '/adv/v1/auto/stat-words';
    private const AD_FULL_STAT = '/adv/v1/fullstat';
    private const AD_FULL_STATS = '/adv/v1/fullstats';
    private const AD_AUTO_STAT = '/adv/v1/auto/stat';
    private const AD_SEACAT_STAT = '/adv/v1/seacat/stat';
    private const AD_MEDIA_COUNT = '/adv/v1/count';
    private const AD_MEDIA_ADVERTS = '/adv/v1/adverts';
    private const AD_MEDIA_ADVERT = '/adv/v1/advert';

    /**
     * POST https://advert-api.wb.ru/adv/v1/save-ad
     *
     * Создание кампании
     *
     * Метод позволяет создавать кампании.
     * Важно: На данный момент создавать можно только автоматические кампании.
     * Возможность создания остальных типов кампаний будет реализована позднее.
     *
     * @param SaveAdData $saveAdData
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException
     */
    public function saveAd(SaveAdData $saveAdData): array
    {
        return $this->apiClient->post(self::SAVE_AD, $saveAdData->toArray());
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/delete
     *
     * Удаление кампании
     *
     * Метод позволяет удалять кампании в статусе 4 - готова к запуску.
     * После удаления кампания некоторое время будет находиться в -1 статусе.
     * Полное удаление кампании занимает от 3 до 10 минут.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function deleteAd(int $id): array
    {
        $query = [
            'id' => $id
        ];

        return $this->apiClient->get(self::DELETE_AD, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/count
     *
     * Получение кампаний
     *
     * Получение количества кампаний поставщика.
     * Допускается максимум 300 запросов в минуту.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function countAd(): array
    {
        return $this->apiClient->get(self::COUNT_AD);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/adverts
     *
     * Список кампаний
     *
     * Метод позволяет получить список кампании продавца.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param AdListQueryData $queryData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adList(AdListQueryData $queryData): array
    {
        return $this->apiClient->get(self::AD_LIST, $queryData->toArray());
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/advert
     *
     * Информация о кампании
     *
     * Получение информации об одной кампании.
     * Важно: Чтобы у кампании со статусом 4 отображалась структура params
     * необходимо после создания кампании нажать кнопку "Применить изменения" в кабинете ВБ. Продвижение.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adInfo(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_INFO, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/cpm
     *
     * Список ставок
     *
     * Получение списка ставок для типа размещения.
     * Данные в ответе отсортированы по величине ставки от большей к меньшей.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param AdTypeEnum $type
     * @param int        $param
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adCpm(AdTypeEnum $type, int $param): array
    {
        $query = [
            'type' => $type->value,
            'param' => $param,
        ];

        return $this->apiClient->get(self::AD_CPM, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v0/cpm
     *
     * Изменение ставки у кампании
     *
     * Изменение ставки у кампании.
     * Измененная ставка отобразится в информации о кампании в течение трех минут.
     * Допускается максимум 300 запросов в минуту.
     *
     * Важно! Если устанавливаемая ставка имеет размер меньше допустимого,
     * то в ответ Вы получите статус-код 422 (Размер ставки не изменён).
     * Информация об изменении минимального размера ставки публикуется в разделе Новости, на портале продавцов.
     *
     * Важно! Принцип заполнения параметров type, instrument,
     * param при изменении ставки для кампании с типом 9 (поиск + каталог):
     * Для type указывается значение 9 (всегда).
     * Для instrument указывается значение 4 или 6 в зависимости от того,
     * в каталоге или поиске необходимо изменить ставку.
     * Для param всегда указывается значение поля id из структуры subject ответа метода "Информация о кампании",
     * вне зависимости от того, в каталоге или поиске изменяется ставка.
     *
     * Важно! Если в кампании Поиск + Каталог доступен только Поиск,
     * то установить ставку в Каталог (instrument = 4) не получится. В ответ Вы получите статус-код 422
     *
     * @param UpdateAdCpmData $updateData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updateAdCpm(UpdateAdCpmData $updateData): array
    {
        return $this->apiClient->post(self::UPDATE_AD_CPM, $updateData->toArray());
    }

    /**
     * POST https://advert-api.wb.ru/adv/v0/allcpm
     *
     * Список ставок по типу размещения кампании
     *
     * Метод позволяет получить список ставок по типу размещения кампании.
     * С помощью этого метода изменить ставку невозможно.
     *
     * Допускается максимум 300 запросов в минуту.
     *
     * @param AdTypeEnum   $type
     * @param array | null $param
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adAllCpm(AdTypeEnum $type, ?array $param = null): array
    {
        $url = self::ALL_CPM . "?type={$type->value}";

        $body = is_null($param) ? [] : ['param' => $param];

        return $this->apiClient->post($url, $body);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/start
     *
     * Запуск кампании
     *
     * Метод позволяет запускать кампании находящиеся в статусах 4 - готова к запуску или 11 - кампания на паузе.
     * Для запуска кампании со статусом 11 необходимо наличие у неё пополненного бюджета.
     * Чтобы запустить кампанию со статусом 4 необходимо выполнить два условия (поочередность действий значения не имеет):
     * 1. После создания кампании в кабинете ВБ. Продвижение необходимо нажать кнопку "Применить изменения".
     * 2. Установить бюджет.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adStart(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_START, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/pause
     *
     * Пауза кампании
     *
     * кампании в статусе "9 - идут показы" - можно запаузить, сделав GET на /adv/v0/pause?id=***.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adPause(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_PAUSE, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/stop
     *
     * Завершение кампании
     *
     * Метод позволяет завершить кампанию, находящуюся в статусе 9 или 11 или 4.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adStop(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_STOP, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/balance
     *
     * Баланс
     *
     * Метод позволяет получать информацию о счёте, балансе и бонусах продавца.
     * Допускается максимум 60 запросов в минуту.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adBalance(): array
    {
        return $this->apiClient->get(self::AD_BALANCE);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/budget
     *
     * Бюджет кампании
     *
     * Метод позволяет получать информацию о бюджете кампании.
     * Допускается максимум 240 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adBudget(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_BUDGET, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/budget/deposit
     *
     * Пополнение бюджета кампании
     *
     * Метод позволяет пополнять бюджет кампании.
     * Допускается 1 запрос в секунду.
     *
     * @param int               $id
     * @param DepositBudgetData $depositBudgetData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adDepositBudget(int $id, DepositBudgetData $depositBudgetData): array
    {
        $url = self::AD_BUDGET_DEPOSIT . "?id=$id";

        return $this->apiClient->post($url, $depositBudgetData->toArray());
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/upd/intervals
     *
     * Получение месячных интервалов для истории затрат
     *
     * Метод позволяет получать массив с датами начала месяца, когда у продавца были расходы.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adUpdIntervals(): array
    {
        return $this->apiClient->get(self::AD_UPD_INTERVALS);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/upd
     *
     * Получение истории затрат
     *
     * Метод позволяет получать историю затрат.
     *
     * @param DateTimeImmutable $from
     * @param DateTimeImmutable $to
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adUpd(DateTimeImmutable $from, DateTimeImmutable $to): array
    {
        $query = [
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ];

        return $this->apiClient->get(self::AD_UPD, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/payments
     *
     * Получение истории пополнений счета
     *
     * Метод позволяет получать историю пополнений счёта.
     *
     * @param DateTimeImmutable | null $from
     * @param DateTimeImmutable | null $to
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adPayments(?DateTimeImmutable $from = null, ?DateTimeImmutable $to = null): array
    {

        $query = [];

        if (is_null($from) === false) {
            $query['from'] = $from->format('Y-m-d');
        }

        if (is_null($to) === false) {
            $query['to'] = $to->format('Y-m-d');
        }

        return $this->apiClient->get(self::AD_PAYMENTS, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v0/rename
     *
     * Переименование кампании
     *
     * Метод позволяет переименовать кампанию.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int    $advertId
     * @param string $name
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adRename(int $advertId, string $name): array
    {
        $body = [
            'advertId' => $advertId,
            'name' => $name,
        ];

        return $this->apiClient->post(self::AD_RENAME, $body);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v0/intervals
     *
     * Изменение интервалов показа кампании
     *
     * Метод позволяет изменить временной интервал показа кампании.
     * Изменение интервалов доступно для кампаний с типами:
     * 4 - кампании в каталоге
     * 5 - кампании в карточке товара
     * 6 - кампании в поиске
     * 7 - кампании в рекомендациях
     *
     * @param int            $advertId
     * @param IntervalData[] $intervals
     * @param int            $param
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adIntervals(int $advertId, array $intervals, int $param): array
    {
        $intervalsArray = [];

        foreach ($intervals as $interval) {
            if (($interval instanceof IntervalData) === false) {
                throw new BadRequestException(
                    'Чтобы задать интервалы, необходимо передавать массив ' . IntervalData::class,
                    400
                );
            }

            $intervalsArray[] = $interval->toArray();
        }

        $body = [
            'advertId' => $advertId,
            'intervals' => $intervalsArray,
            'param' => $param,
        ];

        return $this->apiClient->post(self::AD_INTERVALS, $body);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v0/nmactive
     *
     * Изменение активности номенклатур кампании
     *
     * Метод позволяет изменить активность номенклатур только для кампании в поиске и рекомендациях и кампании в карточке товара.
     * В запросе необходимо передавать все номенклатуры кампании с их активностью, даже если изменение планируется только по одной номенклатуре.
     * При наличии в кампании нескольких subjectId номенклатуры по каждому subjectId необходимо передать отдельным запросом. То же касается setId.
     * Изменение активности номенклатур доступно для кампаний с типами 5, 6, 7.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int          $advertId
     * @param ActiveData[] $actives
     * @param int          $param
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adNmActive(int $advertId, array $actives, int $param): array
    {
        $activesArray = [];

        foreach ($actives as $active) {
            if (($active instanceof ActiveData) === false) {
                throw new BadRequestException(
                    'Чтобы задать активность номенклатуры, необходимо передавать массив ' . ActiveData::class,
                    400
                );
            }

            $activesArray[] = $active->toArray();
        }

        $body = [
            'advertId' => $advertId,
            'active' => $activesArray,
            'param' => $param,
        ];

        return $this->apiClient->post(self::AD_NM_ACTIVE, $body);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/auto/getnmtoadd
     *
     * Список номенклатур для автоматической кампании
     *
     * Метод позволяет получать список номенклатур, доступных для добавления в кампанию.
     * Допускается максимум 60 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function getNmToAdd(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::GET_NM_TO_ADD, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/auto/updatenm
     *
     * Изменение списка номенклатур в автоматической кампании
     *
     * Метод позволяет добавлять и удалять номенклатуры.
     * Допускается максимум 60 запросов в минуту.
     * Важно: Добавить можно только те номенклатуры,
     * которые вернутся в ответе метода "Список номенкатур для автоматической кампании".
     * Удалить единственную номенклатуру из кампании нельзя.
     * Проверки по параметру delete не предусмотрено.
     * Если пришел ответ со статус-кодом 200, а изменений не произошло, то проверьте запрос на соответствие документации.
     *
     * @param int   $id
     * @param array $add
     * @param array $delete
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adAutoUpdateNm(int $id, array $add = [], array $delete = []): array
    {
        $url = self::AD_AUTO_UPDATE_NM . "?id=$id";

        $body = [
            'add' => $add,
            'delete' => $delete,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/auto/active
     *
     * Управление зонами показов в автоматической кампании
     *
     * Метод позволяет изменять активность зон показов.
     * Допускается максимум 60 запросов в минуту.
     * Вы можете осуществлять показы товаров во всех зонах либо выборочно.
     *
     * @param int  $id
     * @param bool $recom
     * @param bool $booster
     * @param bool $carousel
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adAutoActive(int $id, bool $recom = true, bool $booster = true, bool $carousel = true): array
    {
        $url = self::AD_AUTO_ACTIVE . "?id=$id";

        $body = [
            'recom' => $recom,
            'booster' => $booster,
            'carousel' => $carousel,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/search/set-plus
     *
     * Управление активностью фиксированных фраз у кампании в поиске
     *
     * Метод позволяет изменять активность фиксированных фраз у кампании в поиске.
     * Допускается 2 запроса в секунду.
     *
     * @param int         $id
     * @param bool | null $fixed
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adSearchSetPlus(int $id, ?bool $fixed = null): array
    {
        $query = [
            'id' => $id,
        ];

        if (is_null($fixed) === false) {
            $query['fixed'] = $fixed;
        }

        return $this->apiClient->get(self::AD_SEARCH_SET_PLUS, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/search/set-plus
     *
     * Установка/удаление фиксированных фраз у кампании в поиске
     *
     * Метод позволяет устанавливать и удалять фиксированные фразы.
     * Отправка пустого массива удаляет все фиксированные фразы и отключает активность фиксированных фраз в кампании.
     * Допускается 2 запроса в секунду.
     *
     * @param int   $id
     * @param array $pluse
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adSearchSetPlusSet(int $id, array $pluse = []): array
    {
        $url = self::AD_SEARCH_SET_PLUS_SET . "?id=$id";

        $body = [
            'pluse' => $pluse,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/active
     *
     * Изменение активности предметной группы для кампании в поиске
     *
     * Метод позволяет изменить активность предметной группы для кампании в поиске.
     * Изменение активности доступно только для кампании в статусе 9 или 11.
     * Допускается максимум 60 запросов в минуту.
     *
     * @param int  $id
     * @param int  $subjectId
     * @param bool $status
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adActive(int $id, int $subjectId, bool $status): array
    {
        $query = [
            'id' => $id,
            'subjectId' => $subjectId,
            'status' => (string)$status,
        ];

        return $this->apiClient->get(self::AD_ACTIVE, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/search/set-phrase
     *
     * Установка/удаление минус-фраз фразового соответствия для кампании в поиске
     *
     * Метод позволяет устанавливать/удалять минус-фразы фразового соответствия.
     * Отправка пустого массива удаляет все минус-фразы фразового соответствия из кампании.
     *
     * @param int   $id
     * @param array $phrase
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adSearchSetPhrase(int $id, array $phrase = []): array
    {
        $url = self::AD_SEARCH_SET_PHRASE . "?id=$id";

        $body = [
            'phrase' => $phrase,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/search/set-strong
     *
     * Установка/удаление минус-фраз точного соответствия для кампании в поиске
     *
     * Метод позволяет устанавливать/удалять минус-фразы точного соответствия.
     * Отправка пустого массива удаляет все минус-фразы точного соответствия из кампании.
     *
     * @param int   $id
     * @param array $strong
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adSearchSetStrong(int $id, array $strong = []): array
    {
        $url = self::AD_SEARCH_SET_STRONG . "?id=$id";

        $body = [
            'strong' => $strong,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/search/set-excluded
     *
     * Установка/удаление минус-фраз из поиска для кампании в поиске
     *
     * Метод позволяет устанавливать/удалять минус-фразы из поиска.
     * Отправка пустого массива удаляет все минус-фразы из поиска из кампании.
     *
     * @param int   $id
     * @param array $excluded
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adSearchSetExcluded(int $id, array $excluded = []): array
    {
        $url = self::AD_SEARCH_SET_EXCLUDED . "?id=$id";

        $body = [
            'excluded' => $excluded,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/auto/set-excluded
     *
     * Установка/удаление минус-фраз для автоматических кампаний
     *
     * Метод позволяет устанавливать или удалять минус фразы.
     * Отправка пустого массива удаляет все минус-фразы из кампании.
     * Допускается не более 10 запросов в минуту.
     *
     * @param int   $id
     * @param array $excluded
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adAutoSetExcluded(int $id, array $excluded = []): array
    {
        $url = self::AD_AUTO_SET_EXCLUDED . "?id=$id";

        $body = [
            'excluded' => $excluded,
        ];

        return $this->apiClient->post($url, $body);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/params/subject
     *
     * Словарь значений параметра subjectId
     *
     * Метод позволяет получить список значений параметра subjectId.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int | null $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adParamsSubject(?int $id = null): array
    {
        $query = is_null($id) ? [] : ['id' => $id];

        return $this->apiClient->get(self::AD_PARAMS_SUBJECT, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/params/menu
     *
     * Словарь значений параметра menuId
     *
     * Метод позволяет получить список значений параметра menuId.
     * Допускается максимум 300 запросов в минуту
     *
     * @param int | null $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adParamsMenu(?int $id = null): array
    {
        $query = is_null($id) ? [] : ['id' => $id];

        return $this->apiClient->get(self::AD_PARAMS_MENU, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v0/params/set
     *
     * Словарь значений параметра setId
     *
     * Метод позволяет получить список значений параметра setId.
     * Допускается максимум 300 запросов в минуту.
     *
     * @param int | null $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adParamsSet(?int $id = null): array
    {
        $query = is_null($id) ? [] : ['id' => $id];

        return $this->apiClient->get(self::AD_PARAMS_SET, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/supplier/subjects
     *
     * Получение списка предметов продавца
     *
     * Метод позволяет получать список предметов продавца.
     * Допускается не более 5 запросов в минуту.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adSupplierSubjects(): array
    {
        return $this->apiClient->get(self::AD_SUPPLIER_SUBJECTS);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/supplier/nms
     *
     * Получение списка номенклатур продавца по предмету
     *
     * Метод позволяет получать список Артикулов WB (nmId) продавца по ID предмета.
     * Допускается не более 60 запросов в минуту.
     *
     * @param int $subject
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adSupplierNms(int $subject): array
    {
        $query = [
            'subject' => $subject,
        ];

        return $this->apiClient->get(self::AD_SUPPLIER_NMS, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/stat/words
     *
     * Статистика поисковой кампании по ключевым фразам
     *
     * Метод позволяет получать статистику поисковой кампании по ключевым фразам.
     * Информация обновляется примерно каждые полчаса.
     * Допускается максимум 240 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adStatWords(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_STAT_WORDS, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/auto/stat-words
     *
     * Статистика автоматической кампании по ключевым фразам
     *
     * Метод позволяет получать статистику автоматической кампании по ключевым фразам.
     * Информация обновляется примерно каждые полчаса.
     * Допускается не более 10 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adAutoStatWords(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_AUTO_STAT_WORDS, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/fullstat
     *
     * Полная статистика кампании
     *
     * Метод позволяет получать расширенную статистку кампании, разделенную по дням,
     * номенклатурам и платформам (сайт, андроид, IOS).
     * Информация обновляется не реже одного раза в два часа.
     * Допускается максимум 3 запроса в минуту. Это значение может отличаться от заявленного в большую сторону.
     *
     * @param int                      $id
     * @param DateTimeImmutable | null $begin
     * @param DateTimeImmutable | null $end
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adFullStat(int $id, ?DateTimeImmutable $begin = null, ?DateTimeImmutable $end = null): array
    {
        $query = [
            'id' => $id,
        ];

        if (is_null($begin) === false) {
            $query['begin'] = $begin->format('Y-m-d');
        }

        if (is_null($end) === false) {
            $query['end'] = $end->format('Y-m-d');
        }

        return $this->apiClient->get(self::AD_FULL_STAT, $query);
    }

    /**
     * POST https://advert-api.wb.ru/adv/v1/fullstats
     *
     * Частичная статистика кампании
     *
     * Метод работает аналогично методу "Полная статистика кампании", но без выдачи полей frq и unique_users в ответе.
     * Важно! В запросе необходимо передавать либо параметр dates либо параметр interval, но не оба.
     * При запросе без параметров dates и interval вернутся данные за всё время показов кампании.
     * Допускается не более 1 запроса в минут.
     *
     * @param int | null $id
     * @param array      $dates
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adFullStats(?int $id = null, array $dates = []): array
    {
        $body = [
            'dates' => $dates,
        ];

        if (is_null($id) === false) {
            $body['id'] = $id;
        }

        return $this->apiClient->post(self::AD_FULL_STATS, $body);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/auto/stat
     *
     * Статистика автоматической кампании
     *
     * Метод позволяет получать краткую статистику по автоматической кампании.
     * Допускается максимум 120 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adAutoStat(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_AUTO_STAT, $query);
    }

    /**
     * GET https://advert-api.wb.ru/adv/v1/seacat/stat
     *
     * Статистика кампаний Поиск + Каталог
     *
     * Метод позволяет получать статистику по кампаниям Поиск + Каталог.
     * Допускается максимум 60 запросов в минуту.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adSeacatStat(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::AD_SEACAT_STAT, $query);
    }

    /**
     * GET https://advert-media-api.wb.ru/adv/v1/count
     *
     * Получение медиакампаний
     *
     * Метод позволяет получить количество медиакампаний продавца
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function adMediaCount(): array
    {
        return $this->apiClient->get(self::AD_MEDIA_COUNT);
    }

    /**
     * GET https://advert-media-api.wb.ru/adv/v1/adverts
     *
     * Список медиакампаний
     *
     * Метод позволяет получить список медиакампаний продавца
     *
     * @param MediaAdvertsData $advertsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adMediaAdverts(MediaAdvertsData $advertsData): array
    {
        return $this->apiClient->post(self::AD_MEDIA_ADVERTS, $advertsData->toArray());
    }

    /**
     * GET https://advert-media-api.wb.ru/adv/v1/advert
     *
     * Информация о медиакампании
     *
     * Метод позволяет получить информацию об одной медиакампании
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function adMediaAdvert(int $id): array
    {
        return $this->apiClient->post(self::AD_MEDIA_ADVERT,['id' => $id]);
    }
}

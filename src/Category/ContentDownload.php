<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\ContentDownloadCategory\CreateCardData;
use mylistryx\WildberriesApi\DTO\ContentDownloadCategory\UpdateCardData;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;

class ContentDownload extends AbstractApiCategory
{
    private const UPDATE_CARDS_URL = '/content/v1/cards/update';
    private const CREATE_CARDS_URL = '/content/v1/cards/upload';
    private const ADD_CARDS_URL = '/content/v1/cards/upload/add';
    private const MOVE_NM = '/content/v1/cards/moveNm';
    private const GENERATE_BARCODES = '/content/v1/barcodes';

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/update
     *
     * Редактирование КТ
     *
     * Баркоды (skus) не подлежат удалению или замене. Попытка заменить существующий баркод приведет к добавлению нового баркода к существующему.
     * Номенклатуры, содержащие ошибки, не обновляются и попадают в раздел "Список несозданных НМ с ошибками" с описанием допущенной ошибки. Для того, чтобы убрать НМ из ошибочных, необходимо повторно сделать запрос с исправленными ошибками.
     *
     * Для успешного обновления карточки рекомендуем Вам придерживаться следующего порядка действий:
     * 1. Сначала существующую карточку необходимо запросить методом cards/filter.
     * 2. Забираем из ответа массив data.
     * 3. В этом массиве вносим необходимые изменения и отправляем его в cards/update
     *
     * @param UpdateCardData[] $cardsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updateCards(array $cardsData): array
    {
        $body = [];

        foreach ($cardsData as $updateCardData) {
            if (!$updateCardData instanceof UpdateCardData) {
                throw new BadRequestException(
                    'Для обновления карточки Wildberries необходимо передавать массив объектов \mylistryx\WildberriesApi\DTO\ContentDownloadCategory\UpdateCardData',
                    400
                );
            }

            $body[] = $updateCardData->toArray();
        }

        return $this->apiClient->post(self::UPDATE_CARDS_URL, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/upload
     *
     * Создание КТ
     *
     * ПРИМЕЧАНИЕ: Карточка товара считается созданной, если успешно создалась хотя бы одна НМ.
     * ВАЖНО: Если во время обработки запроса в очереди выявляются ошибки, то НМ считается ошибочной.
     * Если запрос на создание прошел успешно, а карточка не создалась,
     * то необходимо в первую очередь проверить наличие карточки в методе cards/error/list.
     * Если карточка попала в ответ к этому методу,
     * то необходимо исправить описанные ошибки в запросе на создание карточки и отправить его повторно.
     *
     * @param CreateCardData[] $cardsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createCard(array $cardsData): array
    {
        $bodyData = [];

        foreach ($cardsData as $createCardData) {
            if (!$createCardData instanceof CreateCardData) {
                throw new BadRequestException(
                    'Для создания карточки Wildberries необходимо передавать массив объектов \mylistryx\WildberriesApi\DTO\ContentDownloadCategory\CreateCardData',
                    400
                );
            }

            $bodyData[] = $createCardData->toArray();
        }

        $body = [
            $bodyData
        ];

        return $this->apiClient->post(self::CREATE_CARDS_URL, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/upload/add
     *
     * Добавление НМ к КТ
     *
     * Важно: Если после успешной отправки запроса номенклатура не создалась,
     * то необходимо проверить раздел "Список несозданных НМ с ошибками".
     * Для того чтобы убрать НМ из ошибочных, необходимо повторно сделать запрос с исправленными ошибками.
     *
     * @param string           $vendorCode
     * @param CreateCardData[] $cardsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function addCards(string $vendorCode, array $cardsData): array
    {
        $addCardsData = [];

        foreach ($cardsData as $createCardData) {
            if (!$createCardData instanceof CreateCardData) {
                throw new BadRequestException(
                    'Для создания карточки Wildberries необходимо передавать массив объектов \mylistryx\WildberriesApi\DTO\ContentDownloadCategory\CreateCardData',
                    400
                );
            }

            $addCardsData[] = $createCardData->toArray();
        }

        $body = [
            'vendorCode' => $vendorCode,
            'cards' => $addCardsData,
        ];

        return $this->apiClient->post(self::ADD_CARDS_URL, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/cards/moveNm
     *
     * Объединение / Разъединение НМ
     *
     * Для объединения НМ необходимо отправить запрос со списком НМ с заполненным параметром targetIMT в теле запроса.
     * При этом все НМ объединятся под imtID указанном в targetIMT.
     *
     * Чтобы отсоединить НМ от карточки, необходимо передать эту НМ без параметра targetIMT в теле запроса.
     * При этом для передаваемой НМ создается новый imtID.
     * Если в запросе передается несколько НМ, то все они автоматически объединятся под одним новым imtID.
     * Чтобы присвоить каждой НМ уникальный imtID необходимо передавать по одной НМ за запрос.
     * Для НМ, не участвующих в запросе, никаких изменений не происходит.
     *
     * ВАЖНО: Объединить можно только номенклатуры с одинаковыми предметами.
     * ВАЖНО: В одной КТ (под одним imtID) не может быть больше 30 номенклатур (nmID).
     *
     * @param array      $nmIds
     * @param int | null $targetImt
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function moveNm(array $nmIds, ?int $targetImt = null): array
    {
        $body = [
            'nmIDs' => $nmIds,
        ];

        if (is_null($targetImt) === false) {
            $body['targetIMT'] = $targetImt;
        }

        return $this->apiClient->post(self::MOVE_NM, $body);
    }

    /**
     * POST https://suppliers-api.wildberries.ru/content/v1/barcodes
     *
     * Метод позволяет сгенерировать массив уникальных баркодов для создания размера НМ в КТ.
     *
     * Максимальное доступное количество баркодов для генерации - 5000
     *
     * @param int $count 1 - 5000
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function generateBarcodes(int $count): array
    {
        $body = [
            'count' => $count,
        ];

        return $this->apiClient->post(self::MOVE_NM, $body);
    }
}

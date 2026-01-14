<?php

namespace mylistryx\WildberriesApi\Old;

use DateTimeImmutable;
use DateTimeInterface;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;

class WildberriesApi
{
    const TAKE_LIMIT = 1000;
    private GuzzleClient $client;

    /**
     * @param string $token
     * @param string $host
     */
    public function __construct(private string $host, private string $token) {
        $this->client = new GuzzleClient();
    }

    /**
     * Получить список карточек поставщика с фильтром и сортировкой
     * Позволяет получить массив карточек товаров, удовлетворяющих фильтру и с указанной сортировкой.
     *
     * order - порядок отображения карточек. Может принимать значения asc или desc.
     * sort - какие columns и с какими excludedValues исключить.
     * find - поиск карточке с определённым search(значением) в определённом columns.
     * query позволяет получать не все карточки сразу: limit - сколько карточек максимум вывести, offset - сколько карточек от самой первой пропустить.
     *
     * @param int $limit
     * @param int $offset
     *
     * @return array
     * @throws GuzzleException
     */
    public function getCardList($limit = self::TAKE_LIMIT, $offset = 0)
    {
        $body = ['jsonrpc' => '2.0', 'params' => [
            'query' => [
                'limit' => $limit,
                'offset' => $offset,
            ],
            'withError' => false,
            'isArchive' => false
        ]];

        return $this->getData($this->host . '/card/list', 'POST', [], $body);
    }

    /**
     * @param string $method
     * @param        $url
     * @param array  $query
     * @param array  $body
     *
     * @return mixed
     * @throws GuzzleException
     */
    private function getData($url, string $method = 'GET', array $query = [], array $body = []): mixed
    {
        try {
            switch ($method) {
                case 'GET':
                    $res = $this->client->get($url, [
                        'headers' => [
                            'Accept' => 'application/json',
                            'ContentDownload-Type' => 'application/json',
                            'Authorization' => $this->token,
                        ],
                        'query' => $query
                    ]);
                    break;
                case 'POST':
                    $res = $this->client->post($url, [
                        'headers' => [
                            'Accept' => 'application/json',
                            'ContentDownload-Type' => 'application/json',
                            'Authorization' => $this->token,
                        ],
                        'json' => $body
                    ]);
                    break;
                default: return false;
            }

            return json_decode((string)$res->getBody()?->getContents(), true);
        } catch (ClientException $e) {
            $content = $e->getResponse()->getBody()?->getContents();
            if ($this->isJson($content)) {
                return json_decode((string)$content, true);
            }
            return ['error' => true, 'errorText' => $content];
        }
    }

    /**
     * @param $string
     * @return bool
     */
    private function isJson($string): bool
    {
        json_decode((string)$string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * GET /api/v2/stocks
     * Возвращает список товаров поставщика с их остатками
     *
     * @param int $limit - Задает сколько записей выдать (для пагинации)
     * @param int $offset - Задает сколько записей пропустить (для пагинации)
     *
     * @return mixed
     * @throws GuzzleException
     */
    public function getStockList(int $limit = self::TAKE_LIMIT, int $offset = 0)
    {
        return $this->getData($this->host . '/api/v2/stocks', 'GET', ['skip' => $offset, 'take' => $limit]);
    }

    /**
     * GET /api/v2/orders
     * Возвращает список сборочных заданий поставщика
     * Метод возвращает список сборочных заданий поставщика
     * При выборе промежутка времени заказы следует забирать с помощью параметров skip и take, не более чем 1000 за один запрос. Параметр total подсказывает, сколько всего заказов было сделано за текущий промежуток времени.
     * При отправке параметров date_start и date_end обратите внимание, что часовой пояс в формате RFC3339 передается как 2021-09-30T17:14:52+03:00, а время в UTC как 2021-09-30T17:14:52Z. В то же время, знак + является зарезервированным в стандарте RFC3986. Поэтому чтобы корректно передать часовой пояс, необходимо передавать дату после обработки методом urlencode (или его аналогом).
     * Ответ содержит два разных поля о статусе заказа (см. описание в схеме ответа):
     *   - status - это то что меняет поставщик (метод PUT /api/v2/orders). Он учитывается для расчета опозданий и используется для отображения движения заказа.
     *   - userStatus используется только для чтения, менять его нельзя. Это статус со стороны клиента. По нему можно понять, делал ли клиент отмену или возврат по причине брака.
     *
     * @param int      $limit - Задает сколько записей выдать (для пагинации)
     * @param int      $offset - Задает сколько записей пропустить (для пагинации)
     * @param string   $date_start - С какой даты вернуть сборочные задания (заказы) (в формате RFC3339)
     * @param int|null $status - Заказы какого статуса нужны
     *
     * @return mixed
     * @throws GuzzleException
     */
    public function getOrders(int $limit = self::TAKE_LIMIT, int $offset = 0, string $date_start = '-1 day', int $status = null)
    {
        $date_start = new DateTimeImmutable($date_start);
        $param = ['skip' => $offset, 'take' => $limit, 'date_start' => $date_start->format(DateTimeInterface::RFC3339)];
        if (isset($status)) {
            $param['status'] = $status;
        }

        return $this->getData($this->host . '/api/v2/orders', 'GET', $param);
    }
}
<?php

namespace mylistryx\WildberriesApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

abstract class AbstractClient implements ApiClientInterface
{
    /**
     * Неверный параметр
     */
    protected const BAD_REQUEST = 400;

    /**
     * Пользователь не авторизован
     */
    protected const NOT_AUTHORIZED = 401;

    /**
     * Доступ запрещен
     */
    protected const FORBIDDEN = 403;

    /**
     * Запрашиваемый ресурс не найден
     */
    protected const NOT_FOUND = 404;

    /**
     * Превышен лимит по запросам
     */
    protected const TO_MANY_REQUESTS = 429;

    /**
     * Внутренняя ошибка сервиса
     */
    protected const INTERNAL_SERVER_ERROR = 500;

    public function __construct(protected string $host, protected string $token)
    {
    }

    /**
     * @param string $url
     * @param array | null $body
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function post(string $url, ?array $body = null): array
    {
        $response = $this->getClient()->post($url, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $url
     * @param array | null $body
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function delete(string $url, ?array $body = null): array
    {
        $response = $this->getClient()->delete($url, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $url
     * @param array | null $body
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function put(string $url, ?array $body = null): array
    {
        $response = $this->getClient()->put($url, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $url
     * @param array | null $body
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function patch(string $url, ?array $body = null): array
    {
        $response = $this->getClient()->patch($url, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $url
     * @param array | null $query
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws ManyRequestException
     */
    public function get(string $url, ?array $query = null): array
    {
        $response = $this->getClient()->get($url, ['query' => $query]);

        return $this->getResponse($response);
    }

    /**
     * @return Client
     */
    public function getClient(): Client
    {
        $headers = [
            'Accept' => 'application/json',
            'ContentDownload-Type' => 'application/json',
            'Authorization' => $this->token,
        ];

        return new Client([
            'base_uri' => $this->host,
            'http_errors' => false,
            'headers' => $headers,
        ]);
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
    public function getResponse(ResponseInterface $response): array
    {
        $content = json_decode((string)$response->getBody()?->getContents(), true);

        $responseCode = $response->getStatusCode();

        switch ($responseCode) {
            case self::BAD_REQUEST:
                throw new BadRequestException($content['errorText'] ?? 'Bad request', $responseCode);
            case self::FORBIDDEN:
                throw new ForbiddenException($content['errorText'] ?? 'Forbidden', $responseCode);
            case self::NOT_AUTHORIZED:
                throw new ForbiddenException($content['errorText'] ?? 'NOT AUTHORIZED', $responseCode);
            case self::TO_MANY_REQUESTS:
                throw new ManyRequestException($content['errorText'] ?? 'TO MANY REQUESTS', $responseCode);
            case self::INTERNAL_SERVER_ERROR:
                throw new ForbiddenException($content['errorText'] ?? 'INTERNAL SERVER ERROR', $responseCode);
            case self::NOT_FOUND:
                throw new ForbiddenException($content['errorText'] ?? 'NOT FOUND', $responseCode);
        }

        return $content ?? [];
    }
}

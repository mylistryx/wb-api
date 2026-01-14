<?php

namespace mylistryx\WildberriesApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;

class WildberriesStatsApiClient extends AbstractClient
{
    const CONNECTION_TIMEOUT = 3;
    const REQUEST_TIMEOUT_SEC = 60;
    const REQUEST_RETRY_COUNT = 20;


    const HTTP_OK = 200;
    const HTTP_CREATED = 201;
    const HTTP_BAD_REQUEST = 400;
    const HTTP_UNAUTHORIZED = 401;
    const HTTP_FORBIDDEN = 403;
    const HTTP_NOT_FOUND = 404;
    const HTTP_TO_MANY_REQUEST = 429;


    public function getClient(): Client
    {
        $headers = [
            'Accept' => 'application/json',
            'ContentDownload-Type' => 'application/json',
            'Authorization' => $this->token
        ];

        return new Client([
            'base_uri' => $this->host,
            'http_errors' => false,
            'headers' => $headers,
            'connect_timeout' => self::CONNECTION_TIMEOUT
        ]);
    }

    /**
     * @param string     $url
     * @param array|null $query
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     */
    public function get(string $url, ?array $query = null): array
    {
        $sleepCount = 1;
        do {
            $response = $this->getClient()->get($url, ['query' => $query]);

            if ($oneMoreTry = ($response->getStatusCode() == self::HTTP_TO_MANY_REQUEST)) {
                if ($sleepCount++ > self::REQUEST_RETRY_COUNT) {
                    return throw new BadRequestException('API stats: timeout ' . self::REQUEST_RETRY_COUNT . ' times');
                }
                sleep(self::REQUEST_TIMEOUT_SEC);

                continue;
            }

            switch ($response->getStatusCode()) {
                case self::HTTP_UNAUTHORIZED:
                    return throw new BadRequestException('API stats: Unauthorized');
                case self::HTTP_BAD_REQUEST:
                    return throw new BadRequestException('API stats: Bad request');
                case self::HTTP_FORBIDDEN:
                    return throw new BadRequestException('API stats: Forbidden');
                case self::HTTP_NOT_FOUND:
                    return throw new BadRequestException('API stats: Not found');
            }

        } while ( $oneMoreTry );

        if (!isset($response)) {
            return throw new BadRequestException('API stats: Any error');
        }

        return $this->getResponse($response);
    }

    /**
     * @param ResponseInterface $response
     *
     * @return array
     *
     * @throws BadRequestException
     */
    public function getResponse(ResponseInterface $response): array
    {
        $content = json_decode((string)$response->getBody()?->getContents(), true);

        $responseCode = $response->getStatusCode();

        if ($responseCode == self::BAD_REQUEST) {
            throw new BadRequestException(implode(', ', $content['errors']), $responseCode);
        }

        return $content ?? [];
    }
}

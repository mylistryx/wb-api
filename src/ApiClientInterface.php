<?php

namespace mylistryx\WildberriesApi;

use GuzzleHttp\Client;
use Psr\Http\Message\ResponseInterface;

interface ApiClientInterface
{
    /**
     * @param string $host
     * @param string $token
     */
    public function __construct(string $host, string $token);

    /**
     * @param string       $url
     * @param array | null $body
     *
     * @return array
     */
    public function post(string $url, ?array $body = null): array;

    /**
     * @param string       $url
     * @param array | null $body
     *
     * @return array
     */
    public function delete(string $url, ?array $body = null): array;

    /**
     * @param string       $url
     * @param array | null $body
     *
     * @return array
     */
    public function put(string $url, ?array $body = null): array;

    /**
     * @param string       $url
     * @param array | null $query
     *
     * @return array
     */
    public function get(string $url, ?array $query = null): array;

    /**
     * @return Client
     */
    public function getClient(): Client;

    /**
     * @param ResponseInterface $response
     *
     * @return array
     */
    public function getResponse(ResponseInterface $response): array;
}

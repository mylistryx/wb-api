<?php

namespace mylistryx\WildberriesApi\Category;

use mylistryx\WildberriesApi\WildberriesStatsApiClient;

abstract class AbstractStatsApiCategory
{
    /**
     * @param WildberriesStatsApiClient $apiClient
     */
    public function __construct(protected WildberriesStatsApiClient $apiClient) {

    }
}
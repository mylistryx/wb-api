<?php

namespace mylistryx\WildberriesApi\Category;

use mylistryx\WildberriesApi\WildberriesApiClient;

abstract class AbstractApiCategory
{

    public function __construct(protected WildberriesApiClient $apiClient)
    {
    }
}
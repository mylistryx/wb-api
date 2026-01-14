<?php

namespace mylistryx\WildberriesApi\Enum;

enum AdTypeEnum: int
{
    case CATALOG_CAMPAIGN = 4;
    case CAMPAIGN_IN_THE_PRODUCT_CARD = 5;
    case SEARCH_CAMPAIGN = 6;
    case CAMPAIGN_IN_RECOMMENDATIONS_ON_THE_MAIN_PAGE = 7;
    case AUTOMATIC_CAMPAIGN = 8;
    case SEARCH_AND_DIRECTORY = 9;
}

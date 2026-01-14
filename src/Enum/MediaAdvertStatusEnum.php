<?php

namespace mylistryx\WildberriesApi\Enum;

enum MediaAdvertStatusEnum: int
{
    case DRAFT = 1;
    case MODERATION = 2;
    case REJECTED = 3;
    case APPROVED = 4;
    case PLANNED = 5;
    case AT_SHOWS = 6;
    case COMPLETED = 7;
    case REFUSED = 8;
    case SUSPENDED_BY_THE_SELLER = 9;
    case PAUSE_ACCORDING_TO_DAILY_LIMIT = 10;
    case PAUSE_ON_BUDGET_SPENDING = 11;
}

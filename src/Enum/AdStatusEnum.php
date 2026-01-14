<?php

namespace mylistryx\WildberriesApi\Enum;

enum AdStatusEnum: int
{
    case CAMPAIGN_IN_THE_PROCESS_OF_BEING_DELETED = -1;
    case READY_TO_LAUNCH = 4;
    case CAMPAIGN_COMPLETED = 7;
    case REFUSED = 8;
    case SCREENINGS_ARE_UNDERWAY = 9;
    case CAMPAIGN_ON_PAUSE = 11;
}

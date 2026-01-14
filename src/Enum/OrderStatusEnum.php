<?php

namespace mylistryx\WildberriesApi\Enum;

enum OrderStatusEnum: int
{
    case NEW_ORDER = 0;
    case IN_WORK = 1;
    case ASSEMBLY_ORDER_COMPLETED = 2;
    case ASSEMBLY_ORDER_REJECTED = 3;
    case DELIVERY_BY_COURIER = 5;
    case COURIER_DELIVERED_CLIENT_ACCEPTED = 6;
    case CUSTOMER_NOT_RECEIVE_GOODS = 7;
    case PICKUP_ORDER_IN_WORK = 8;
    case PICKUP_ORDER_COMPLETE = 9;
}

<?php

namespace mylistryx\WildberriesApi\Enum;

enum QuantityEnum: int
{
    /**
     * Товар с нулевым остатком
     */
    case GOODS_WITH_ZERO_BALANCE = 2;

    /**
     * Товар с ненулевым остатком
     */
    case GOODS_WITH_NON_ZERO_BALANCE = 1;

    /**
     * Товар с любым остатком
     */
    case ALL_GOODS = 0;
}

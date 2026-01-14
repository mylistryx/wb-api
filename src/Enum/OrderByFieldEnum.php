<?php

namespace mylistryx\WildberriesApi\Enum;

enum OrderByFieldEnum: string
{
    /**
     * по открытию карточки (переход на страницу товара)
     */
    case OPEN_CARD = 'openCard';

    /**
     * по добавлениям в корзину
     */
    case ADD_TO_CART = 'addToCart';

    /**
     * по кол-ву заказов
     */
    case ORDERS = 'orders';

    /**
     * по средней цене в рублях
     */
    case AVG_RUB_PRICE = 'avgRubPrice';

    /**
     * по сумме заказов в рублях
     */
    case ORDERS_SUM_RUB = 'ordersSumRub';

    /**
     * по кол-ву остатков маркетплейса шт.
     */
    case STOCK_MP_QTY = 'stockMpQty';

    /**
     * по кол-ву остатков на складе шт
     */
    case STOCK_WB_QTY = 'stockWbQty';

    /**
     * сумме возвратов в рублях
     */
    case CANCEL_SUM_RUB = 'cancelSumRub';

    /**
     * по кол-ву возвратов
     */
    case CANCEL_COUNT = 'cancelCount';

    /**
     * по кол-ву выкупов
     */
    case BUYOUT_COUNT = 'buyoutCount';

    /**
     * по сумме выкупов
     */
    case BUYOUT_SUM_RUB = 'buyoutSumRub';
}

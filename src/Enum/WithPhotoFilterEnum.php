<?php

namespace mylistryx\WildberriesApi\Enum;

enum WithPhotoFilterEnum: int
{
    /**
     * Показать все КТ
     */
    case ALL_KT = -1;

    /**
     * Показать только КТ без фото
     */
    case KT_ONLY_WITHOUT_PHOTO = 0;

    /**
     * Показать только КТ с фото
     */
    case KT_ONLY_WITH_PHOTO = 1;
}

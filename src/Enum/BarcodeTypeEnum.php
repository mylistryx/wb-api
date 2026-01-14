<?php

namespace mylistryx\WildberriesApi\Enum;

enum BarcodeTypeEnum: string
{
    case SVG = 'svg';
    case ZPLV = 'zplv';
    case ZPLH = 'zplh';
    case PNG = 'png';
}

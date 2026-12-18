<?php

namespace Bling\Enum;

/**
 * Product condition.
 */
class ProductCondition {
    const NOT_SPECIFIED = 0;
    const NEW = 1;
    const USED = 2;

    public static function description(int $value): string{
        switch ($value) {
            case self::NOT_SPECIFIED:
                return 'Not specified.';

            case self::NEW:
                return 'New.';

            case self::USED:
                return 'Used.';
        }

        return 'Undefined.';
    }
}

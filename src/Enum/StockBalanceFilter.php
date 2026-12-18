<?php

namespace Bling\Enum;

/**
 * Stock balance filter.
 */
class StockBalanceFilter {
    const ZERO = 0;
    const POSITIVE = 1;
    const NEGATIVE = 2;

    public static function description(int $value): string{
        switch ($value) {
            case self::ZERO:
                return 'Zero balance.';

            case self::POSITIVE:
                return 'Positive balance.';

            case self::NEGATIVE:
                return 'Negative balance.';
        }

        return 'Undefined.';
    }
}

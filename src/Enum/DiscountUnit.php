<?php

namespace Bling\Enum;

/**
 * Discount unit.
 */
class DiscountUnit {
    const CURRENCY = 'REAL';
    const PERCENTAGE = 'PERCENTUAL';

    public static function description(string $value): string{
        switch ($value) {
            case self::CURRENCY:
                return 'Fixed amount in currency.';

            case self::PERCENTAGE:
                return 'Percentage.';
        }

        return 'Undefined.';
    }
}

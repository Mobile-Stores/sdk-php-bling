<?php

namespace Bling\Enum;

/**
 * Invoice purpose.
 */
class InvoicePurpose {
    const NORMAL = 1;
    const COMPLEMENTARY = 2;
    const ADJUSTMENT = 3;
    const RETURN = 4;
    const CREDIT = 5;
    const DEBIT = 6;

    public static function description(int $value): string{
        switch ($value) {
            case self::NORMAL:
                return 'Normal.';

            case self::COMPLEMENTARY:
                return 'Complementary.';

            case self::ADJUSTMENT:
                return 'Adjustment.';

            case self::RETURN:
                return 'Return.';

            case self::CREDIT:
                return 'Credit.';

            case self::DEBIT:
                return 'Debit.';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * Recurrence of an account.
 */
class Recurrence {
    const ONE_TIME = 1;
    const INSTALLMENTS = 2;
    const MONTHLY = 3;
    const BIMONTHLY = 4;
    const QUARTERLY = 5;
    const SEMIANNUAL = 6;
    const ANNUAL = 7;
    const BIWEEKLY = 8;
    const WEEKLY = 9;

    public static function description(int $value): string{
        switch ($value) {
            case self::ONE_TIME:
                return 'One time.';

            case self::INSTALLMENTS:
                return 'Installments.';

            case self::MONTHLY:
                return 'Monthly.';

            case self::BIMONTHLY:
                return 'Every two months.';

            case self::QUARTERLY:
                return 'Quarterly.';

            case self::SEMIANNUAL:
                return 'Every six months.';

            case self::ANNUAL:
                return 'Annual.';

            case self::BIWEEKLY:
                return 'Every two weeks.';

            case self::WEEKLY:
                return 'Weekly.';
        }

        return 'Undefined.';
    }
}

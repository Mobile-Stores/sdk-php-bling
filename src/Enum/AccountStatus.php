<?php

namespace Bling\Enum;

/**
 * Accounts receivable/payable status.
 */
class AccountStatus {
    const OPEN = 1;
    const PAID = 2;
    const PARTIAL = 3;
    const RETURNED = 4;
    const CANCELED = 5;
    const PARTIALLY_RETURNED = 6;
    const CONFIRMED = 7;

    public static function description(int $value): string{
        switch ($value) {
            case self::OPEN:
                return 'Open.';

            case self::PAID:
                return 'Paid.';

            case self::PARTIAL:
                return 'Partially paid.';

            case self::RETURNED:
                return 'Returned.';

            case self::CANCELED:
                return 'Canceled.';

            case self::PARTIALLY_RETURNED:
                return 'Partially returned.';

            case self::CONFIRMED:
                return 'Confirmed.';
        }

        return 'Undefined.';
    }
}

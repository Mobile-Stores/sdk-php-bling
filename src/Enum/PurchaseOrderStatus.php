<?php

namespace Bling\Enum;

/**
 * Purchase order status codes.
 */
class PurchaseOrderStatus {
    const OPEN = 0;
    const FULFILLED = 1;
    const CANCELED = 2;
    const IN_PROGRESS = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::OPEN:
                return 'Open.';

            case self::FULFILLED:
                return 'Fulfilled.';

            case self::CANCELED:
                return 'Canceled.';

            case self::IN_PROGRESS:
                return 'In progress.';
        }

        return 'Undefined.';
    }
}

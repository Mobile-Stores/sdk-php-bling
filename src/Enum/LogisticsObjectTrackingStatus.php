<?php

namespace Bling\Enum;

/**
 * Tracking status of a logistics object.
 */
class LogisticsObjectTrackingStatus {
    const POSTED = 0;
    const IN_PROGRESS = 1;
    const NOT_DELIVERED = 2;
    const DELIVERED = 3;
    const AWAITING_PICKUP = 4;
    const LABEL_PURCHASED = 5;
    const LINKED = 6;
    const DELAYED = 7;
    const NOT_POSTED = 8;
    const DELIVERY_SUSPENDED = 9;

    public static function description(int $value): string{
        switch ($value) {
            case self::POSTED:
                return 'Posted.';

            case self::IN_PROGRESS:
                return 'In progress.';

            case self::NOT_DELIVERED:
                return 'Not delivered.';

            case self::DELIVERED:
                return 'Delivered.';

            case self::AWAITING_PICKUP:
                return 'Awaiting pickup.';

            case self::LABEL_PURCHASED:
                return 'Label purchased.';

            case self::LINKED:
                return 'Linked.';

            case self::DELAYED:
                return 'Delayed.';

            case self::NOT_POSTED:
                return 'Not posted.';

            case self::DELIVERY_SUSPENDED:
                return 'Delivery suspended.';
        }

        return 'Undefined.';
    }
}

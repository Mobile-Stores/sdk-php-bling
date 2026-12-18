<?php

namespace Bling\Enum;

/**
 * Service order status codes.
 */
class ServiceOrderStatus {
    const OPEN = 0;
    const QUOTED = 1;
    const SERVICE_COMPLETED = 2;
    const FINISHED = 3;
    const NOT_APPROVED = 4;
    const APPROVED = 5;
    const IN_PROGRESS = 6;

    public static function description(int $value): string{
        switch ($value) {
            case self::OPEN:
                return 'Open.';

            case self::QUOTED:
                return 'Quoted.';

            case self::SERVICE_COMPLETED:
                return 'Service completed.';

            case self::FINISHED:
                return 'Finished.';

            case self::NOT_APPROVED:
                return 'Not approved.';

            case self::APPROVED:
                return 'Approved.';

            case self::IN_PROGRESS:
                return 'In progress.';
        }

        return 'Undefined.';
    }
}

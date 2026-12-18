<?php

namespace Bling\Enum;

/**
 * Cash and bank entry status.
 */
class CashEntryStatus {
    const REGISTERED = 'R';
    const DELETED = 'E';
    const HIDDEN = 'H';
    const NOT_REGISTERED = 'N';
    const PROCESSING = 'P';
    const CANCELED = 'C';

    public static function description(string $value): string{
        switch ($value) {
            case self::REGISTERED:
                return 'Registered.';

            case self::DELETED:
                return 'Deleted.';

            case self::HIDDEN:
                return 'Hidden.';

            case self::NOT_REGISTERED:
                return 'Not registered.';

            case self::PROCESSING:
                return 'Processing (external).';

            case self::CANCELED:
                return 'Canceled (external).';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * Contact status.
 */
class ContactStatus {
    const ACTIVE = 'A';
    const DELETED = 'E';
    const INACTIVE = 'I';
    const NO_ACTIVITY = 'S';

    public static function description(string $value): string{
        switch ($value) {
            case self::ACTIVE:
                return 'Active.';

            case self::DELETED:
                return 'Deleted.';

            case self::INACTIVE:
                return 'Inactive.';

            case self::NO_ACTIVITY:
                return 'No activity.';
        }

        return 'Undefined.';
    }
}

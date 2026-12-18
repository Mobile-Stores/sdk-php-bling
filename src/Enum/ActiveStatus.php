<?php

namespace Bling\Enum;

/**
 * Active/inactive flag used by the `situacao` field of several resources.
 */
class ActiveStatus {
    const INACTIVE = 0;
    const ACTIVE = 1;

    public static function description(int $value): string{
        switch ($value) {
            case self::INACTIVE:
                return 'Inactive.';

            case self::ACTIVE:
                return 'Active.';
        }

        return 'Undefined.';
    }
}

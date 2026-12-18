<?php

namespace Bling\Enum;

/**
 * Batch status.
 */
class BatchStatus {
    const ACTIVE = 1;
    const INACTIVE = 2;

    public static function description(int $value): string{
        switch ($value) {
            case self::ACTIVE:
                return 'Active.';

            case self::INACTIVE:
                return 'Inactive.';
        }

        return 'Undefined.';
    }
}

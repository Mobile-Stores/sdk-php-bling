<?php

namespace Bling\Enum;

/**
 * Logistics status.
 */
class LogisticsStatus {
    const ENABLED = 'H';
    const DISABLED = 'D';

    public static function description(string $value): string{
        switch ($value) {
            case self::ENABLED:
                return 'Enabled.';

            case self::DISABLED:
                return 'Disabled.';
        }

        return 'Undefined.';
    }
}

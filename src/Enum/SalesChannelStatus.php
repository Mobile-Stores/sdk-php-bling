<?php

namespace Bling\Enum;

/**
 * Sales channel status.
 */
class SalesChannelStatus {
    const ENABLED = 1;
    const DISABLED = 2;

    public static function description(int $value): string{
        switch ($value) {
            case self::ENABLED:
                return 'Enabled.';

            case self::DISABLED:
                return 'Disabled.';
        }

        return 'Undefined.';
    }
}

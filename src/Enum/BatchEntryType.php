<?php

namespace Bling\Enum;

/**
 * Batch entry type.
 */
class BatchEntryType {
    const INBOUND = 1;
    const OUTBOUND = 2;
    const BALANCE = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::INBOUND:
                return 'Inbound.';

            case self::OUTBOUND:
                return 'Outbound.';

            case self::BALANCE:
                return 'Balance.';
        }

        return 'Undefined.';
    }
}

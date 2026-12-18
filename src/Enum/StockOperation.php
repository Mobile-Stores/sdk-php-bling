<?php

namespace Bling\Enum;

/**
 * Stock movement operation.
 */
class StockOperation {
    const BALANCE = 'B';
    const INBOUND = 'E';
    const OUTBOUND = 'S';

    public static function description(string $value): string{
        switch ($value) {
            case self::BALANCE:
                return 'Balance (stock count adjustment).';

            case self::INBOUND:
                return 'Inbound.';

            case self::OUTBOUND:
                return 'Outbound.';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * ICMS calculation basis mode.
 */
class IcmsCalculationBasis {
    const ADDED_VALUE_MARGIN = 0;
    const REFERENCE_VALUE = 1;
    const MAX_TABLE_PRICE = 2;
    const OPERATION_VALUE = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::ADDED_VALUE_MARGIN:
                return 'Added value margin (%).';

            case self::REFERENCE_VALUE:
                return 'Reference price (value).';

            case self::MAX_TABLE_PRICE:
                return 'Maximum table price (value).';

            case self::OPERATION_VALUE:
                return 'Operation value.';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * ICMS taxpayer indicator.
 */
class TaxpayerIndicator {
    const ICMS_TAXPAYER = 1;
    const ICMS_EXEMPT = 2;
    const NON_TAXPAYER = 9;

    public static function description(int $value): string{
        switch ($value) {
            case self::ICMS_TAXPAYER:
                return 'ICMS taxpayer.';

            case self::ICMS_EXEMPT:
                return 'Taxpayer exempt from ICMS registration.';

            case self::NON_TAXPAYER:
                return 'Non-taxpayer.';
        }

        return 'Undefined.';
    }
}

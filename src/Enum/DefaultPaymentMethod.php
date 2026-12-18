<?php

namespace Bling\Enum;

/**
 * Default payment method slot.
 */
class DefaultPaymentMethod {
    const PAYMENT = 1;
    const RETURN = 2;
    const CREDIT_SALE = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::PAYMENT:
                return 'Default for payments.';

            case self::RETURN:
                return 'Default for returns.';

            case self::CREDIT_SALE:
                return 'Default for sales on credit.';
        }

        return 'Undefined.';
    }
}

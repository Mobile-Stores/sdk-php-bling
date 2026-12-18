<?php

namespace Bling\Enum;

/**
 * What a payment method is used for.
 */
class PaymentMethodPurpose {
    const PAYMENTS = 1;
    const RECEIPTS = 2;
    const PAYMENTS_AND_RECEIPTS = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::PAYMENTS:
                return 'Payments.';

            case self::RECEIPTS:
                return 'Receipts.';

            case self::PAYMENTS_AND_RECEIPTS:
                return 'Payments and receipts.';
        }

        return 'Undefined.';
    }
}

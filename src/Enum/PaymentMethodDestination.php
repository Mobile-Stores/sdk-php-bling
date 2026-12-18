<?php

namespace Bling\Enum;

/**
 * Where a payment method posts its entries.
 */
class PaymentMethodDestination {
    const PAYABLE_RECEIVABLE = 1;
    const FINANCIAL_RECORD = 2;
    const CASH_AND_BANKS = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::PAYABLE_RECEIVABLE:
                return 'Account payable/receivable.';

            case self::FINANCIAL_RECORD:
                return 'Customer financial record.';

            case self::CASH_AND_BANKS:
                return 'Cash and banks.';
        }

        return 'Undefined.';
    }
}

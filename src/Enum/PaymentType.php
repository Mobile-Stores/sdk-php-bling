<?php

namespace Bling\Enum;

/**
 * Payment method type.
 */
class PaymentType {
    const CASH = 1;
    const CHECK = 2;
    const CREDIT_CARD = 3;
    const DEBIT_CARD = 4;
    const STORE_CARD = 5;
    const FOOD_VOUCHER = 10;
    const MEAL_VOUCHER = 11;
    const GIFT_VOUCHER = 12;
    const FUEL_VOUCHER = 13;
    const MERCANTILE_DUPLICATE = 14;
    const BANK_SLIP = 15;
    const BANK_DEPOSIT = 16;
    const DYNAMIC_PIX = 17;
    const BANK_TRANSFER = 18;
    const LOYALTY_CREDIT = 19;
    const STATIC_PIX = 20;
    const STORE_CREDIT = 21;
    const ELECTRONIC_NOT_INFORMED = 22;
    const NO_PAYMENT = 90;
    const OTHER = 99;

    public static function description(int $value): string{
        switch ($value) {
            case self::CASH:
                return 'Cash.';

            case self::CHECK:
                return 'Check.';

            case self::CREDIT_CARD:
                return 'Credit card.';

            case self::DEBIT_CARD:
                return 'Debit card.';

            case self::STORE_CARD:
                return 'Store card.';

            case self::FOOD_VOUCHER:
                return 'Food voucher.';

            case self::MEAL_VOUCHER:
                return 'Meal voucher.';

            case self::GIFT_VOUCHER:
                return 'Gift voucher.';

            case self::FUEL_VOUCHER:
                return 'Fuel voucher.';

            case self::MERCANTILE_DUPLICATE:
                return 'Mercantile duplicate.';

            case self::BANK_SLIP:
                return 'Bank slip.';

            case self::BANK_DEPOSIT:
                return 'Bank deposit.';

            case self::DYNAMIC_PIX:
                return 'Dynamic PIX.';

            case self::BANK_TRANSFER:
                return 'Bank transfer or digital wallet.';

            case self::LOYALTY_CREDIT:
                return 'Loyalty, cashback or virtual credit.';

            case self::STATIC_PIX:
                return 'Static PIX.';

            case self::STORE_CREDIT:
                return 'Store credit.';

            case self::ELECTRONIC_NOT_INFORMED:
                return 'Electronic payment, not informed.';

            case self::NO_PAYMENT:
                return 'No payment.';

            case self::OTHER:
                return 'Other.';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * Default status codes of a sales order (the `valor` field). The status id used by Orders::updateStatus is per account.
 */
class OrderStatus {
    const OPEN = 0;
    const FULFILLED = 1;
    const CANCELED = 2;
    const IN_PROGRESS = 3;
    const PARTIALLY_INVOICED = 5;
    const PARTIALLY_FULFILLED = 6;
    const AWAITING_PAYMENT = 7;
    const PAYMENT_CONFIRMED = 8;
    const DRAFT = 10;
    const VERIFIED = 11;
    const PARTIAL_CHECKOUT = 12;

    public static function description(int $value): string{
        switch ($value) {
            case self::OPEN:
                return 'Open.';

            case self::FULFILLED:
                return 'Fulfilled.';

            case self::CANCELED:
                return 'Canceled.';

            case self::IN_PROGRESS:
                return 'In progress.';

            case self::PARTIALLY_INVOICED:
                return 'Partially invoiced.';

            case self::PARTIALLY_FULFILLED:
                return 'Partially fulfilled.';

            case self::AWAITING_PAYMENT:
                return 'Awaiting payment.';

            case self::PAYMENT_CONFIRMED:
                return 'Payment confirmed.';

            case self::DRAFT:
                return 'Draft (being typed).';

            case self::VERIFIED:
                return 'Verified.';

            case self::PARTIAL_CHECKOUT:
                return 'Partial checkout.';
        }

        return 'Undefined.';
    }
}

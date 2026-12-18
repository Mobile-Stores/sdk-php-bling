<?php

namespace Bling\Enum;

/**
 * Debit or credit.
 */
class DebitCredit {
    const DEBIT = 'D';
    const CREDIT = 'C';

    public static function description(string $value): string{
        switch ($value) {
            case self::DEBIT:
                return 'Debit.';

            case self::CREDIT:
                return 'Credit.';
        }

        return 'Undefined.';
    }
}

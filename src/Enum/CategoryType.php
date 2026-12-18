<?php

namespace Bling\Enum;

/**
 * Income/expense category type.
 */
class CategoryType {
    const EXPENSE = 1;
    const INCOME = 2;
    const INCOME_AND_EXPENSE = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::EXPENSE:
                return 'Expense.';

            case self::INCOME:
                return 'Income.';

            case self::INCOME_AND_EXPENSE:
                return 'Income and expense.';
        }

        return 'Undefined.';
    }
}

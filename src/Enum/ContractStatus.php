<?php

namespace Bling\Enum;

/**
 * Contract status.
 */
class ContractStatus {
    const INACTIVE = 0;
    const ACTIVE = 1;
    const CLOSED = 2;
    const EXEMPT = 3;
    const UNDER_REVIEW = 4;

    public static function description(int $value): string{
        switch ($value) {
            case self::INACTIVE:
                return 'Inactive.';

            case self::ACTIVE:
                return 'Active.';

            case self::CLOSED:
                return 'Closed.';

            case self::EXEMPT:
                return 'Exempt.';

            case self::UNDER_REVIEW:
                return 'Under review.';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * Product status.
 */
class ProductStatus {
    const ACTIVE = 'A';
    const INACTIVE = 'I';

    public static function description(string $value): string{
        switch ($value) {
            case self::ACTIVE:
                return 'Active.';

            case self::INACTIVE:
                return 'Inactive.';
        }

        return 'Undefined.';
    }
}

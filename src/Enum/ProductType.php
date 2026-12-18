<?php

namespace Bling\Enum;

/**
 * Product type.
 */
class ProductType {
    const SERVICE = 'S';
    const PRODUCT = 'P';
    const SERVICE_CODES_06_21_22 = 'N';

    public static function description(string $value): string{
        switch ($value) {
            case self::SERVICE:
                return 'Service.';

            case self::PRODUCT:
                return 'Product.';

            case self::SERVICE_CODES_06_21_22:
                return 'Service (codes 06, 21 and 22).';
        }

        return 'Undefined.';
    }
}

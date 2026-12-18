<?php

namespace Bling\Enum;

/**
 * Invoice item type.
 */
class InvoiceItemType {
    const PRODUCT = 'P';
    const SERVICE = 'S';

    public static function description(string $value): string{
        switch ($value) {
            case self::PRODUCT:
                return 'Product.';

            case self::SERVICE:
                return 'Service.';
        }

        return 'Undefined.';
    }
}

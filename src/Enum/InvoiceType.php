<?php

namespace Bling\Enum;

/**
 * Invoice direction.
 */
class InvoiceType {
    const INBOUND = 0;
    const OUTBOUND = 1;

    public static function description(int $value): string{
        switch ($value) {
            case self::INBOUND:
                return 'Inbound (entry).';

            case self::OUTBOUND:
                return 'Outbound (exit).';
        }

        return 'Undefined.';
    }
}

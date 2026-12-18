<?php

namespace Bling\Enum;

/**
 * Electronic service invoice status.
 */
class ServiceInvoiceStatus {
    const PENDING = 0;
    const ISSUED = 1;
    const AVAILABLE_FOR_QUERY = 2;
    const CANCELED = 3;

    public static function description(int $value): string{
        switch ($value) {
            case self::PENDING:
                return 'Pending.';

            case self::ISSUED:
                return 'Issued.';

            case self::AVAILABLE_FOR_QUERY:
                return 'Available for query.';

            case self::CANCELED:
                return 'Canceled.';
        }

        return 'Undefined.';
    }
}

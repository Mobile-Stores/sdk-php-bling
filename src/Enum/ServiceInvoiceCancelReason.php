<?php

namespace Bling\Enum;

/**
 * Service invoice cancellation reason.
 */
class ServiceInvoiceCancelReason {
    const ISSUANCE_ERROR = 1;
    const SERVICE_NOT_PROVIDED = 2;
    const OTHER = 9;

    public static function description(int $value): string{
        switch ($value) {
            case self::ISSUANCE_ERROR:
                return 'Error on issuance.';

            case self::SERVICE_NOT_PROVIDED:
                return 'Service not provided.';

            case self::OTHER:
                return 'Other.';
        }

        return 'Undefined.';
    }
}

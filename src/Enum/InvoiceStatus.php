<?php

namespace Bling\Enum;

/**
 * Electronic invoice status.
 */
class InvoiceStatus {
    const PENDING = 1;
    const CANCELED = 2;
    const AWAITING_RECEIPT = 3;
    const REJECTED = 4;
    const AUTHORIZED = 5;
    const DANFE_ISSUED = 6;
    const REGISTERED = 7;
    const AWAITING_PROTOCOL = 8;
    const DENIED = 9;
    const QUERYING_STATUS = 10;
    const BLOCKED = 11;

    public static function description(int $value): string{
        switch ($value) {
            case self::PENDING:
                return 'Pending.';

            case self::CANCELED:
                return 'Canceled.';

            case self::AWAITING_RECEIPT:
                return 'Awaiting receipt.';

            case self::REJECTED:
                return 'Rejected.';

            case self::AUTHORIZED:
                return 'Authorized.';

            case self::DANFE_ISSUED:
                return 'DANFE issued.';

            case self::REGISTERED:
                return 'Registered.';

            case self::AWAITING_PROTOCOL:
                return 'Awaiting protocol.';

            case self::DENIED:
                return 'Denied.';

            case self::QUERYING_STATUS:
                return 'Status query in progress.';

            case self::BLOCKED:
                return 'Blocked.';
        }

        return 'Undefined.';
    }
}

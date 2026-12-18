<?php

namespace Bling\Enum;

/**
 * Who pays for the freight.
 */
class FreightResponsibility {
    const SENDER_CIF = 0;
    const RECIPIENT_FOB = 1;
    const THIRD_PARTY = 2;
    const OWN_TRANSPORT_SENDER = 3;
    const OWN_TRANSPORT_RECIPIENT = 4;
    const NO_TRANSPORT = 9;

    public static function description(int $value): string{
        switch ($value) {
            case self::SENDER_CIF:
                return 'Freight paid by the sender (CIF).';

            case self::RECIPIENT_FOB:
                return 'Freight paid by the recipient (FOB).';

            case self::THIRD_PARTY:
                return 'Freight paid by a third party.';

            case self::OWN_TRANSPORT_SENDER:
                return 'Own transport by the sender.';

            case self::OWN_TRANSPORT_RECIPIENT:
                return 'Own transport by the recipient.';

            case self::NO_TRANSPORT:
                return 'No transport.';
        }

        return 'Undefined.';
    }
}

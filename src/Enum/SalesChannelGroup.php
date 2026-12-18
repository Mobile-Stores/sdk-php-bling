<?php

namespace Bling\Enum;

/**
 * Sales channel group.
 */
class SalesChannelGroup {
    const ONLINE_STORE = 1;
    const HUB = 2;
    const MARKETPLACE = 3;
    const API = 4;

    public static function description(int $value): string{
        switch ($value) {
            case self::ONLINE_STORE:
                return 'Online store.';

            case self::HUB:
                return 'Hub.';

            case self::MARKETPLACE:
                return 'Marketplace.';

            case self::API:
                return 'API.';
        }

        return 'Undefined.';
    }
}

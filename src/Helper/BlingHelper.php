<?php

namespace Bling\Helper;

class BlingHelper {

    public static function dump($data){
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }

    /**
     * Value of the Authorization header (Basic scheme) used on the token endpoints.
     */
    public static function basicAuth(string $clientId, string $clientSecret): string {
        return 'Basic ' . base64_encode($clientId . ':' . $clientSecret);
    }

}

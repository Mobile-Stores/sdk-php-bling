<?php

namespace Bling\Core;

use GuzzleHttp\Client;

class BlingHttp {
    protected Client $http;
    protected $config;

    const BASE_URL = 'https://api.bling.com.br/Api/v3/';
    const AUTH_URL = 'https://www.bling.com.br/Api/v3/oauth/authorize';
    const TOKEN_URL = 'https://www.bling.com.br/Api/v3/oauth/token';
    const TOKEN_URL_DEVELOPMENT = 'https://developer.bling.com.br/api/bling/oauth/token';

    public function __construct(array $config = []) {

        $defaultConfig = array(
            'base_uri' => self::BASE_URL,
            'timeout' => 30,
            'headers' => array(
                'content-type' => 'application/json',
                'user-agent' => 'SDK PHP Webflix'
            )
        );

        $this->config = array_merge($defaultConfig, $config);

        $this->http = new Client($this->config);
    }
}

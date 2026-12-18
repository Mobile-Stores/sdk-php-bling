<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

session_start();

$oauth = new \Bling\OAuth([
    'base_uri' => Bling\Core\BlingHttp::TOKEN_URL_DEVELOPMENT
]);

$oauth->setClientId('CLIENT_ID');

$state = $oauth->generateState();

// store it to validate on the callback
$_SESSION['bling_state'] = $state;

header('Location: ' . $oauth->authorizationUrl($state));
exit;

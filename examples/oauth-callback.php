<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

session_start();

$oauth = new \Bling\OAuth();

$oauth->setClientId('CLIENT_ID')
      ->setClientSecret('CLIENT_SECRET');

try{

    if(!isset($_GET['state']) || $_GET['state'] !== ($_SESSION['bling_state'] ?? null)){
        http_response_code(403);
        exit('Invalid state.');
    }

    if(!isset($_GET['code'])){
        http_response_code(400);
        exit('Missing code.');
    }

    // the code expires in 30 seconds: exchange it as soon as Bling redirects
    $token = $oauth->exchangeCode($_GET['code']);

    // store (encrypted): access_token, refresh_token, expires_in, scope
    \Bling\Helper\BlingHelper::dump($token);

    // data of the linked company
    $company = new \Bling\Company();
    $company->setToken($token->access_token);
    \Bling\Helper\BlingHelper::dump($company->details());

    // renewal (job/queue before expires_in; store the new refresh_token)
    // $renewed = $oauth->refreshToken($token->refresh_token);

} catch (\Bling\Exceptions\BlingException $ex) {

    \Bling\Helper\BlingHelper::dump($ex);

}

<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

$clientId = '';
$clientSecret = '';

//--

$blingHomologation = new \Bling\Homologation();

$token = '';
$refreshToken = '';
        
$blingHomologation->setToken($token);

\Bling\Core\BlingController::onInvalidToken(function ($exception, $controller) use (&$token, &$refreshToken, $clientId, $clientSecret){

    \Bling\Helper\BlingHelper::dump([
        'status' => 'Gerar novo token',
        '$token' => $token,
        '$refreshToken' => $refreshToken,
    ]);
    
    $oauth = new \Bling\OAuth([
        //'base_uri' => \Bling\Core\BlingHttp::TOKEN_URL_DEVELOPMENT,
    ]);

    $oauth->setClientId($clientId)
          ->setClientSecret($clientSecret);

    $newtoken = $oauth->refreshToken($refreshToken);
    
    \Bling\Helper\BlingHelper::dump([
        'newtoken' => $newtoken,
    ]);
    
    $token = $newtoken->access_token;
    $refreshToken = $newtoken->refresh_token;

    //Repete ultima chamada
    $controller->retry($token);
});

//Lista os produtos
$blingHomologationProdutos = $blingHomologation->search();

$headerHomologToken = $blingHomologationProdutos['headers']['x-bling-homologacao'][0];
$stepOneBody = (array)$blingHomologationProdutos['body']->data;

\Bling\Helper\BlingHelper::dump([
    'homologation' => 'passo 1',
    'x-bling-homologacao' => $headerHomologToken,
]);

$blingHomologationCreate = $blingHomologation->create($stepOneBody, [
    'headers' => [
        'x-bling-homologacao' => $headerHomologToken,
    ],
]);

$headerHomologToken = $blingHomologationCreate['headers']['x-bling-homologacao'][0];

\Bling\Helper\BlingHelper::dump([
    'homologation' => 'passo 2',
    'x-bling-homologacao' => $headerHomologToken,
    'response' => $blingHomologationCreate,
]);

exit;

//--

$blingHomologationUpdate = $blingHomologation->update($stepTwoBody['id'], [
    'descricao' => 'Copo',
], [
    'x-bling-homologacao' => $headerHomologToken,
]);

$headerHomologToken = $blingHomologationUpdate['headers']['x-bling-homologacao'][0];
$stepThreeBody = (array)$blingHomologationUpdate['body']->data;

//--

$blingHomologationUpdateStatus = $blingHomologation->updateStatus($stepTwoBody['id'], [
    'situacao' => "I"
], [
    'x-bling-homologacao' => $headerHomologToken,
]);

$headerHomologToken = $blingHomologationUpdateStatus['headers']['x-bling-homologacao'][0];
$stepFourBody = (array)$blingHomologationUpdateStatus['body']->data;

//--

$blingHomologation->delete($stepTwoBody['id'], [
    'x-bling-homologacao' => $headerHomologToken,
]);

echo 'Homologação finalizada';

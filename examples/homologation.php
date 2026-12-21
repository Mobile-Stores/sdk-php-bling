<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . "/../vendor/autoload.php";

$clientId = '';
$clientSecret = '';

//--

$accessToken = '';
$refreshToken = '';

$handlerLimit = \GuzzleHttp\HandlerStack::create();
$handlerLimit->push(\Spatie\GuzzleRateLimiterMiddleware\RateLimiterMiddleware::perSecond(2));

$blingHomologation = new \Bling\Homologation([
    'handler' => $handlerLimit,
]);

$blingHomologation->setToken($accessToken);

\Bling\Core\BlingController::onInvalidToken(function ($exception, $controller) use (&$accessToken, &$refreshToken, $clientId, $clientSecret){

    Bling\Helper\BlingHelper::dump([
        'step' => 'Atualização do token',
    ]);

    $base_uri = \Bling\Core\BlingHttp::TOKEN_URL;

    if(env('bling.environment') == 'development'){
        $base_uri = \Bling\Core\BlingHttp::TOKEN_URL_DEVELOPMENT;
    }

    $oauth = new \Bling\OAuth([
        'base_uri' => $base_uri,
    ]);

    $oauth->setClientId($clientId)
          ->setClientSecret($clientSecret);

    $newtoken = $oauth->refreshToken($refreshToken);

    $accessToken = $newtoken->access_token;
    $refreshToken = $newtoken->refresh_token;

    //--

    //Repete ultima chamada
    $controller->retry($accessToken);
});

//Lista os produtos
$blingHomologationProdutos = $blingHomologation->search();

$headerHomologToken = $blingHomologationProdutos['headers']['x-bling-homologacao'][0];
$stepOneBody = (array)$blingHomologationProdutos['body']->data;

Bling\Helper\BlingHelper::dump([
    'step' => 'Passo 1',
    'x-bling-homologacao' => $headerHomologToken,
]);

//--

$blingHomologationCreate = $blingHomologation->create($stepOneBody, [
    'headers' => [
        'x-bling-homologacao' => $headerHomologToken,
    ],
]);

$headerHomologToken = $blingHomologationCreate['headers']['x-bling-homologacao'][0];
$stepTwoBody = (array)$blingHomologationCreate['body']->data;

Bling\Helper\BlingHelper::dump([
    'step' => 'Passo 2',
    'x-bling-homologacao' => $headerHomologToken,
    'response' => $stepTwoBody,
]);

//--

$stepThreeRequest = [
    'nome' => 'Copo',
    'preco' => floatval($stepTwoBody['preco']),
    'codigo' => $stepTwoBody['codigo'],
];

$blingHomologationUpdate = $blingHomologation->update($stepTwoBody['id'], $stepThreeRequest, [
    'headers' => [
        'x-bling-homologacao' => $headerHomologToken,
    ],
]);

$headerHomologToken = $blingHomologationUpdate['headers']['x-bling-homologacao'][0];

Bling\Helper\BlingHelper::dump([
    'step' => 'Passo 3',
    'x-bling-homologacao' => $headerHomologToken,
]);

//--

$blingHomologationUpdateStatus = $blingHomologation->updateStatus($stepTwoBody['id'], [
    'situacao' => "I"
], [
    'headers' => [
        'x-bling-homologacao' => $headerHomologToken,
    ],
]);

$headerHomologToken = $blingHomologationUpdateStatus['headers']['x-bling-homologacao'][0];

Bling\Helper\BlingHelper::dump([
    'step' => 'Passo 4',
    'x-bling-homologacao' => $headerHomologToken,
]);

//--

$blingHomologation->delete($stepTwoBody['id'], [
    'headers' => [
        'x-bling-homologacao' => $headerHomologToken,
    ],
]);

Bling\Helper\BlingHelper::dump([
    'step' => 'Passo 5 (Finalizado)',
]);
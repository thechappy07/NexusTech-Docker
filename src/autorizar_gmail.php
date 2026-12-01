<?php

require __DIR__ . '/vendor/autoload.php';

session_start();

$client = new Google\Client();

$client->setAuthConfig(__DIR__ . '/credentials.json');

$client->setRedirectUri(
    'http://localhost/misitio/oauth_callback.php'
);

$client->addScope(
    'https://www.googleapis.com/auth/gmail.send'
);

$client->setAccessType('offline');
$client->setPrompt('consent');
$client->setIncludeGrantedScopes(true);

// Protección del flujo OAuth
$state = bin2hex(random_bytes(16));
$_SESSION['oauth_state'] = $state;
$client->setState($state);

$authUrl = $client->createAuthUrl();

header('Location: ' . $authUrl);
exit;

<?php

require __DIR__ . '/vendor/autoload.php';

session_start();

if (isset($_GET['error'])) {
    die(
        'Google no autorizó el acceso: ' .
        htmlspecialchars($_GET['error'])
    );
}

if (!isset($_GET['code'])) {
    die('No se recibió el código de autorización.');
}

if (
    !isset($_GET['state']) ||
    !isset($_SESSION['oauth_state']) ||
    !hash_equals($_SESSION['oauth_state'], $_GET['state'])
) {
    die('Error de seguridad: el estado OAuth no coincide.');
}

unset($_SESSION['oauth_state']);

$client = new Google\Client();

$client->setAuthConfig(__DIR__ . '/credentials.json');

$client->setRedirectUri(
    'http://localhost/misitio/oauth_callback.php'
);

$client->addScope(
    'https://www.googleapis.com/auth/gmail.send'
);

$client->setAccessType('offline');

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    die(
        'Error obteniendo el token: ' .
        htmlspecialchars($token['error'])
    );
}

$tokenPath = __DIR__ . '/gmail_token.json';

if (file_put_contents(
    $tokenPath,
    json_encode($token, JSON_PRETTY_PRINT)
) === false) {
    die('No se pudo guardar gmail_token.json');
}

chmod($tokenPath, 0600);

echo '<h2>Gmail autorizado correctamente</h2>';
echo '<p>NexusTech ya tiene permiso para enviar correos.</p>';
?>

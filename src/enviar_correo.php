<?php

function enviarCorreoRegistro($destinatario, $nombre, $especialidad)
{
    if (getenv("GMAIL_ENABLED") === "false") {
        return false;
    }

    try {
        require_once __DIR__ . '/vendor/autoload.php';
if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
    return false;
}

        $client = new Google\Client();

        $client->setAuthConfig(getenv('GMAIL_CREDENTIALS_PATH'));
        $client->addScope(
            'https://www.googleapis.com/auth/gmail.send'
        );
        $client->setAccessType('offline');

        $tokenPath = getenv('GMAIL_TOKEN_PATH');

        if (!file_exists($tokenPath)) {
            error_log("No existe gmail_token.json");
            return false;
        }

        $token = json_decode(
            file_get_contents($tokenPath),
            true
        );

        $client->setAccessToken($token);

        // Renovar token si es necesario
        if ($client->isAccessTokenExpired()) {

            $refreshToken = $client->getRefreshToken();

            if (!$refreshToken) {
                error_log("No existe refresh token de Gmail");
                return false;
            }

            $nuevoToken =
                $client->fetchAccessTokenWithRefreshToken(
                    $refreshToken
                );

            if (isset($nuevoToken['error'])) {
                error_log(
                    "Error renovando token Gmail: " .
                    $nuevoToken['error']
                );
                return false;
            }

            $nuevoToken['refresh_token'] = $refreshToken;

            file_put_contents(
                $tokenPath,
                json_encode(
                    $nuevoToken,
                    JSON_PRETTY_PRINT
                )
            );

            $client->setAccessToken($nuevoToken);
        }

        $service = new Google\Service\Gmail($client);

        // Evitar insertar HTML introducido por el usuario
        $nombreSeguro = htmlspecialchars(
            $nombre,
            ENT_QUOTES,
            'UTF-8'
        );

        $especialidadSegura = htmlspecialchars(
            $especialidad,
            ENT_QUOTES,
            'UTF-8'
        );

        $correoSeguro = htmlspecialchars(
            $destinatario,
            ENT_QUOTES,
            'UTF-8'
        );

        $asunto = "Confirmación de registro - NexusTech";

        $mensajeHTML = "
        <html>
        <body style='font-family: Arial, sans-serif;'>

            <h2>¡Bienvenido a NexusTech!</h2>

            <p>
                Hola <strong>{$nombreSeguro}</strong>.
            </p>

            <p>
                Tu registro se realizó correctamente.
            </p>

            <p>
                <strong>Correo:</strong>
                {$correoSeguro}
            </p>

            <p>
                <strong>Especialidad:</strong>
                {$especialidadSegura}
            </p>

            <p>
                Gracias por registrarte en NexusTech.
            </p>

            <hr>

            <small>
                NexusTech - Sistema de Registro
            </small>

        </body>
        </html>
        ";

        $mensaje =
            "To: {$destinatario}\r\n" .
            "Subject: {$asunto}\r\n" .
            "MIME-Version: 1.0\r\n" .
            "Content-Type: text/html; charset=UTF-8\r\n" .
            "\r\n" .
            $mensajeHTML;

        $raw = rtrim(
            strtr(
                base64_encode($mensaje),
                '+/',
                '-_'
            ),
            '='
        );

        $gmailMessage =
            new Google\Service\Gmail\Message();

        $gmailMessage->setRaw($raw);

        $service->users_messages->send(
            'me',
            $gmailMessage
        );

        return true;

    } catch (Throwable $e) {

        // El error se registra en el servidor,
        // pero no mostramos datos internos al usuario.
        error_log(
            "Error enviando correo NexusTech: " .
            $e->getMessage()
        );

        return false;
    }
}

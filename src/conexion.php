
<?php

$servidor = getenv("DB_HOST");
$usuario = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$base_datos = getenv("DB_NAME");
$puerto = (int) (getenv("DB_PORT") ?: 3306);
$ssl = getenv("DB_SSL") === "true";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_init();

    if ($ssl) {
        $conn->ssl_set(
            null,
            null,
		"/etc/apache2/aiven-ca.pem",            
	    null,
            null
        );
        $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    }

    $conn->real_connect(
        $servidor,
        $usuario,
        $password,
        $base_datos,
        $puerto,
        null,
        $ssl ? MYSQLI_CLIENT_SSL : 0
    );

    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die("Error de conexión con la base de datos");
}

?>

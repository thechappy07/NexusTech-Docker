<?php

$servidor = getenv("DB_HOST");
$usuario = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$base_datos = getenv("DB_NAME");
$puerto = (int) (getenv("DB_PORT") ?: 3306);

$conn = new mysqli(
    $servidor,
    $usuario,
    $password,
    $base_datos,
    $puerto
);

if ($conn->connect_error) {
    die("Error de conexión con la base de datos");
}

$conn->set_charset("utf8mb4");

?>

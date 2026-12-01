<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/enviar_correo.php";

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$especialidad = trim($_POST["especialidad"] ?? "");
$notas = trim($_POST["notas"] ?? "");

// Validar campos obligatorios
if (
    $nombre === "" ||
    $correo === "" ||
    $telefono === "" ||
    $especialidad === ""
) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Faltan campos obligatorios"
    ]);
    exit;
}

// Validar correo también en el servidor
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "El correo electrónico no es válido"
    ]);

    exit;
}

$sql = "INSERT INTO registros
        (nombre_completo, correo, telefono, especialidad, notas)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al preparar la consulta"
    ]);

    exit;
}

$stmt->bind_param(
    "sssss",
    $nombre,
    $correo,
    $telefono,
    $especialidad,
    $notas
);

if ($stmt->execute()) {

    // Guardamos el ID antes de cerrar la conexión
    $idRegistro = $conn->insert_id;

    /*
     * El registro YA está guardado en MySQL.
     *
     * Ahora intentamos enviar el correo.
     * Si Gmail falla, NO eliminamos el registro.
     */
    $correoEnviado = enviarCorreoRegistro(
        $correo,
        $nombre,
        $especialidad
    );

    if ($correoEnviado) {

        echo json_encode([
            "ok" => true,
            "mensaje" =>
                "Registro guardado y correo enviado correctamente",
            "id" => $idRegistro,
            "correo_enviado" => true
        ]);

    } else {

        echo json_encode([
            "ok" => true,
            "mensaje" =>
                "Registro guardado, pero no se pudo enviar la notificación",
            "id" => $idRegistro,
            "correo_enviado" => false
        ]);
    }

} else {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al guardar: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();

?>

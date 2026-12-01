<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/conexion.php";

$id = intval($_POST["id"] ?? 0);
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$especialidad = trim($_POST["especialidad"] ?? "");
$notas = trim($_POST["notas"] ?? "");

if (
    $id <= 0 ||
    $nombre === "" ||
    $correo === "" ||
    $telefono === "" ||
    $especialidad === ""
) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Datos incompletos"
    ]);
    exit;
}

$sql = "UPDATE registros
        SET nombre_completo = ?,
            correo = ?,
            telefono = ?,
            especialidad = ?,
            notas = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al preparar la consulta"
    ]);
    exit;
}

$stmt->bind_param(
    "sssssi",
    $nombre,
    $correo,
    $telefono,
    $especialidad,
    $notas,
    $id
);

if ($stmt->execute()) {

    echo json_encode([
        "ok" => true,
        "mensaje" => "Registro actualizado correctamente"
    ]);

} else {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al actualizar: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();

?>

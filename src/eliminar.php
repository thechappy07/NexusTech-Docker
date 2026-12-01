<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/conexion.php";

$id = intval($_POST["id"] ?? 0);

if ($id <= 0) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "ID no válido"
    ]);

    exit;
}

$sql = "DELETE FROM registros WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al preparar la consulta"
    ]);

    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        "ok" => true,
        "mensaje" => "Registro eliminado correctamente"
    ]);

} else {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error al eliminar: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();

?>

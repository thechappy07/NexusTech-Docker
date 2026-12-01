<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/conexion.php";

$sql = "SELECT
            id,
            nombre_completo,
            correo,
            telefono,
            especialidad,
            notas,
            fecha_registro
        FROM registros
        ORDER BY id DESC";

$resultado = $conn->query($sql);

$registros = [];

if ($resultado) {

    while ($fila = $resultado->fetch_assoc()) {

        $registros[] = [
            "id" => $fila["id"],
            "fullName" => $fila["nombre_completo"],
            "email" => $fila["correo"],
            "phone" => $fila["telefono"],
            "role" => $fila["especialidad"],
            "notes" => $fila["notas"],
            "createdAt" => $fila["fecha_registro"]
        ];
    }
}

echo json_encode([
    "ok" => true,
    "registros" => $registros
]);

$conn->close();

?>

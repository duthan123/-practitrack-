<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

requiere_rol(["Administrador"]);

$id = intval($_GET["id"] ?? 0);

if ($id > 0) {
    $stmt = $conexion->prepare("DELETE FROM evaluaciones WHERE id_evaluacion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: listar.php?eliminado=1");
exit();

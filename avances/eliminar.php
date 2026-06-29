<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

requiere_rol(["Administrador"]);

$id = intval($_GET["id"] ?? 0);

if ($id > 0) {
    $stmt = $conexion->prepare("SELECT id_practica, horas FROM avances WHERE id_avance = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $avance = $stmt->get_result()->fetch_assoc();

    if ($avance) {
        $stmt_del = $conexion->prepare("DELETE FROM avances WHERE id_avance = ?");
        $stmt_del->bind_param("i", $id);
        $stmt_del->execute();

        $stmt_upd = $conexion->prepare("UPDATE practicas SET horas_completadas = GREATEST(horas_completadas - ?, 0) WHERE id_practica = ?");
        $stmt_upd->bind_param("ii", $avance["horas"], $avance["id_practica"]);
        $stmt_upd->execute();
    }
}

header("Location: listar.php?eliminado=1");
exit();

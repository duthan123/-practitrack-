<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id_usuario"])) {
    header("Location: /practitrack/login.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (
    !isset($_SESSION["nombre"]) ||
    !isset($_SESSION["usuario"]) ||
    !isset($_SESSION["rol"])
) {
    session_destroy();
    header("Location: /practitrack/login.php");
    exit();
}

function requiere_rol($roles_permitidos) {
    if (!in_array($_SESSION["rol"], $roles_permitidos)) {
        header("Location: /practitrack/dashboard.php?error=sin_permiso");
        exit();
    }
}

function puede_editar() {
    return in_array($_SESSION["rol"], ["Administrador", "Coordinador"]);
}

function puede_eliminar() {
    return $_SESSION["rol"] === "Administrador";
}

function es_estudiante() {
    return $_SESSION["rol"] === "Estudiante";
}

function es_supervisor() {
    return $_SESSION["rol"] === "Supervisor";
}

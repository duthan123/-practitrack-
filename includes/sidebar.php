<?php
$ruta_actual = $_SERVER["PHP_SELF"];

function activo($modulo, $ruta_actual) {
    return (stripos($ruta_actual, $modulo) !== false) ? "active" : "";
}

$rol = $_SESSION["rol"];
$es_admin = $rol === "Administrador";
$es_coordinador = $rol === "Coordinador";
$es_supervisor = $rol === "Supervisor";
$es_estudiante = $rol === "Estudiante";
$es_gestion = $es_admin || $es_coordinador;
?>
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">PT</div>
        <div>
            <h2>PractiTrack</h2>
            <p>Gestión de prácticas</p>
        </div>
    </div>

    <div class="sidebar-user">
        <strong><?php echo htmlspecialchars($_SESSION["nombre"] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
        <span><?php echo htmlspecialchars($_SESSION["rol"] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <nav class="sidebar-menu">
        <a class="<?php echo activo('dashboard.php', $ruta_actual); ?>" href="/practitrack/dashboard.php">
            Dashboard
        </a>

        <?php if ($es_gestion) { ?>
            <a class="<?php echo activo('/estudiantes/', $ruta_actual); ?>" href="/practitrack/estudiantes/listar.php">
                Estudiantes
            </a>
            <a class="<?php echo activo('/empresas/', $ruta_actual); ?>" href="/practitrack/empresas/listar.php">
                Empresas
            </a>
            <a class="<?php echo activo('/supervisores/', $ruta_actual); ?>" href="/practitrack/supervisores/listar.php">
                Supervisores
            </a>
        <?php } ?>

        <a class="<?php echo activo('/practicas/', $ruta_actual); ?>" href="/practitrack/practicas/listar.php">
            Prácticas
        </a>

        <a class="<?php echo activo('/avances/', $ruta_actual); ?>" href="/practitrack/avances/listar.php">
            Avances
        </a>

        <a class="<?php echo activo('/evaluaciones/', $ruta_actual); ?>" href="/practitrack/evaluaciones/listar.php">
            Evaluaciones
        </a>

        <?php if ($es_gestion) { ?>
            <a class="<?php echo activo('/reportes/', $ruta_actual); ?>" href="/practitrack/reportes/index.php">
                Reportes
            </a>
        <?php } ?>
    </nav>

    <div class="sidebar-footer">
        <a href="/practitrack/logout.php" class="btn-logout">Cerrar sesión</a>
    </div>
</aside>

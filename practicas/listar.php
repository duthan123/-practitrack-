<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

$rol = $_SESSION["rol"];
$where = "";

if ($rol === "Estudiante") {
    $id_est = $conexion->query("SELECT id_estudiante FROM estudiantes WHERE id_usuario = " . intval($_SESSION["id_usuario"]))->fetch_assoc();
    $id_estudiante = $id_est["id_estudiante"] ?? 0;
    $where = "WHERE p.id_estudiante = $id_estudiante";
} elseif ($rol === "Supervisor") {
    $id_sup = $conexion->query("SELECT id_supervisor FROM supervisores WHERE id_usuario = " . intval($_SESSION["id_usuario"]))->fetch_assoc();
    $id_supervisor = $id_sup["id_supervisor"] ?? 0;
    $where = "WHERE p.id_supervisor = $id_supervisor";
}

$practicas = $conexion->query("
    SELECT
        p.*,
        e.codigo AS estudiante_codigo,
        CONCAT(e.nombres, ' ', e.apellidos) AS estudiante_nombre,
        emp.nombre AS empresa_nombre,
        u.nombre AS supervisor_nombre
    FROM practicas p
    INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
    INNER JOIN empresas emp ON p.id_empresa = emp.id_empresa
    LEFT JOIN supervisores s ON p.id_supervisor = s.id_supervisor
    LEFT JOIN usuarios u ON s.id_usuario = u.id_usuario
    $where
    ORDER BY p.id_practica DESC
");

$puede_gestionar = in_array($rol, ["Administrador", "Coordinador"]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prácticas - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Prácticas</h1>
            <p><?php echo $rol === "Estudiante" ? "Mis prácticas" : "Administración de prácticas preprofesionales"; ?></p>
        </div>
        <?php if ($puede_gestionar) { ?>
            <a href="crear.php" class="btn-primary">+ Nueva Práctica</a>
        <?php } ?>
    </div>

    <?php if (isset($_GET["creado"])) { ?>
        <div class="mensaje-exito">Práctica creada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["editado"])) { ?>
        <div class="mensaje-exito">Práctica actualizada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["eliminado"])) { ?>
        <div class="mensaje-exito">Práctica eliminada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["error"]) && $_GET["error"] === "sin_permiso") { ?>
        <div class="mensaje-error">No tiene permisos para realizar esta acción.</div>
    <?php } ?>

    <div class="card">

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>Empresa</th>
                    <th>Área</th>
                    <th>Modalidad</th>
                    <th>Horas</th>
                    <th>Avance</th>
                    <th>Estado</th>
                    <?php if ($puede_gestionar) { ?>
                        <th>Acciones</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($practicas && $practicas->num_rows > 0) { ?>
                <?php while ($p = $practicas->fetch_assoc()) {
                    $porcentaje = 0;
                    if (($p["horas_requeridas"] ?? 0) > 0) {
                        $porcentaje = round(($p["horas_completadas"] / $p["horas_requeridas"]) * 100);
                    }
                ?>
                    <tr>
                        <td><?php echo $p["id_practica"]; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($p["estudiante_nombre"] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                            <br><small><?php echo htmlspecialchars($p["estudiante_codigo"] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($p["empresa_nombre"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($p["area_practica"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($p["modalidad"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo $p["horas_completadas"]; ?> / <?php echo $p["horas_requeridas"]; ?></td>
                        <td>
                            <div class="mini-progress">
                                <div style="width: <?php echo $porcentaje; ?>%;"></div>
                            </div>
                            <small><?php echo $porcentaje; ?>%</small>
                        </td>
                        <td>
                            <span class="badge estado-<?php echo strtolower(str_replace(' ', '-', $p["estado"])); ?>">
                                <?php echo htmlspecialchars($p["estado"], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <?php if ($puede_gestionar) { ?>
                            <td class="actions">
                                <?php if (puede_editar()) { ?>
                                    <a href="editar.php?id=<?php echo $p["id_practica"]; ?>">Editar</a>
                                <?php } ?>
                                <?php if (puede_eliminar()) { ?>
                                    <a href="eliminar.php?id=<?php echo $p["id_practica"]; ?>"
                                       onclick="return confirm('¿Está seguro de eliminar esta práctica?')">Eliminar</a>
                                <?php } ?>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="<?php echo $puede_gestionar ? 9 : 8; ?>">No hay prácticas registradas.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</main>

</div>

</body>
</html>

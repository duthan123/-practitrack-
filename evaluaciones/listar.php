<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

$rol = $_SESSION["rol"];
$puede_gestionar = in_array($rol, ["Administrador", "Coordinador", "Supervisor"]);

$where = "";
if ($rol === "Estudiante") {
    $id_est = $conexion->query("SELECT id_estudiante FROM estudiantes WHERE id_usuario = " . intval($_SESSION["id_usuario"]))->fetch_assoc();
    $id_estudiante = $id_est["id_estudiante"] ?? 0;
    $where = "WHERE p.id_estudiante = $id_estudiante";
} elseif ($rol === "Supervisor") {
    $id_sup = $conexion->query("SELECT id_supervisor FROM supervisores WHERE id_usuario = " . intval($_SESSION["id_usuario"]))->fetch_assoc();
    $id_supervisor = $id_sup["id_supervisor"] ?? 0;
    $where = "WHERE ev.id_supervisor = $id_supervisor";
}

$evaluaciones = $conexion->query("
    SELECT
        ev.*,
        p.titulo_practica,
        CONCAT(e.nombres, ' ', e.apellidos) AS estudiante,
        u.nombre AS supervisor_nombre
    FROM evaluaciones ev
    INNER JOIN practicas p ON ev.id_practica = p.id_practica
    INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
    LEFT JOIN supervisores s ON ev.id_supervisor = s.id_supervisor
    LEFT JOIN usuarios u ON s.id_usuario = u.id_usuario
    $where
    ORDER BY ev.id_evaluacion DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Evaluaciones - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Evaluaciones</h1>
            <p><?php echo $rol === "Estudiante" ? "Mis evaluaciones" : "Evaluaciones de prácticas preprofesionales"; ?></p>
        </div>
        <?php if ($puede_gestionar) { ?>
            <a href="crear.php" class="btn-primary">+ Nueva Evaluación</a>
        <?php } ?>
    </div>

    <?php if (isset($_GET["creado"])) { ?>
        <div class="mensaje-exito">Evaluación creada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["editado"])) { ?>
        <div class="mensaje-exito">Evaluación actualizada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["eliminado"])) { ?>
        <div class="mensaje-exito">Evaluación eliminada correctamente.</div>
    <?php } ?>

    <div class="card">

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Práctica</th>
                    <th>Estudiante</th>
                    <th>Supervisor</th>
                    <th>Criterio</th>
                    <th>Nota</th>
                    <th>Fecha</th>
                    <?php if ($puede_gestionar) { ?>
                        <th>Acciones</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($evaluaciones && $evaluaciones->num_rows > 0) { ?>
                <?php while ($ev = $evaluaciones->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $ev["id_evaluacion"]; ?></td>
                        <td><?php echo htmlspecialchars($ev["titulo_practica"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($ev["estudiante"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($ev["supervisor_nombre"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($ev["criterio"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><strong><?php echo number_format($ev["nota"] ?? 0, 2); ?></strong></td>
                        <td><?php echo htmlspecialchars($ev["fecha_evaluacion"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <?php if ($puede_gestionar) { ?>
                            <td class="actions">
                                <?php if (puede_editar() || $rol === "Supervisor") { ?>
                                    <a href="editar.php?id=<?php echo $ev["id_evaluacion"]; ?>">Editar</a>
                                <?php } ?>
                                <?php if (puede_eliminar()) { ?>
                                    <a href="eliminar.php?id=<?php echo $ev["id_evaluacion"]; ?>"
                                       onclick="return confirm('¿Está seguro de eliminar esta evaluación?')">Eliminar</a>
                                <?php } ?>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="<?php echo $puede_gestionar ? 8 : 7; ?>">No hay evaluaciones registradas.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</main>

</div>

</body>
</html>

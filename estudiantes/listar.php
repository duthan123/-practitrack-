<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

requiere_rol(["Administrador", "Coordinador"]);

$estudiantes = $conexion->query("SELECT * FROM estudiantes ORDER BY id_estudiante DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estudiantes - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<div class="page-header">
    <div>
        <h1>Gestión de Estudiantes</h1>
        <p>Administra los estudiantes del sistema</p>
    </div>
    <a href="crear.php" class="btn-primary">+ Nuevo Estudiante</a>
</div>

<?php if (isset($_GET["creado"])) { ?>
    <div class="mensaje-exito">Estudiante creado correctamente.</div>
<?php } ?>
<?php if (isset($_GET["editado"])) { ?>
    <div class="mensaje-exito">Estudiante actualizado correctamente.</div>
<?php } ?>
<?php if (isset($_GET["eliminado"])) { ?>
    <div class="mensaje-exito">Estudiante eliminado correctamente.</div>
<?php } ?>

<div class="card">

<table class="table">
    <thead>
        <tr>
            <th>Código</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>DNI</th>
            <th>Carrera</th>
            <th>Ciclo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($estudiantes && $estudiantes->num_rows > 0) { ?>
        <?php while ($row = $estudiantes->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['codigo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars(($row['nombres'] ?? '') . ' ' . ($row['apellidos'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['apellidos'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['dni'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['carrera'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['ciclo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
                <span class="badge <?php echo strtolower($row['estado'] ?? 'activo'); ?>">
                    <?php echo htmlspecialchars($row['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8'); ?>
                </span>
            </td>
            <td class="actions">
                <?php if (puede_editar()) { ?>
                    <a href="editar.php?id=<?php echo $row['id_estudiante']; ?>">Editar</a>
                <?php } ?>
                <?php if (puede_eliminar()) { ?>
                    <a href="eliminar.php?id=<?php echo $row['id_estudiante']; ?>" onclick="return confirm('¿Está seguro de eliminar este estudiante?')">Eliminar</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="8">No hay estudiantes registrados.</td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</div>

</div>
</div>

</body>
</html>

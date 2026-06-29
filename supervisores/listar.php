<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

requiere_rol(["Administrador", "Coordinador"]);

$supervisores = $conexion->query("
    SELECT s.*, u.nombre AS usuario_nombre, u.usuario, u.correo, e.nombre AS empresa_nombre
    FROM supervisores s
    LEFT JOIN usuarios u ON s.id_usuario = u.id_usuario
    LEFT JOIN empresas e ON s.id_empresa = e.id_empresa
    ORDER BY s.id_supervisor DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Supervisores - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Gestión de Supervisores</h1>
            <p>Administración de supervisores de prácticas</p>
        </div>
        <a href="crear.php" class="btn-primary">+ Nuevo Supervisor</a>
    </div>

    <?php if (isset($_GET["creado"])) { ?>
        <div class="mensaje-exito">Supervisor creado correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["editado"])) { ?>
        <div class="mensaje-exito">Supervisor actualizado correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["eliminado"])) { ?>
        <div class="mensaje-exito">Supervisor eliminado correctamente.</div>
    <?php } ?>

    <div class="card">

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Empresa</th>
                    <th>Cargo</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($supervisores && $supervisores->num_rows > 0) { ?>
                <?php while ($s = $supervisores->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $s["id_supervisor"]; ?></td>
                        <td><?php echo htmlspecialchars($s["usuario_nombre"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($s["usuario"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($s["correo"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($s["empresa_nombre"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($s["cargo"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($s["telefono"] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="actions">
                            <?php if (puede_editar()) { ?>
                                <a href="editar.php?id=<?php echo $s["id_supervisor"]; ?>">Editar</a>
                            <?php } ?>
                            <?php if (puede_eliminar()) { ?>
                                <a href="eliminar.php?id=<?php echo $s["id_supervisor"]; ?>"
                                   onclick="return confirm('¿Está seguro de eliminar este supervisor?')">Eliminar</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="8">No hay supervisores registrados.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</main>

</div>

</body>
</html>

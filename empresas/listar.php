<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

requiere_rol(["Administrador", "Coordinador"]);

$resultado = $conexion->query("SELECT * FROM empresas ORDER BY id_empresa DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empresas - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Gestión de Empresas</h1>
            <p>Administración de empresas del sistema</p>
        </div>
        <a href="crear.php" class="btn-primary">+ Nueva Empresa</a>
    </div>

    <?php if (isset($_GET["creado"])) { ?>
        <div class="mensaje-exito">Empresa creada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["editado"])) { ?>
        <div class="mensaje-exito">Empresa actualizada correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["eliminado"])) { ?>
        <div class="mensaje-exito">Empresa eliminada correctamente.</div>
    <?php } ?>

    <div class="card">

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>RUC</th>
                    <th>Rubro</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Representante</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($resultado && $resultado->num_rows > 0) { ?>
                <?php while ($e = $resultado->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $e["id_empresa"]; ?></td>
                        <td><?php echo htmlspecialchars($e["nombre"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($e["ruc"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($e["rubro"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($e["telefono"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($e["correo"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($e["representante"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo strtolower($e["estado"] ?? 'activo'); ?>">
                                <?php echo htmlspecialchars($e["estado"] ?? 'Activo', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td class="actions">
                            <?php if (puede_editar()) { ?>
                                <a href="editar.php?id=<?php echo $e["id_empresa"]; ?>">Editar</a>
                            <?php } ?>
                            <?php if (puede_eliminar()) { ?>
                                <a href="eliminar.php?id=<?php echo $e["id_empresa"]; ?>"
                                   onclick="return confirm('¿Está seguro de eliminar esta empresa?')">Eliminar</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="9">No hay empresas registradas.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</main>

</div>

</body>
</html>

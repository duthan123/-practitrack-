<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

$rol = $_SESSION["rol"];
$puede_gestionar = in_array($rol, ["Administrador", "Coordinador", "Supervisor"]);
$puede_crear = in_array($rol, ["Administrador", "Coordinador", "Supervisor"]);

$where_extra = "";
if ($rol === "Estudiante") {
    $id_est = $conexion->query("SELECT id_estudiante FROM estudiantes WHERE id_usuario = " . intval($_SESSION["id_usuario"]))->fetch_assoc();
    $id_estudiante = $id_est["id_estudiante"] ?? 0;
    $where_extra = "AND p.id_estudiante = $id_estudiante";
} elseif ($rol === "Supervisor") {
    $id_sup = $conexion->query("SELECT id_supervisor FROM supervisores WHERE id_usuario = " . intval($_SESSION["id_usuario"]))->fetch_assoc();
    $id_supervisor = $id_sup["id_supervisor"] ?? 0;
    $where_extra = "AND p.id_supervisor = $id_supervisor";
}

$filtro_practica = intval($_GET["id_practica"] ?? 0);
$where_filtro = "";
$params = [];
$types = "";

if ($filtro_practica > 0) {
    $where_filtro = "AND a.id_practica = ?";
    $params[] = $filtro_practica;
    $types = "i";
}

$sql = "
    SELECT a.*, p.titulo_practica, CONCAT(e.nombres, ' ', e.apellidos) AS estudiante
    FROM avances a
    INNER JOIN practicas p ON a.id_practica = p.id_practica
    INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
    WHERE 1=1 $where_extra $where_filtro
    ORDER BY a.id_practica DESC, a.semana DESC
";

$stmt = $conexion->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$avances = $stmt->get_result();

$practicas = $conexion->query("
    SELECT p.id_practica, p.titulo_practica, CONCAT(e.nombres, ' ', e.apellidos) AS estudiante
    FROM practicas p
    INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
    ORDER BY p.id_practica DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Avances - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Avances Semanales</h1>
            <p>Registro de avances por práctica</p>
        </div>
        <?php if ($puede_crear) { ?>
            <a href="crear.php" class="btn-primary">+ Nuevo Avance</a>
        <?php } ?>
    </div>

    <?php if (isset($_GET["creado"])) { ?>
        <div class="mensaje-exito">Avance registrado correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["editado"])) { ?>
        <div class="mensaje-exito">Avance actualizado correctamente.</div>
    <?php } ?>
    <?php if (isset($_GET["eliminado"])) { ?>
        <div class="mensaje-exito">Avance eliminado correctamente.</div>
    <?php } ?>

    <?php if ($puede_gestionar) { ?>
    <div class="card" style="margin-bottom:18px;">
        <form method="GET" class="form-grid" style="grid-template-columns:1fr auto;">
            <div class="form-group">
                <label>Filtrar por práctica</label>
                <select name="id_practica" onchange="this.form.submit()">
                    <option value="">— Todas las prácticas —</option>
                    <?php if ($practicas) { while ($p = $practicas->fetch_assoc()) { ?>
                        <option value="<?php echo $p["id_practica"]; ?>"
                            <?php echo ($p["id_practica"] == $filtro_practica) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p["titulo_practica"] . ' - ' . ($p["estudiante"] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } } ?>
                </select>
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;">
                <?php if ($filtro_practica > 0) { ?>
                    <a href="listar.php" class="btn-secondary">Limpiar filtro</a>
                <?php } ?>
            </div>
        </form>
    </div>
    <?php } ?>

    <div class="card">

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Práctica</th>
                    <th>Estudiante</th>
                    <th>Semana</th>
                    <th>Fecha</th>
                    <th>Horas</th>
                    <th>Descripción</th>
                    <?php if ($puede_gestionar) { ?>
                        <th>Acciones</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($avances && $avances->num_rows > 0) { ?>
                <?php while ($a = $avances->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $a["id_avance"]; ?></td>
                        <td><?php echo htmlspecialchars($a["titulo_practica"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($a["estudiante"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo $a["semana"]; ?></td>
                        <td><?php echo htmlspecialchars($a["fecha"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo $a["horas"]; ?></td>
                        <td><?php echo htmlspecialchars(substr($a["descripcion"] ?? '', 0, 60), ENT_QUOTES, 'UTF-8'); ?><?php echo strlen($a["descripcion"] ?? '') > 60 ? '...' : ''; ?></td>
                        <?php if ($puede_gestionar) { ?>
                            <td class="actions">
                                <?php if (puede_editar() || $rol === "Supervisor") { ?>
                                    <a href="editar.php?id=<?php echo $a["id_avance"]; ?>">Editar</a>
                                <?php } ?>
                                <?php if (puede_eliminar()) { ?>
                                    <a href="eliminar.php?id=<?php echo $a["id_avance"]; ?>"
                                       onclick="return confirm('¿Está seguro de eliminar este avance?')">Eliminar</a>
                                <?php } ?>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="<?php echo $puede_gestionar ? 8 : 7; ?>">No hay avances registrados.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</main>

</div>

</body>
</html>

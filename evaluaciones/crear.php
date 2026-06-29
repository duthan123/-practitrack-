<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";
include "../includes/csrf.php";

requiere_rol(["Administrador", "Coordinador", "Supervisor"]);

$practicas = $conexion->query("
    SELECT p.id_practica, p.titulo_practica, CONCAT(e.nombres, ' ', e.apellidos) AS estudiante
    FROM practicas p
    INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
    ORDER BY p.id_practica DESC
");

$supervisores = $conexion->query("
    SELECT s.id_supervisor, u.nombre
    FROM supervisores s
    INNER JOIN usuarios u ON s.id_usuario = u.id_usuario
    ORDER BY u.nombre
");

if ($_POST) {
    if (!validar_csrf_token($_POST["csrf_token"] ?? "")) {
        die("Error de validación CSRF. Intente nuevamente.");
    }

    $id_practica = intval($_POST["id_practica"] ?? 0);
    $id_supervisor = intval($_POST["id_supervisor"] ?? 0) ?: null;
    $criterio = trim($_POST["criterio"] ?? "");
    $nota = floatval($_POST["nota"] ?? 0);
    $observacion = trim($_POST["observacion"] ?? "");
    $fecha_evaluacion = trim($_POST["fecha_evaluacion"] ?? "");

    if ($id_practica <= 0 || $criterio === "" || $fecha_evaluacion === "") {
        $error = "Complete todos los campos obligatorios.";
    } else {
        $stmt = $conexion->prepare("
            INSERT INTO evaluaciones (id_practica, id_supervisor, criterio, nota, observacion, fecha_evaluacion)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iisdss", $id_practica, $id_supervisor, $criterio, $nota, $observacion, $fecha_evaluacion);
        $stmt->execute();

        header("Location: listar.php?creado=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Evaluación - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Nueva Evaluación</h1>
            <p>Registro de evaluación de práctica</p>
        </div>
    </div>

    <div class="card">

        <?php if (isset($error)) { ?>
            <div class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>

        <form method="POST" class="form-grid">

            <?php echo csrf_input(); ?>

            <div class="form-group full">
                <label>Práctica *</label>
                <select name="id_practica" required>
                    <option value="">— Seleccione una práctica —</option>
                    <?php if ($practicas) { while ($p = $practicas->fetch_assoc()) { ?>
                        <option value="<?php echo $p["id_practica"]; ?>">
                            <?php echo htmlspecialchars($p["titulo_practica"] . ' - ' . ($p["estudiante"] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Supervisor</label>
                <select name="id_supervisor">
                    <option value="">— Ninguno —</option>
                    <?php if ($supervisores) { while ($s = $supervisores->fetch_assoc()) { ?>
                        <option value="<?php echo $s["id_supervisor"]; ?>">
                            <?php echo htmlspecialchars($s["nombre"], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Criterio *</label>
                <input type="text" name="criterio" required>
            </div>

            <div class="form-group">
                <label>Nota</label>
                <input type="number" name="nota" step="0.01" min="0" max="20" value="0">
            </div>

            <div class="form-group">
                <label>Fecha evaluación *</label>
                <input type="date" name="fecha_evaluacion" required>
            </div>

            <div class="form-group full">
                <label>Observación</label>
                <textarea name="observacion" rows="3" style="width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:10px;font-family:inherit;"></textarea>
            </div>

            <div class="form-group full">
                <button type="submit" class="btn-primary">Guardar Evaluación</button>
            </div>

        </form>

    </div>

</main>

</div>

</body>
</html>

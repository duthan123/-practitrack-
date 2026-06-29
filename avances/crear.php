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

if ($_POST) {
    if (!validar_csrf_token($_POST["csrf_token"] ?? "")) {
        die("Error de validación CSRF. Intente nuevamente.");
    }

    $id_practica = intval($_POST["id_practica"] ?? 0);
    $semana = intval($_POST["semana"] ?? 0);
    $fecha = trim($_POST["fecha"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $horas = intval($_POST["horas"] ?? 0);
    $observacion = trim($_POST["observacion"] ?? "");

    if ($id_practica <= 0 || $semana <= 0 || $fecha === "" || $horas <= 0) {
        $error = "Complete todos los campos obligatorios.";
    } else {
        $stmt = $conexion->prepare("
            INSERT INTO avances (id_practica, semana, fecha, descripcion, horas, observacion)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iissis", $id_practica, $semana, $fecha, $descripcion, $horas, $observacion);
        $stmt->execute();

        $stmt_upd = $conexion->prepare("UPDATE practicas SET horas_completadas = horas_completadas + ? WHERE id_practica = ?");
        $stmt_upd->bind_param("ii", $horas, $id_practica);
        $stmt_upd->execute();

        header("Location: listar.php?id_practica=$id_practica&creado=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Avance - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Nuevo Avance Semanal</h1>
            <p>Registro de avance de práctica</p>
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
                        <option value="<?php echo $p["id_practica"]; ?>" <?php echo (intval($_GET["id_practica"] ?? 0) == $p["id_practica"]) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p["titulo_practica"] . ' - ' . ($p["estudiante"] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Semana *</label>
                <input type="number" name="semana" min="1" required>
            </div>

            <div class="form-group">
                <label>Fecha *</label>
                <input type="date" name="fecha" required>
            </div>

            <div class="form-group">
                <label>Horas *</label>
                <input type="number" name="horas" min="1" required>
            </div>

            <div class="form-group full">
                <label>Descripción</label>
                <textarea name="descripcion" rows="4" style="width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:10px;font-family:inherit;"></textarea>
            </div>

            <div class="form-group full">
                <label>Observación</label>
                <textarea name="observacion" rows="3" style="width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:10px;font-family:inherit;"></textarea>
            </div>

            <div class="form-group full">
                <button type="submit" class="btn-primary">Guardar Avance</button>
            </div>

        </form>

    </div>

</main>

</div>

</body>
</html>

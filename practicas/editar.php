<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";
include "../includes/csrf.php";

requiere_rol(["Administrador", "Coordinador"]);

$id = intval($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: listar.php");
    exit();
}

$stmt = $conexion->prepare("SELECT * FROM practicas WHERE id_practica = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$practica = $stmt->get_result()->fetch_assoc();

if (!$practica) {
    header("Location: listar.php");
    exit();
}

$result = $conexion->query("SELECT id_estudiante, codigo, nombres, apellidos FROM estudiantes WHERE estado = 'Activo' ORDER BY apellidos");
$estudiantes = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$result = $conexion->query("SELECT id_empresa, nombre FROM empresas WHERE estado = 'Activo' ORDER BY nombre");
$empresas = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$result = $conexion->query("
    SELECT s.id_supervisor, u.nombre, e.nombre AS empresa
    FROM supervisores s
    INNER JOIN usuarios u ON s.id_usuario = u.id_usuario
    LEFT JOIN empresas e ON s.id_empresa = e.id_empresa
    ORDER BY u.nombre
");
$supervisores = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$result = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'Coordinador' OR rol = 'Administrador' ORDER BY nombre");
$coordinadores = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$estados = ['Pendiente', 'En revisión', 'Aprobada', 'En ejecución', 'Observada', 'Finalizada', 'Rechazada'];

if ($_POST) {
    if (!validar_csrf_token($_POST["csrf_token"] ?? "")) {
        die("Error de validación CSRF. Intente nuevamente.");
    }

    $id_estudiante = intval($_POST["id_estudiante"] ?? 0);
    $id_empresa = intval($_POST["id_empresa"] ?? 0);
    $id_supervisor = intval($_POST["id_supervisor"] ?? 0) ?: null;
    $id_coordinador = intval($_POST["id_coordinador"] ?? 0) ?: null;
    $titulo = trim($_POST["titulo"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $modalidad = trim($_POST["modalidad"] ?? "");
    $fecha_inicio = trim($_POST["fecha_inicio"] ?? "");
    $fecha_fin = trim($_POST["fecha_fin"] ?? "");
    $horas_requeridas = intval($_POST["horas_requeridas"] ?? 0);
    $horas_completadas = intval($_POST["horas_completadas"] ?? 0);
    $estado = trim($_POST["estado"] ?? "Pendiente");
    $descripcion = trim($_POST["descripcion"] ?? "");

    if ($id_estudiante <= 0 || $id_empresa <= 0 || $titulo === "" || $horas_requeridas <= 0) {
        $error = "Complete todos los campos obligatorios.";
    } else {
        $stmt = $conexion->prepare("
            UPDATE practicas SET
                id_estudiante=?, id_empresa=?, id_supervisor=?, id_coordinador=?,
                titulo_practica=?, area_practica=?, modalidad=?,
                fecha_inicio=?, fecha_fin=?,
                horas_requeridas=?, horas_completadas=?, estado=?, descripcion=?
            WHERE id_practica=?
        ");
        $stmt->bind_param("iiiisssssiissi",
            $id_estudiante, $id_empresa, $id_supervisor, $id_coordinador,
            $titulo, $area, $modalidad,
            $fecha_inicio, $fecha_fin,
            $horas_requeridas, $horas_completadas, $estado, $descripcion,
            $id
        );
        $stmt->execute();

        header("Location: listar.php?editado=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Práctica - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Editar Práctica</h1>
            <p>Actualice los datos de la práctica</p>
        </div>
    </div>

    <div class="card">

        <?php if (isset($error)) { ?>
            <div class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>

        <form method="POST" class="form-grid">

            <?php echo csrf_input(); ?>

            <div class="form-group full">
                <label>Estudiante *</label>
                <select name="id_estudiante" required>
                    <option value="">— Seleccione un estudiante —</option>
                    <?php foreach ($estudiantes as $e) { ?>
                        <option value="<?php echo $e["id_estudiante"]; ?>"
                            <?php echo ($e["id_estudiante"] == $practica["id_estudiante"]) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($e["codigo"] . ' - ' . $e["nombres"] . ' ' . $e["apellidos"], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group full">
                <label>Empresa *</label>
                <select name="id_empresa" required>
                    <option value="">— Seleccione una empresa —</option>
                    <?php foreach ($empresas as $e) { ?>
                        <option value="<?php echo $e["id_empresa"]; ?>"
                            <?php echo ($e["id_empresa"] == $practica["id_empresa"]) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($e["nombre"], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group full">
                <label>Título de la práctica *</label>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($practica["titulo_practica"] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label>Área</label>
                <input type="text" name="area" value="<?php echo htmlspecialchars($practica["area_practica"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-group">
                <label>Modalidad</label>
                <select name="modalidad">
                    <option value="">— Seleccione —</option>
                    <?php foreach (['Presencial', 'Remota', 'Híbrida'] as $m) { ?>
                        <option value="<?php echo $m; ?>" <?php echo ($m == ($practica["modalidad"] ?? '')) ? 'selected' : ''; ?>><?php echo $m; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Fecha inicio</label>
                <input type="date" name="fecha_inicio" value="<?php echo htmlspecialchars($practica["fecha_inicio"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-group">
                <label>Fecha fin</label>
                <input type="date" name="fecha_fin" value="<?php echo htmlspecialchars($practica["fecha_fin"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-group">
                <label>Horas requeridas *</label>
                <input type="number" name="horas_requeridas" min="1" value="<?php echo $practica["horas_requeridas"] ?? 0; ?>" required>
            </div>

            <div class="form-group">
                <label>Horas completadas</label>
                <input type="number" name="horas_completadas" min="0" value="<?php echo $practica["horas_completadas"] ?? 0; ?>">
            </div>

            <div class="form-group">
                <label>Supervisor</label>
                <select name="id_supervisor">
                    <option value="">— Ninguno —</option>
                    <?php foreach ($supervisores as $s) { ?>
                        <option value="<?php echo $s["id_supervisor"]; ?>"
                            <?php echo ($s["id_supervisor"] == ($practica["id_supervisor"] ?? 0)) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s["nombre"] . ' (' . ($s["empresa"] ?? 'Sin empresa') . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Coordinador</label>
                <select name="id_coordinador">
                    <option value="">— Ninguno —</option>
                    <?php foreach ($coordinadores as $c) { ?>
                        <option value="<?php echo $c["id_usuario"]; ?>"
                            <?php echo ($c["id_usuario"] == ($practica["id_coordinador"] ?? 0)) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c["nombre"], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select name="estado">
                    <?php foreach ($estados as $est) { ?>
                        <option value="<?php echo $est; ?>" <?php echo ($est == ($practica["estado"] ?? '')) ? 'selected' : ''; ?>>
                            <?php echo $est; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group full">
                <label>Descripción</label>
                <textarea name="descripcion" rows="4" style="width:100%;padding:10px;border:1px solid #e2e8f0;border-radius:10px;font-family:inherit;"><?php echo htmlspecialchars($practica["descripcion"] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="form-group full">
                <button type="submit" class="btn-primary">Actualizar Práctica</button>
                <a href="listar.php" class="btn-secondary">Cancelar</a>
            </div>

        </form>

    </div>

</main>

</div>

</body>
</html>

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

$stmt = $conexion->prepare("SELECT * FROM estudiantes WHERE id_estudiante = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$estudiante = $stmt->get_result()->fetch_assoc();

if (!$estudiante) {
    header("Location: listar.php");
    exit();
}

if ($_POST) {
    if (!validar_csrf_token($_POST["csrf_token"] ?? "")) {
        die("Error de validación CSRF. Intente nuevamente.");
    }

    $codigo = trim($_POST["codigo"] ?? "");
    $nombres = trim($_POST["nombres"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $dni = trim($_POST["dni"] ?? "");
    $carrera = trim($_POST["carrera"] ?? "");
    $ciclo = trim($_POST["ciclo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $estado = trim($_POST["estado"] ?? "Activo");

    if ($codigo === "" || $nombres === "" || $apellidos === "" || $dni === "" || $carrera === "") {
        $error = "Complete todos los campos obligatorios.";
    } else {
        $stmt = $conexion->prepare("
            UPDATE estudiantes SET codigo=?, nombres=?, apellidos=?, dni=?, carrera=?, ciclo=?, telefono=?, correo=?, direccion=?, estado=?
            WHERE id_estudiante=?
        ");
        $stmt->bind_param("ssssssssssi", $codigo, $nombres, $apellidos, $dni, $carrera, $ciclo, $telefono, $correo, $direccion, $estado, $id);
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
    <title>Editar Estudiante - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<div class="page-header">
    <div>
        <h1>Editar Estudiante</h1>
        <p>Actualice los datos del estudiante</p>
    </div>
</div>

<div class="card">

    <?php if (isset($error)) { ?>
        <div class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php } ?>

    <form method="POST" class="form-grid">

        <?php echo csrf_input(); ?>

        <div class="form-group">
            <label>Código *</label>
            <input name="codigo" value="<?php echo htmlspecialchars($estudiante['codigo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>Nombres *</label>
            <input name="nombres" value="<?php echo htmlspecialchars($estudiante['nombres'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>Apellidos *</label>
            <input name="apellidos" value="<?php echo htmlspecialchars($estudiante['apellidos'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>DNI *</label>
            <input name="dni" value="<?php echo htmlspecialchars($estudiante['dni'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required maxlength="8">
        </div>

        <div class="form-group">
            <label>Carrera *</label>
            <input name="carrera" value="<?php echo htmlspecialchars($estudiante['carrera'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label>Ciclo</label>
            <input name="ciclo" value="<?php echo htmlspecialchars($estudiante['ciclo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Teléfono</label>
            <input name="telefono" value="<?php echo htmlspecialchars($estudiante['telefono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Correo</label>
            <input name="correo" type="email" value="<?php echo htmlspecialchars($estudiante['correo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group full">
            <label>Dirección</label>
            <input name="direccion" value="<?php echo htmlspecialchars($estudiante['direccion'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label>Estado</label>
            <select name="estado">
                <option value="Activo" <?php echo ($estudiante['estado'] ?? 'Activo') === 'Activo' ? 'selected' : ''; ?>>Activo</option>
                <option value="Inactivo" <?php echo ($estudiante['estado'] ?? '') === 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
            </select>
        </div>

        <div class="form-group full">
            <button class="btn-primary">Actualizar Estudiante</button>
            <a href="listar.php" class="btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

</div>
</div>

</body>
</html>

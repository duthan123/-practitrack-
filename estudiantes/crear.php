<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";
include "../includes/csrf.php";

requiere_rol(["Administrador", "Coordinador"]);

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

    if ($codigo === "" || $nombres === "" || $apellidos === "" || $dni === "" || $carrera === "") {
        $error = "Complete todos los campos obligatorios.";
    } else {
        $stmt = $conexion->prepare("
            INSERT INTO estudiantes (codigo, nombres, apellidos, dni, carrera, ciclo, telefono, correo, direccion)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssssss", $codigo, $nombres, $apellidos, $dni, $carrera, $ciclo, $telefono, $correo, $direccion);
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
    <title>Nuevo Estudiante - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<div class="page-header">
    <div>
        <h1>Nuevo Estudiante</h1>
        <p>Registro de estudiantes del sistema PractiTrack</p>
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
            <input name="codigo" required>
        </div>

        <div class="form-group">
            <label>Nombres *</label>
            <input name="nombres" required>
        </div>

        <div class="form-group">
            <label>Apellidos *</label>
            <input name="apellidos" required>
        </div>

        <div class="form-group">
            <label>DNI *</label>
            <input name="dni" required maxlength="8">
        </div>

        <div class="form-group">
            <label>Carrera *</label>
            <input name="carrera" required>
        </div>

        <div class="form-group">
            <label>Ciclo</label>
            <input name="ciclo">
        </div>

        <div class="form-group">
            <label>Teléfono</label>
            <input name="telefono">
        </div>

        <div class="form-group">
            <label>Correo</label>
            <input name="correo" type="email">
        </div>

        <div class="form-group full">
            <label>Dirección</label>
            <input name="direccion">
        </div>

        <div class="form-group full">
            <button class="btn-primary">Guardar Estudiante</button>
        </div>

    </form>

</div>

</div>
</div>

</body>
</html>

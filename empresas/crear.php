<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";
include "../includes/csrf.php";

requiere_rol(["Administrador", "Coordinador"]);

if ($_POST) {
    if (!validar_csrf_token($_POST["csrf_token"] ?? "")) {
        die("Error de validación CSRF. Intente nuevamente.");
    }

    $nombre = trim($_POST["nombre"] ?? "");
    $ruc = trim($_POST["ruc"] ?? "");
    $rubro = trim($_POST["rubro"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $representante = trim($_POST["representante"] ?? "");

    if ($nombre === "") {
        $error = "El nombre de la empresa es obligatorio.";
    } else {
        $stmt = $conexion->prepare("
            INSERT INTO empresas (nombre, ruc, rubro, direccion, telefono, correo, representante)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssss", $nombre, $ruc, $rubro, $direccion, $telefono, $correo, $representante);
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
    <title>Nueva Empresa - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <div class="page-header">
            <div>
                <h1>Nueva Empresa</h1>
                <p>Registro de empresas del sistema PractiTrack</p>
            </div>
        </div>

        <div class="card">

            <?php if (isset($error)) { ?>
                <div class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>

            <form method="POST" class="form-grid">

                <?php echo csrf_input(); ?>

                <div class="form-group full">
                    <label>Nombre de la empresa *</label>
                    <input type="text" name="nombre" required>
                </div>

                <div class="form-group">
                    <label>RUC</label>
                    <input type="text" name="ruc" maxlength="11">
                </div>

                <div class="form-group">
                    <label>Rubro</label>
                    <input type="text" name="rubro">
                </div>

                <div class="form-group full">
                    <label>Dirección</label>
                    <input type="text" name="direccion">
                </div>

                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono">
                </div>

                <div class="form-group">
                    <label>Correo</label>
                    <input type="email" name="correo">
                </div>

                <div class="form-group full">
                    <label>Representante</label>
                    <input type="text" name="representante">
                </div>

                <div class="form-group full">
                    <button type="submit" class="btn-primary">Guardar Empresa</button>
                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>

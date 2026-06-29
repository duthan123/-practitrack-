<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";
include "../includes/csrf.php";

requiere_rol(["Administrador", "Coordinador"]);

$stmt = $conexion->query("SELECT id_usuario, nombre, usuario FROM usuarios WHERE rol = 'Supervisor' OR rol = 'Administrador' ORDER BY nombre");
$usuarios_disponibles = $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];

$stmt = $conexion->query("SELECT id_empresa, nombre FROM empresas WHERE estado = 'Activo' ORDER BY nombre");
$empresas = $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];

if ($_POST) {
    if (!validar_csrf_token($_POST["csrf_token"] ?? "")) {
        die("Error de validación CSRF. Intente nuevamente.");
    }

    $id_usuario = intval($_POST["id_usuario"] ?? 0);
    $id_empresa = intval($_POST["id_empresa"] ?? 0);
    $cargo = trim($_POST["cargo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");

    if ($id_usuario <= 0) {
        $error = "Seleccione un usuario.";
    } else {
        $stmt = $conexion->prepare("
            INSERT INTO supervisores (id_usuario, id_empresa, cargo, telefono)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $id_usuario, $id_empresa, $cargo, $telefono);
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
    <title>Nuevo Supervisor - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Nuevo Supervisor</h1>
            <p>Registro de supervisores del sistema PractiTrack</p>
        </div>
    </div>

    <div class="card">

        <?php if (isset($error)) { ?>
            <div class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>

        <form method="POST" class="form-grid">

            <?php echo csrf_input(); ?>

            <div class="form-group full">
                <label>Usuario *</label>
                <select name="id_usuario" required>
                    <option value="">— Seleccione un usuario —</option>
                    <?php foreach ($usuarios_disponibles as $u) { ?>
                        <option value="<?php echo $u["id_usuario"]; ?>">
                            <?php echo htmlspecialchars($u["nombre"] . ' (' . $u["usuario"] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group full">
                <label>Empresa</label>
                <select name="id_empresa">
                    <option value="">— Sin empresa —</option>
                    <?php foreach ($empresas as $e) { ?>
                        <option value="<?php echo $e["id_empresa"]; ?>">
                            <?php echo htmlspecialchars($e["nombre"], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Cargo</label>
                <input type="text" name="cargo">
            </div>

            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono">
            </div>

            <div class="form-group full">
                <button type="submit" class="btn-primary">Guardar Supervisor</button>
            </div>

        </form>

    </div>

</main>

</div>

</body>
</html>

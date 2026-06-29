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

$stmt = $conexion->prepare("SELECT * FROM empresas WHERE id_empresa = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$empresa = $stmt->get_result()->fetch_assoc();

if (!$empresa) {
    header("Location: listar.php");
    exit();
}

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
    $estado = trim($_POST["estado"] ?? "Activo");

    if ($nombre === "") {
        $error = "El nombre de la empresa es obligatorio.";
    } else {
        $stmt = $conexion->prepare("
            UPDATE empresas SET nombre=?, ruc=?, rubro=?, direccion=?, telefono=?, correo=?, representante=?, estado=?
            WHERE id_empresa=?
        ");
        $stmt->bind_param("ssssssssi", $nombre, $ruc, $rubro, $direccion, $telefono, $correo, $representante, $estado, $id);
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
    <title>Editar Empresa - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="app-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <div class="page-header">
            <div>
                <h1>Editar Empresa</h1>
                <p>Actualice los datos de la empresa</p>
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
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($empresa["nombre"], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label>RUC</label>
                    <input type="text" name="ruc" maxlength="11" value="<?php echo htmlspecialchars($empresa["ruc"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>Rubro</label>
                    <input type="text" name="rubro" value="<?php echo htmlspecialchars($empresa["rubro"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group full">
                    <label>Dirección</label>
                    <input type="text" name="direccion" value="<?php echo htmlspecialchars($empresa["direccion"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($empresa["telefono"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>Correo</label>
                    <input type="email" name="correo" value="<?php echo htmlspecialchars($empresa["correo"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>Representante</label>
                    <input type="text" name="representante" value="<?php echo htmlspecialchars($empresa["representante"] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado">
                        <option value="Activo" <?php echo ($empresa["estado"] ?? 'Activo') === 'Activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="Inactivo" <?php echo ($empresa["estado"] ?? '') === 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>

                <div class="form-group full">
                    <button type="submit" class="btn-primary">Actualizar Empresa</button>
                    <a href="listar.php" class="btn-secondary">Cancelar</a>
                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>

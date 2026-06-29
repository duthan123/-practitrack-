<?php
session_start();
include "config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $clave = trim($_POST["clave"] ?? "");

    if ($usuario === "" || $clave === "") {
        $error = "Complete todos los campos.";
    } else {
        $stmt = $conexion->prepare("
            SELECT * FROM usuarios
            WHERE usuario = ?
            AND estado = 'Activo'
            LIMIT 1
        ");

        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            $usuario_data = $resultado->fetch_assoc();

            if (password_verify($clave, $usuario_data["clave"])) {
                session_regenerate_id(true);
                $_SESSION["id_usuario"] = $usuario_data["id_usuario"];
                $_SESSION["nombre"] = $usuario_data["nombre"];
                $_SESSION["usuario"] = $usuario_data["usuario"];
                $_SESSION["rol"] = $usuario_data["rol"];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado o inactivo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PractiTrack - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">

<div class="login-wrapper">

    <div class="login-brand">
        <div class="brand-badge">PT</div>
        <h1>PractiTrack</h1>
        <h2>Gestión inteligente de prácticas preprofesionales</h2>
        <p>Plataforma web para registrar, supervisar y evaluar prácticas preprofesionales con seguimiento académico, empresarial y administrativo.</p>
        <div class="brand-features">
            <span>Seguimiento semanal</span>
            <span>Control por roles</span>
            <span>Reportes académicos</span>
        </div>
    </div>

    <div class="login-card">
        <h2>Iniciar sesión</h2>
        <p>Accede al panel de gestión de PractiTrack</p>

        <?php if (isset($error)) { ?>
            <div class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>

        <form method="POST" class="formulario">
            <label>Usuario</label>
            <input type="text" name="usuario" placeholder="Ingrese su usuario" required autocomplete="username">

            <label>Contraseña</label>
            <input type="password" name="clave" placeholder="Ingrese su contraseña" required autocomplete="current-password">

            <button type="submit" class="btn-login">Ingresar al sistema</button>
        </form>
    </div>

</div>

</body>
</html>

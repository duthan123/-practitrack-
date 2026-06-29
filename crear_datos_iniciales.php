<?php
include "config/conexion.php";

$clave = password_hash("123456", PASSWORD_DEFAULT);

$usuarios = [
    ["nombre" => "Administrador del Sistema", "usuario" => "admin", "correo" => "admin@practitrack.com", "rol" => "Administrador"],
    ["nombre" => "Coordinador Académico", "usuario" => "coordinador", "correo" => "coordinador@practitrack.com", "rol" => "Coordinador"],
    ["nombre" => "Estudiante Demo", "usuario" => "estudiante", "correo" => "estudiante@practitrack.com", "rol" => "Estudiante"],
    ["nombre" => "Supervisor Demo", "usuario" => "supervisor", "correo" => "supervisor@empresa.com", "rol" => "Supervisor"]
];

foreach ($usuarios as $u) {
    $stmt = $conexion->prepare("
        INSERT INTO usuarios (nombre, usuario, correo, clave, rol, estado)
        VALUES (?, ?, ?, ?, ?, 'Activo')
        ON DUPLICATE KEY UPDATE
            nombre = VALUES(nombre),
            correo = VALUES(correo),
            clave = VALUES(clave),
            rol = VALUES(rol),
            estado = 'Activo'
    ");
    $stmt->bind_param("sssss", $u["nombre"], $u["usuario"], $u["correo"], $clave, $u["rol"]);
    $stmt->execute();
}

$conexion->query("
    INSERT IGNORE INTO empresas
    (nombre, ruc, rubro, direccion, telefono, correo, representante)
    VALUES
    ('Tech Solutions Perú S.A.C.', '20601234567', 'Tecnología y soporte informático', 'Av. Principal 123 - Lima', '987654321', 'contacto@techsolutions.com', 'Carlos Mendoza'),
    ('Innovatec Systems S.A.C.', '20607654321', 'Desarrollo de software', 'Av. Los Sistemas 456 - Lima', '912345678', 'contacto@innovatec.com', 'María Torres')
");

$id_usuario_estudiante = $conexion->query("SELECT id_usuario FROM usuarios WHERE usuario = 'estudiante'")->fetch_assoc()["id_usuario"];

$stmt_est = $conexion->prepare("
    INSERT INTO estudiantes
    (id_usuario, codigo, nombres, apellidos, dni, carrera, ciclo, telefono, direccion)
    VALUES (?, 'EST-2026-001', 'Estudiante', 'Demo', '70000001', 'Ingeniería de Sistemas', 'VIII', '999888777', 'Lima - Perú')
    ON DUPLICATE KEY UPDATE
        dni = VALUES(dni),
        carrera = VALUES(carrera),
        ciclo = VALUES(ciclo),
        telefono = VALUES(telefono),
        direccion = VALUES(direccion)
");
$stmt_est->bind_param("i", $id_usuario_estudiante);
$stmt_est->execute();

$id_usuario_supervisor = $conexion->query("SELECT id_usuario FROM usuarios WHERE usuario = 'supervisor'")->fetch_assoc()["id_usuario"];

$id_empresa = $conexion->query("SELECT id_empresa FROM empresas WHERE ruc = '20601234567'")->fetch_assoc()["id_empresa"];

$existe_supervisor = $conexion->query("
    SELECT COUNT(*) AS total FROM supervisores WHERE id_usuario = $id_usuario_supervisor
")->fetch_assoc()["total"];

if ($existe_supervisor == 0) {
    $stmt_sup = $conexion->prepare("INSERT INTO supervisores (id_usuario, id_empresa, cargo, telefono) VALUES (?, ?, 'Jefe de Soporte TI', '955444333')");
    $stmt_sup->bind_param("ii", $id_usuario_supervisor, $id_empresa);
    $stmt_sup->execute();
}

$id_estudiante = $conexion->query("SELECT id_estudiante FROM estudiantes WHERE codigo = 'EST-2026-001'")->fetch_assoc()["id_estudiante"];

$id_supervisor = $conexion->query("
    SELECT id_supervisor FROM supervisores WHERE id_usuario = $id_usuario_supervisor LIMIT 1
")->fetch_assoc()["id_supervisor"];

$id_coordinador = $conexion->query("SELECT id_usuario FROM usuarios WHERE usuario = 'coordinador'")->fetch_assoc()["id_usuario"];

$existe_practica = $conexion->query("SELECT COUNT(*) AS total FROM practicas")->fetch_assoc()["total"];

if ($existe_practica == 0) {
    $stmt_prac = $conexion->prepare("
        INSERT INTO practicas (
            id_estudiante, id_empresa, id_supervisor, id_coordinador,
            titulo_practica, area_practica, modalidad,
            fecha_inicio, fecha_fin,
            horas_requeridas, horas_completadas, estado, descripcion
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $titulo = "Prácticas preprofesionales en soporte y desarrollo TI";
    $area = "Tecnologías de la Información";
    $modalidad = "Presencial";
    $fecha_inicio = "2026-06-01";
    $fecha_fin = "2026-09-30";
    $horas_requeridas = 320;
    $horas_completadas = 80;
    $estado = "En ejecución";
    $descripcion = "El estudiante realiza actividades de soporte técnico, documentación, mantenimiento de sistemas y apoyo en desarrollo web.";

    $stmt_prac->bind_param("iiiisssssiiss",
        $id_estudiante, $id_empresa, $id_supervisor, $id_coordinador,
        $titulo, $area, $modalidad,
        $fecha_inicio, $fecha_fin,
        $horas_requeridas, $horas_completadas, $estado, $descripcion
    );
    $stmt_prac->execute();
}

echo "<h2>Datos iniciales creados correctamente</h2>";
echo "<p>Usuarios de prueba:</p>";
echo "<ul>";
echo "<li><strong>admin</strong> / 123456</li>";
echo "<li><strong>coordinador</strong> / 123456</li>";
echo "<li><strong>estudiante</strong> / 123456</li>";
echo "<li><strong>supervisor</strong> / 123456</li>";
echo "</ul>";
echo "<p><strong>IMPORTANTE:</strong> elimina este archivo después de probar el login.</p>";

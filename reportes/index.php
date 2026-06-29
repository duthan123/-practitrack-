<?php
include "../config/verificar_sesion.php";
include "../config/conexion.php";

requiere_rol(["Administrador", "Coordinador"]);

$total_estudiantes = $conexion->query("SELECT COUNT(*) AS total FROM estudiantes WHERE estado = 'Activo'")->fetch_assoc()["total"];
$total_empresas = $conexion->query("SELECT COUNT(*) AS total FROM empresas WHERE estado = 'Activo'")->fetch_assoc()["total"];
$total_supervisores = $conexion->query("SELECT COUNT(*) AS total FROM supervisores")->fetch_assoc()["total"];
$total_practicas = $conexion->query("SELECT COUNT(*) AS total FROM practicas")->fetch_assoc()["total"];
$total_avances = $conexion->query("SELECT COUNT(*) AS total FROM avances")->fetch_assoc()["total"];
$total_evaluaciones = $conexion->query("SELECT COUNT(*) AS total FROM evaluaciones")->fetch_assoc()["total"];

$practicas_por_estado = $conexion->query("SELECT estado, COUNT(*) AS total FROM practicas GROUP BY estado ORDER BY total DESC");

$top_empresas = $conexion->query("
    SELECT emp.nombre, COUNT(p.id_practica) AS total_practicas
    FROM empresas emp
    LEFT JOIN practicas p ON emp.id_empresa = p.id_empresa
    GROUP BY emp.id_empresa
    ORDER BY total_practicas DESC
    LIMIT 5
");

$top_carreras = $conexion->query("
    SELECT carrera, COUNT(*) AS total
    FROM estudiantes
    WHERE estado = 'Activo'
    GROUP BY carrera
    ORDER BY total DESC
    LIMIT 5
");

$horas_totales = $conexion->query("
    SELECT SUM(horas_requeridas) AS requeridas, SUM(horas_completadas) AS completadas
    FROM practicas
")->fetch_assoc();

$avance_global = 0;
if (($horas_totales["requeridas"] ?? 0) > 0) {
    $avance_global = round(($horas_totales["completadas"] / $horas_totales["requeridas"]) * 100);
}

$promedio_notas = $conexion->query("
    SELECT ROUND(AVG(nota), 2) AS promedio FROM evaluaciones
")->fetch_assoc()["promedio"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - PractiTrack</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
        .report-full { grid-column: 1 / -1; }
        .stat-list { list-style: none; padding: 0; }
        .stat-list li { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .stat-list li:last-child { border-bottom: none; }
        .stat-number { font-weight: 800; color: #2563eb; }
        .resumen-cifras { display: grid; grid-template-columns: repeat(6, 1fr); gap: 16px; margin-bottom: 22px; }
        .cifra-card { background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 18px; text-align: center; }
        .cifra-card h3 { font-size: 32px; color: #0f172a; margin: 6px 0; }
        .cifra-card p { font-size: 13px; color: #64748b; font-weight: 600; }
        .cifra-card .icono { font-size: 24px; }
        @media (max-width: 1000px) { .resumen-cifras { grid-template-columns: repeat(3, 1fr); } .report-grid { grid-template-columns: 1fr; } }
        @media (max-width: 600px) { .resumen-cifras { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>

<div class="app-layout">

<?php include "../includes/sidebar.php"; ?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Reportes</h1>
            <p>Estadísticas y métricas del sistema PractiTrack</p>
        </div>
    </div>

    <div class="resumen-cifras">
        <div class="cifra-card">
            <div class="icono">🎓</div>
            <h3><?php echo $total_estudiantes; ?></h3>
            <p>Estudiantes activos</p>
        </div>
        <div class="cifra-card">
            <div class="icono">🏢</div>
            <h3><?php echo $total_empresas; ?></h3>
            <p>Empresas activas</p>
        </div>
        <div class="cifra-card">
            <div class="icono">👤</div>
            <h3><?php echo $total_supervisores; ?></h3>
            <p>Supervisores</p>
        </div>
        <div class="cifra-card">
            <div class="icono">📋</div>
            <h3><?php echo $total_practicas; ?></h3>
            <p>Prácticas</p>
        </div>
        <div class="cifra-card">
            <div class="icono">📈</div>
            <h3><?php echo $total_avances; ?></h3>
            <p>Avances</p>
        </div>
        <div class="cifra-card">
            <div class="icono">⭐</div>
            <h3><?php echo $total_evaluaciones; ?></h3>
            <p>Evaluaciones</p>
        </div>
    </div>

    <div class="report-grid">

        <div class="panel">
            <h2>Avance global</h2>
            <p class="panel-subtitle">Horas completadas vs requeridas</p>
            <div style="margin: 20px 0;">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span style="font-weight:700;"><?php echo $avance_global; ?>%</span>
                    <span style="color:#64748b;font-size:14px;"><?php echo $horas_totales["completadas"] ?? 0; ?> / <?php echo $horas_totales["requeridas"] ?? 0; ?> horas</span>
                </div>
                <div class="progress" style="height:20px;">
                    <div style="width:<?php echo $avance_global; ?>%;height:100%;background:linear-gradient(135deg,#2563eb,#06b6d4);border-radius:999px;"></div>
                </div>
            </div>

            <?php if ($promedio_notas) { ?>
                <h2 style="margin-top:24px;">Promedio general de notas</h2>
                <p class="panel-subtitle">Evaluaciones registradas</p>
                <h3 style="font-size:36px;color:#2563eb;margin:10px 0;"><?php echo number_format($promedio_notas, 2); ?></h3>
            <?php } ?>
        </div>

        <div class="panel">
            <h2>Prácticas por estado</h2>
            <p class="panel-subtitle">Distribución actual</p>
            <ul class="stat-list">
                <?php if ($practicas_por_estado && $practicas_por_estado->num_rows > 0) { ?>
                    <?php while ($est = $practicas_por_estado->fetch_assoc()) { ?>
                        <li>
                            <span><?php echo htmlspecialchars($est["estado"], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="stat-number"><?php echo $est["total"]; ?></span>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li><span>Sin datos</span><span class="stat-number">0</span></li>
                <?php } ?>
                <li style="font-weight:800;border-top:2px solid #2563eb;padding-top:12px;margin-top:4px;">
                    <span>Total</span>
                    <span class="stat-number"><?php echo $total_practicas; ?></span>
                </li>
            </ul>
        </div>

        <div class="panel">
            <h2>Top empresas</h2>
            <p class="panel-subtitle">Empresas con más prácticas</p>
            <ul class="stat-list">
                <?php if ($top_empresas && $top_empresas->num_rows > 0) { ?>
                    <?php while ($emp = $top_empresas->fetch_assoc()) { ?>
                        <li>
                            <span><?php echo htmlspecialchars($emp["nombre"], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="stat-number"><?php echo $emp["total_practicas"]; ?> prácticas</span>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li><span>Sin datos</span><span class="stat-number">0</span></li>
                <?php } ?>
            </ul>
        </div>

        <div class="panel">
            <h2>Carreras con más estudiantes</h2>
            <p class="panel-subtitle">Distribución por carrera</p>
            <ul class="stat-list">
                <?php if ($top_carreras && $top_carreras->num_rows > 0) { ?>
                    <?php while ($c = $top_carreras->fetch_assoc()) { ?>
                        <li>
                            <span><?php echo htmlspecialchars($c["carrera"], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="stat-number"><?php echo $c["total"]; ?> estudiantes</span>
                        </li>
                    <?php } ?>
                <?php } else { ?>
                    <li><span>Sin datos</span><span class="stat-number">0</span></li>
                <?php } ?>
            </ul>
        </div>

    </div>

</main>

</div>

</body>
</html>

<?php
include "config/verificar_sesion.php";
include "config/conexion.php";

$total_estudiantes = 0;
$total_empresas = 0;
$total_practicas = 0;
$practicas_ejecucion = 0;
$practicas_finalizadas = 0;
$practicas_observadas = 0;

$res = $conexion->query("SELECT COUNT(*) AS total FROM estudiantes");
if ($res) $total_estudiantes = $res->fetch_assoc()["total"];

$res = $conexion->query("SELECT COUNT(*) AS total FROM empresas");
if ($res) $total_empresas = $res->fetch_assoc()["total"];

$res = $conexion->query("SELECT COUNT(*) AS total FROM practicas");
if ($res) $total_practicas = $res->fetch_assoc()["total"];

$res = $conexion->query("SELECT COUNT(*) AS total FROM practicas WHERE estado = 'En ejecución'");
if ($res) $practicas_ejecucion = $res->fetch_assoc()["total"];

$res = $conexion->query("SELECT COUNT(*) AS total FROM practicas WHERE estado = 'Finalizada'");
if ($res) $practicas_finalizadas = $res->fetch_assoc()["total"];

$res = $conexion->query("SELECT COUNT(*) AS total FROM practicas WHERE estado = 'Observada'");
if ($res) $practicas_observadas = $res->fetch_assoc()["total"];

$ultimas_practicas = $conexion->query("
    SELECT
        p.id_practica,
        p.titulo_practica,
        p.area_practica,
        p.modalidad,
        p.estado,
        p.horas_requeridas,
        p.horas_completadas,
        e.codigo,
        CONCAT(e.nombres, ' ', e.apellidos) AS estudiante,
        emp.nombre AS empresa
    FROM practicas p
    INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
    INNER JOIN empresas emp ON p.id_empresa = emp.id_empresa
    ORDER BY p.id_practica DESC
    LIMIT 6
");

$avance_global = 0;
if ($total_practicas > 0) {
    $horas = $conexion->query("
        SELECT SUM(horas_requeridas) AS requeridas, SUM(horas_completadas) AS completadas
        FROM practicas
    ")->fetch_assoc();
    if ($horas && $horas["requeridas"] > 0) {
        $avance_global = round(($horas["completadas"] / $horas["requeridas"]) * 100);
    }
}

$por_estado = $conexion->query("
    SELECT estado, COUNT(*) AS total
    FROM practicas
    GROUP BY estado
    ORDER BY total DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PractiTrack</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="main-content">

        <section class="hero-dashboard">
            <div>
                <span class="eyebrow">Panel principal</span>
                <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"], ENT_QUOTES, 'UTF-8'); ?></h1>
                <p>Gestiona, supervisa y evalúa el avance de las prácticas preprofesionales desde una plataforma centralizada.</p>
            </div>
            <div class="hero-card">
                <span>Avance global</span>
                <h2><?php echo $avance_global; ?>%</h2>
                <div class="progress">
                    <div style="width: <?php echo $avance_global; ?>%;"></div>
                </div>
            </div>
        </section>

        <section class="cards-dashboard">
            <div class="metric-card">
                <span>Estudiantes</span>
                <h2><?php echo $total_estudiantes; ?></h2>
                <p>Registrados en el sistema</p>
            </div>
            <div class="metric-card">
                <span>Empresas</span>
                <h2><?php echo $total_empresas; ?></h2>
                <p>Centros de práctica activos</p>
            </div>
            <div class="metric-card">
                <span>Prácticas</span>
                <h2><?php echo $total_practicas; ?></h2>
                <p>Total de procesos registrados</p>
            </div>
            <div class="metric-card blue">
                <span>En ejecución</span>
                <h2><?php echo $practicas_ejecucion; ?></h2>
                <p>Procesos activos</p>
            </div>
            <div class="metric-card green">
                <span>Finalizadas</span>
                <h2><?php echo $practicas_finalizadas; ?></h2>
                <p>Procesos concluidos</p>
            </div>
            <div class="metric-card red">
                <span>Observadas</span>
                <h2><?php echo $practicas_observadas; ?></h2>
                <p>Requieren revisión</p>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Últimas prácticas registradas</h2>
                        <p>Seguimiento reciente de estudiantes y empresas</p>
                    </div>
                    <a href="practicas/listar.php" class="btn-primary">Ver todas</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Empresa</th>
                            <th>Área</th>
                            <th>Modalidad</th>
                            <th>Avance</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ultimas_practicas && $ultimas_practicas->num_rows > 0) { ?>
                            <?php while ($p = $ultimas_practicas->fetch_assoc()) {
                                $porcentaje = 0;
                                if (($p["horas_requeridas"] ?? 0) > 0) {
                                    $porcentaje = round(($p["horas_completadas"] / $p["horas_requeridas"]) * 100);
                                }
                            ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($p["estudiante"] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <br>
                                        <small><?php echo htmlspecialchars($p["codigo"] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($p["empresa"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($p["area_practica"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($p["modalidad"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <div class="mini-progress">
                                            <div style="width: <?php echo $porcentaje; ?>%;"></div>
                                        </div>
                                        <small><?php echo $porcentaje; ?>%</small>
                                    </td>
                                    <td>
                                        <span class="badge estado-<?php echo strtolower(str_replace(' ', '-', $p["estado"])); ?>">
                                            <?php echo htmlspecialchars($p["estado"], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6">Todavía no hay prácticas registradas.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="panel">
                <h2>Prácticas por estado</h2>
                <p class="panel-subtitle">Resumen del flujo académico</p>
                <div class="estado-lista">
                    <?php if ($por_estado && $por_estado->num_rows > 0) { ?>
                        <?php while ($estado = $por_estado->fetch_assoc()) { ?>
                            <div class="estado-item">
                                <span><?php echo htmlspecialchars($estado["estado"], ENT_QUOTES, 'UTF-8'); ?></span>
                                <strong><?php echo $estado["total"]; ?></strong>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="estado-item">
                            <span>Sin datos</span>
                            <strong>0</strong>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

    </main>

</div>

</body>
</html>

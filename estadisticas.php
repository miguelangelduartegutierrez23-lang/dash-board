<?php include("proteger.php"); ?>
<?php
include("conexion.php");

// Gráfica 1 — Registros por mes (últimos 6 meses)
$Q_meses = "SELECT DATE_FORMAT(fecha, '%b %Y') AS mes, COUNT(*) AS total
             FROM historial_actividad
             WHERE accion = 'REGISTRO'
             GROUP BY DATE_FORMAT(fecha, '%Y-%m')
             ORDER BY MIN(fecha) DESC
             LIMIT 6";
$R_meses     = mysqli_query($conexion_servidor, $Q_meses);
$meses_labels = []; $meses_data = [];
if ($R_meses) {
    $rows = [];
    while ($row = mysqli_fetch_assoc($R_meses)) { $rows[] = $row; }
    $rows = array_reverse($rows);
    foreach ($rows as $row) {
        $meses_labels[] = $row['mes'];
        $meses_data[]   = (int)$row['total'];
    }
}

// Gráfica 2 — Rangos de edad
$Q_edad = "SELECT
    SUM(CASE WHEN Edad BETWEEN 0  AND 17 THEN 1 ELSE 0 END) AS menores,
    SUM(CASE WHEN Edad BETWEEN 18 AND 25 THEN 1 ELSE 0 END) AS jovenes,
    SUM(CASE WHEN Edad BETWEEN 26 AND 35 THEN 1 ELSE 0 END) AS adultos,
    SUM(CASE WHEN Edad BETWEEN 36 AND 50 THEN 1 ELSE 0 END) AS maduros,
    SUM(CASE WHEN Edad > 50             THEN 1 ELSE 0 END) AS mayores
    FROM datos_de_usuarios";
$R_edad    = mysqli_query($conexion_servidor, $Q_edad);
$edad_data = [0,0,0,0,0];
if ($R_edad) {
    $e = mysqli_fetch_assoc($R_edad);
    $edad_data = [(int)$e['menores'], (int)$e['jovenes'], (int)$e['adultos'], (int)$e['maduros'], (int)$e['mayores']];
}

// Total usuarios
$total = mysqli_num_rows(mysqli_query($conexion_servidor, "SELECT id FROM datos_de_usuarios"));
mysqli_close($conexion_servidor);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <title>Gráficas — CRUD SYSTEM</title>
    <style>
        :root {
            --bg:        #0d1117;
            --bg2:       #161b22;
            --bg3:       #21262d;
            --accent:    #0d6efd;
            --accent2:   #0dcaf0;
            --text:      #e6edf3;
            --text-muted:#8b949e;
            --border:    #30363d;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(13,110,253,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13,110,253,.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none; z-index: 0;
        }
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 240px; height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-logo .logo-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .sidebar-logo span {
            font-family: 'Rajdhani', sans-serif;
            font-size: 18px; font-weight: 700; letter-spacing: 1px; color: var(--text);
        }
        .sidebar-logo span small {
            display: block; font-size: 10px; font-weight: 400;
            color: var(--text-muted); letter-spacing: 2px; font-family: 'Inter', sans-serif;
        }
        .sidebar-nav {
            flex: 1; padding: 16px 12px;
            display: flex; flex-direction: column; gap: 4px; overflow-y: auto;
        }
        .nav-label {
            font-size: 10px; letter-spacing: 2px; color: var(--text-muted);
            padding: 12px 8px 6px; text-transform: uppercase;
        }
        .sidebar-nav a {
            color: var(--text-muted); text-decoration: none;
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px;
            font-size: 14px; font-weight: 500; transition: all .2s ease;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: var(--bg3); color: var(--text); }
        .sidebar-nav a.active { color: var(--accent2); }
        .sidebar-nav a i { font-size: 16px; }
        .sidebar-footer {
            padding: 16px 20px; border-top: 1px solid var(--border);
            display: flex; align-items: center; gap: 12px;
        }
        .avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; flex-shrink: 0;
        }
        .info span { display: block; font-size: 13px; font-weight: 600; }
        .info small { font-size: 11px; color: var(--text-muted); }
        .main-content {
            margin-left: 240px; padding: 32px;
            position: relative; z-index: 1;
        }
        .page-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 26px; font-weight: 700;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 6px;
        }
        .page-title i { color: var(--accent2); }
        .page-subtitle { font-size: 13px; color: var(--text-muted); margin-bottom: 28px; }
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 28px;
        }
        .chart-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
        }
        .chart-card h3 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 15px; font-weight: 600;
            letter-spacing: 1px; color: var(--text-muted);
            text-transform: uppercase; margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }
        .chart-card h3 i { color: var(--accent2); }
        .stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-mini {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex; align-items: center; gap: 14px;
        }
        .stat-mini .icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .stat-mini .icon.blue  { background: rgba(13,110,253,.15); color: #6ea8fe; }
        .stat-mini .icon.cyan  { background: rgba(13,202,240,.15); color: var(--accent2); }
        .stat-mini .icon.green { background: rgba(25,135,84,.15);  color: #75b798; }
        .stat-mini strong { display: block; font-size: 22px; font-weight: 700; }
        .stat-mini span   { font-size: 12px; color: var(--text-muted); }
        @media (max-width: 900px) { .charts-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">⚙</div>
        <span>CRUD SYSTEM<small>SISTEMA DE USUARIOS</small></span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Navegación</div>
        <a href="index.php">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="registrar.php">
            <i class="bi bi-person-plus-fill"></i> Registrar Usuario
        </a>
        <a href="visualizador.php">
            <i class="bi bi-table"></i> Visualizar Usuarios
        </a>
        <a href="actualizacion.php">
            <i class="bi bi-pencil-square"></i> Actualizar Usuario
        </a>
        <div class="nav-label">Sistema</div>
        <a href="conexion.php">
            <i class="bi bi-hdd-network-fill"></i> Verificar Conexión
        </a>
        <a href="papelera.php">
            <i class="bi bi-trash3-fill"></i> Papelera
        </a>
        <a href="estadisticas.php" class="active">
            <i class="bi bi-bar-chart-fill"></i> Gráficas
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="avatar">A</div>
        <div class="info">
            <span>Administrador</span>
            <small>Sesión activa</small>
        </div>
    </div>
    <div style="padding: 0 16px 16px;">
        <a href="cerrar_sesion.php"
           style="display:flex; align-items:center; gap:8px; color:#ea868f; text-decoration:none;
                  font-size:14px; font-weight:500; padding:10px 12px; border-radius:8px;
                  transition:background .2s ease;"
           onmouseover="this.style.background='rgba(220,53,69,.12)'"
           onmouseout="this.style.background='transparent'">
            <i class="bi bi-box-arrow-right" style="font-size:16px;"></i>
            Cerrar Sesión
        </a>
    </div>
</aside>

<main class="main-content">

    <div class="page-title">
        <i class="bi bi-bar-chart-fill"></i> Gráficas y Estadísticas
    </div>
    <div class="page-subtitle">Visualización de datos de usuarios registrados</div>

    <!-- STATS MINI -->
    <div class="stat-row">
        <div class="stat-mini">
            <div class="icon blue"><i class="bi bi-people-fill"></i></div>
            <div>
                <strong><?php echo $total; ?></strong>
                <span>Total usuarios</span>
            </div>
        </div>
        <div class="stat-mini">
            <div class="icon cyan"><i class="bi bi-calendar-check"></i></div>
            <div>
                <strong><?php echo count($meses_data) ? array_sum($meses_data) : 0; ?></strong>
                <span>Registros últimos 6 meses</span>
            </div>
        </div>
        <div class="stat-mini">
            <div class="icon green"><i class="bi bi-person-check-fill"></i></div>
            <div>
                <strong><?php echo $edad_data[1] + $edad_data[2]; ?></strong>
                <span>Usuarios 18–35 años</span>
            </div>
        </div>
    </div>

    <!-- GRÁFICAS -->
    <div class="charts-grid">

        <div class="chart-card">
            <h3><i class="bi bi-bar-chart-fill"></i> Registros por Mes</h3>
            <canvas id="chartMeses" height="220"></canvas>
        </div>

        <div class="chart-card">
            <h3><i class="bi bi-pie-chart-fill"></i> Rangos de Edad</h3>
            <canvas id="chartEdad" height="220"></canvas>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const mesesLabels = <?php echo json_encode($meses_labels); ?>;
    const mesesData   = <?php echo json_encode($meses_data); ?>;
    const edadData    = <?php echo json_encode($edad_data); ?>;
    const grid        = 'rgba(255,255,255,.06)';
    const textColor   = '#8b949e';

    new Chart(document.getElementById('chartMeses'), {
        type: 'bar',
        data: {
            labels: mesesLabels.length ? mesesLabels : ['Sin datos'],
            datasets: [{
                label: 'Registros',
                data: mesesData.length ? mesesData : [0],
                backgroundColor: 'rgba(13,110,253,.5)',
                borderColor: '#0d6efd',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#161b22', borderColor: '#30363d', borderWidth: 1 }
            },
            scales: {
                x: { ticks: { color: textColor }, grid: { color: grid } },
                y: { ticks: { color: textColor, stepSize: 1 }, grid: { color: grid }, beginAtZero: true }
            }
        }
    });

    new Chart(document.getElementById('chartEdad'), {
        type: 'doughnut',
        data: {
            labels: ['0–17', '18–25', '26–35', '36–50', '50+'],
            datasets: [{
                data: edadData,
                backgroundColor: [
                    'rgba(13,202,240,.7)',
                    'rgba(13,110,253,.7)',
                    'rgba(25,135,84,.7)',
                    'rgba(255,193,7,.7)',
                    'rgba(220,53,69,.7)',
                ],
                borderColor: '#161b22',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: textColor, padding: 16, font: { size: 12 } }
                },
                tooltip: { backgroundColor: '#161b22', borderColor: '#30363d', borderWidth: 1 }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>  
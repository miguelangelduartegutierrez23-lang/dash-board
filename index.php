<?php include("proteger.php"); ?>
<!doctype html>
<html lang="es">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <title>Base Usuario</title>

    <style>

        :root {
            --bg:        #0d1117;
            --bg2:       #161b22;
            --bg3:       #21262d;
            --accent:    #0d6efd;
            --accent2:   #0dcaf0;
            --success:   #198754;
            --warning:   #ffc107;
            --danger:    #dc3545;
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

        /* ── GRID BACKGROUND ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(13,110,253,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13,110,253,.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 240px;
            height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo .logo-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .sidebar-logo span {
            font-family: 'Rajdhani', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text);
        }

        .sidebar-logo span small {
            display: block;
            font-size: 10px;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 2px;
            font-family: 'Inter', sans-serif;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--text-muted);
            padding: 12px 8px 6px;
            text-transform: uppercase;
        }

        .sidebar-nav a {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s ease;
            position: relative;
            overflow: hidden;
        }

        .sidebar-nav a::before {
            content: '';
            position: absolute;
            left: 0; top: 50%; transform: translateY(-50%);
            width: 3px; height: 0;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
            transition: height .2s ease;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(13,110,253,.12);
            color: var(--text);
        }

        .sidebar-nav a:hover::before,
        .sidebar-nav a.active::before { height: 60%; }

        .sidebar-nav a.active { color: var(--accent2); }

        .sidebar-nav a i { font-size: 16px; }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg,#6e40c9,#0d6efd);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }

        .sidebar-footer .info span {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
        }

        .sidebar-footer .info small {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* ── MAIN ── */
        .main {
            margin-left: 240px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: 60px;
            background: rgba(22,27,34,.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h4 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: .5px;
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge-status {
            background: rgba(25,135,84,.15);
            color: #3fb950;
            border: 1px solid rgba(63,185,80,.3);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .badge-status::before {
            content: '';
            width: 7px; height: 7px;
            background: #3fb950;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .6; transform: scale(1.3); }
        }

        /* ── CONTENT ── */
        .content { padding: 32px 28px; }

        /* ── GREETING BANNER ── */
        .greeting {
            background: linear-gradient(135deg, rgba(13,110,253,.15) 0%, rgba(13,202,240,.08) 100%);
            border: 1px solid rgba(13,110,253,.25);
            border-radius: 16px;
            padding: 28px 32px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            animation: fadeUp .5s ease both;
        }

        .greeting::after {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(13,110,253,.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .greeting h2 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .greeting p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
            animation: fadeUp .5s ease both;
            cursor: default;
        }

        .stat-card:nth-child(1) { animation-delay: .1s; }
        .stat-card:nth-child(2) { animation-delay: .2s; }
        .stat-card:nth-child(3) { animation-delay: .3s; }

        .stat-card:hover {
            transform: translateY(-4px);
            border-color: rgba(13,110,253,.4);
            box-shadow: 0 8px 32px rgba(13,110,253,.12);
        }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .stat-icon.blue   { background: rgba(13,110,253,.15);  color: #6ea8fe; }
        .stat-icon.green  { background: rgba(25,135,84,.15);   color: #75b798; }
        .stat-icon.cyan   { background: rgba(13,202,240,.15);  color: #6edff6; }

        .stat-info h3 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-info p {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ── ACTION CARDS ── */
        .actions-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .action-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px 24px;
            text-decoration: none;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all .25s ease;
            animation: fadeUp .5s ease both;
            position: relative;
            overflow: hidden;
        }

        .action-card:nth-child(1) { animation-delay: .2s; }
        .action-card:nth-child(2) { animation-delay: .3s; }
        .action-card:nth-child(3) { animation-delay: .4s; }
        .action-card:nth-child(4) { animation-delay: .5s; }

        .action-card::after {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity .25s ease;
        }

        .action-card.blue-card::after  { background: linear-gradient(135deg,rgba(13,110,253,.08),transparent); }
        .action-card.green-card::after { background: linear-gradient(135deg,rgba(25,135,84,.08),transparent); }
        .action-card.warn-card::after  { background: linear-gradient(135deg,rgba(255,193,7,.08),transparent); }
        .action-card.cyan-card::after  { background: linear-gradient(135deg,rgba(13,202,240,.08),transparent); }

        .action-card:hover { transform: translateY(-3px); }
        .action-card:hover::after { opacity: 1; }

        .action-card.blue-card:hover  { border-color: rgba(13,110,253,.5);  box-shadow: 0 6px 24px rgba(13,110,253,.12); }
        .action-card.green-card:hover { border-color: rgba(25,135,84,.5);   box-shadow: 0 6px 24px rgba(25,135,84,.12); }
        .action-card.warn-card:hover  { border-color: rgba(255,193,7,.5);   box-shadow: 0 6px 24px rgba(255,193,7,.12); }
        .action-card.cyan-card:hover  { border-color: rgba(13,202,240,.5);  box-shadow: 0 6px 24px rgba(13,202,240,.12); }

        .action-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            position: relative; z-index: 1;
        }

        .action-icon.blue  { background: rgba(13,110,253,.15);  color: #6ea8fe; }
        .action-icon.green { background: rgba(25,135,84,.15);   color: #75b798; }
        .action-icon.warn  { background: rgba(255,193,7,.15);   color: #ffd670; }
        .action-icon.cyan  { background: rgba(13,202,240,.15);  color: #6edff6; }

        .action-info { position: relative; z-index: 1; }

        .action-info h5 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .action-info p {
            font-size: 12px;
            color: var(--text-muted);
        }

        .action-arrow {
            margin-left: auto;
            color: var(--text-muted);
            font-size: 18px;
            transition: transform .2s ease, color .2s ease;
            position: relative; z-index: 1;
        }

        .action-card:hover .action-arrow {
            transform: translateX(4px);
            color: var(--text);
        }

        /* ── ALERT ── */
        .conn-alert {
            border-radius: 12px;
            border: none;
            padding: 14px 18px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            animation: fadeUp .4s ease both;
        }

        .conn-alert.ok {
            background: rgba(25,135,84,.12);
            border: 1px solid rgba(25,135,84,.3);
            color: #75b798;
        }

        .conn-alert.err {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            color: #ea868f;
        }


        /* ── HISTORIAL ── */
        .historial-section {
            animation: fadeUp .5s ease both;
            animation-delay: .4s;
        }

        .historial-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .historial-header h3 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .historial-count {
            font-size: 11px;
            color: var(--text-muted);
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 3px 10px;
        }

        .historial-list {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .historial-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            transition: background .2s ease;
        }

        .historial-item:last-child { border-bottom: none; }

        .historial-item:hover { background: var(--bg3); }

        .historial-badge {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .historial-badge.reg  { background: rgba(13,110,253,.15); color: #6ea8fe; }
        .historial-badge.edit { background: rgba(255,193,7,.15);  color: #ffd670; }
        .historial-badge.del  { background: rgba(220,53,69,.15);  color: #ea868f; }

        .historial-info { flex: 1; min-width: 0; }

        .historial-info span {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .historial-info small {
            font-size: 11px;
            color: var(--text-muted);
        }

        .historial-tag {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .5px;
            padding: 3px 8px;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .historial-tag.reg  { background: rgba(13,110,253,.15); color: #6ea8fe; }
        .historial-tag.edit { background: rgba(255,193,7,.15);  color: #ffd670; }
        .historial-tag.del  { background: rgba(220,53,69,.15);  color: #ea868f; }


        .btn-limpiar {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            border-radius: 8px;
            color: #ea868f;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all .2s ease;
            cursor: pointer;
        }

        .btn-limpiar:hover {
            background: rgba(220,53,69,.25);
            border-color: rgba(220,53,69,.6);
            color: #f1aeb5;
        }

        .historial-empty {
            padding: 32px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }

        .historial-empty i { font-size: 28px; display: block; margin-bottom: 8px; opacity: .4; }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .actions-grid { grid-template-columns: 1fr; }
        }

    </style>
</head>
<body>

<?php

    include("conexion.php");

    $Consulta_usuarios  = "SELECT * FROM datos_de_usuarios";
    $Resultado_usuarios = mysqli_query($conexion_servidor, $Consulta_usuarios);
    $Total_usuarios     = mysqli_num_rows($Resultado_usuarios);

    // Historial de actividad — últimas 10 acciones
    $Consulta_historial  = "SELECT * FROM historial_actividad ORDER BY fecha DESC LIMIT 10";
    $Resultado_historial = mysqli_query($conexion_servidor, $Consulta_historial);
    if (!$Resultado_historial) { $Resultado_historial = null; }

?>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="sidebar-logo">
        <div class="logo-icon">⚙</div>
        <span>
            CRUD SYSTEM
            <small>SISTEMA DE USUARIOS</small>
        </span>
    </div>

    <nav class="sidebar-nav">

        <div class="nav-label">Navegación</div>

        <a href="index.html" class="active">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>

        <a href="registrar.php">
            <i class="bi bi-person-plus-fill"></i>
            Registrar Usuario
        </a>

        <a href="visualizador.php">
            <i class="bi bi-table"></i>
            Visualizar Usuarios
        </a>

        <a href="actualizacion.php">
            <i class="bi bi-pencil-square"></i>
            Actualizar Usuario
        </a>

        <div class="nav-label">Sistema</div>

        <a href="conexion.php">
            <i class="bi bi-hdd-network-fill"></i>
            Verificar Conexión
        </a>

        <a href="papelera.php">
            <i class="bi bi-trash3-fill"></i>
            Papelera
        </a>

        <a href="estadisticas.php">
            <i class="bi bi-bar-chart-fill"></i>
            Gráficas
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

<!-- MAIN CONTENT -->
<main class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h4><i class="bi bi-grid-1x2 me-2" style="color:var(--accent)"></i>Dashboard</h4>
        <div class="topbar-right">
            <div class="badge-status">Sistema Activo</div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- GREETING -->
        <div class="greeting">
            <h2>Bienvenido, Administrador 👋</h2>
            <p>Panel de control del sistema CRUD — gestiona usuarios desde aquí.</p>
        </div>

        <!-- ALERT CONEXIÓN -->
        <?php if ($conexion_servidor): ?>
            <div class="conn-alert ok">
                <i class="bi bi-check-circle-fill"></i>
                <strong>Conexión exitosa.</strong>&nbsp; El servidor de base de datos está activo y respondiendo.
            </div>
        <?php else: ?>
            <div class="conn-alert err">
                <i class="bi bi-x-circle-fill"></i>
                <strong>Error de conexión.</strong>&nbsp; No se pudo conectar al servidor de base de datos.
            </div>
        <?php endif; ?>

        <!-- STAT CARDS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
                <div class="stat-info">
                    <h3><?php echo $Total_usuarios; ?></h3>
                    <p>Usuarios registrados</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
                <div class="stat-info">
                    <h3>Activo</h3>
                    <p>Estado del sistema</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon cyan"><i class="bi bi-database-fill"></i></div>
                <div class="stat-info">
                    <h3>CRUD</h3>
                    <p>Base de datos conectada</p>
                </div>
            </div>

        </div>

        <!-- ACTIONS -->
        <p class="actions-title"><i class="bi bi-lightning-fill me-1"></i> Acciones rápidas</p>

        <div class="actions-grid">

            <a href="registrar.php" class="action-card blue-card">
                <div class="action-icon blue"><i class="bi bi-person-plus-fill"></i></div>
                <div class="action-info">
                    <h5>Registrar Usuario</h5>
                    <p>Agregar un nuevo usuario al sistema</p>
                </div>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>

            <a href="visualizador.php" class="action-card green-card">
                <div class="action-icon green"><i class="bi bi-table"></i></div>
                <div class="action-info">
                    <h5>Ver Usuarios</h5>
                    <p>Consultar y gestionar el listado</p>
                </div>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>

            <a href="actualizacion.php" class="action-card warn-card">
                <div class="action-icon warn"><i class="bi bi-pencil-square"></i></div>
                <div class="action-info">
                    <h5>Actualizar Usuario</h5>
                    <p>Editar datos de un usuario existente</p>
                </div>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>

            <a href="conexion.php" class="action-card cyan-card">
                <div class="action-icon cyan"><i class="bi bi-hdd-network-fill"></i></div>
                <div class="action-info">
                    <h5>Verificar Conexión</h5>
                    <p>Comprobar estado del servidor DB</p>
                </div>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>

        </div>


        <!-- HISTORIAL DE ACTIVIDAD -->
        <div class="historial-section">

            <div class="historial-header">
                <h3><i class="bi bi-clock-history me-2"></i>Historial de Actividad</h3>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="historial-count">Últimas 10 acciones</span>
                    <a href="limpiar_historial.php"
                       class="btn-limpiar"
                       onclick="return confirm('¿Seguro que deseas borrar todo el historial?')">
                        <i class="bi bi-trash3-fill"></i>
                        Limpiar
                    </a>
                </div>
            </div>

            <div class="historial-list">
                <?php
                if ($Resultado_historial && mysqli_num_rows($Resultado_historial) > 0):
                    while ($H = mysqli_fetch_assoc($Resultado_historial)):
                        $accion = $H['accion'];
                        if ($accion === 'REGISTRO') {
                            $cls  = 'reg';
                            $icon = 'bi-person-plus-fill';
                            $tag  = 'REGISTRO';
                        } elseif ($accion === 'EDICIÓN') {
                            $cls  = 'edit';
                            $icon = 'bi-pencil-fill';
                            $tag  = 'EDICIÓN';
                        } else {
                            $cls  = 'del';
                            $icon = 'bi-trash-fill';
                            $tag  = 'ELIMINACIÓN';
                        }
                        $fecha = date('d/m/Y H:i', strtotime($H['fecha']));
                ?>
                <div class="historial-item">
                    <div class="historial-badge <?php echo $cls; ?>">
                        <i class="bi <?php echo $icon; ?>"></i>
                    </div>
                    <div class="historial-info">
                        <span><?php echo htmlspecialchars($H['detalle']); ?></span>
                        <small><?php echo $fecha; ?></small>
                    </div>
                    <span class="historial-tag <?php echo $cls; ?>"><?php echo $tag; ?></span>
                </div>
                <?php endwhile; else: ?>
                <div class="historial-empty">
                    <i class="bi bi-inbox"></i>
                    Aún no hay actividad registrada.
                </div>
                <?php endif; ?>
            </div>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> 
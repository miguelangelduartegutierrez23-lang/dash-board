<?php include("proteger.php"); ?>
<!doctype html>
<html lang="es">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
    crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <title>Registrar Usuario — BASE USUARIOS</title>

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

        /* ── PAGE HEADER ── */
        .page-header {
            background: linear-gradient(135deg, rgba(13,110,253,.15) 0%, rgba(13,202,240,.08) 100%);
            border: 1px solid rgba(13,110,253,.25);
            border-radius: 16px;
            padding: 24px 32px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            overflow: hidden;
            animation: fadeUp .4s ease both;
        }

        .page-header::after {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(13,110,253,.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .page-header-icon {
            width: 52px; height: 52px;
            background: rgba(13,110,253,.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            color: #6ea8fe;
            flex-shrink: 0;
        }

        .page-header h2 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 4px;
        }

        .page-header p {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* ── FORM CARD ── */
        .form-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            animation: fadeUp .5s ease both;
            animation-delay: .1s;
        }

        .form-section-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .form-control {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form-control:focus {
            background: var(--bg3);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(13,110,253,.15);
            color: var(--text);
            outline: none;
        }

        .form-control::placeholder { color: #4d5566; }

        /* ── BUTTONS ── */
        .btn-registrar {
            background: linear-gradient(135deg, var(--accent), #0a58ca);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 12px 28px;
            width: 100%;
            transition: all .2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-registrar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13,110,253,.35);
            color: #fff;
        }

        .btn-regresar {
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            padding: 11px 28px;
            width: 100%;
            transition: all .2s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-regresar:hover {
            background: var(--bg3);
            border-color: rgba(255,255,255,.2);
            color: var(--text);
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
        }

    </style>

</head>
<body>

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

        <a href="index.php">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>

        <a href="registrar.php" class="active">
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

<!-- MAIN -->
<main class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h4><i class="bi bi-person-plus me-2" style="color:var(--accent)"></i>Registrar Usuario</h4>
        <div class="badge-status">Sistema Activo</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div class="page-header-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div>
                <h2>Registrar Nuevo Usuario</h2>
                <p>Completa todos los campos para agregar un usuario al sistema</p>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="form-card">

            <p class="form-section-title"><i class="bi bi-person-vcard me-2"></i>Datos del usuario</p>

            <form method="POST" action="script_registrar_usuario.php" onsubmit="return validarFormulario();">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="Identificacion" class="form-label">Identificación</label>
                        <input type="number" class="form-control" id="Identificacion" name="Identificacion" placeholder="Ej: 1234567890">
                    </div>

                    <div class="col-md-6">
                        <label for="Nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="Nombre" name="Nombre" placeholder="Ej: Juan">
                    </div>

                    <div class="col-md-6">
                        <label for="Apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="Apellido" name="Apellido" placeholder="Ej: Pérez">
                    </div>

                    <div class="col-md-3">
                        <label for="Email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="Email" name="Email" placeholder="correo@ejemplo.com">
                    </div>

                    <div class="col-md-3">
                        <label for="Edad" class="form-label">Edad</label>
                        <input type="number" class="form-control" id="Edad" name="Edad" placeholder="Ej: 25">
                    </div>

                    <div class="col-md-3">
                        <label for="Telefono" class="form-label">Teléfono</label>
                        <input type="number" class="form-control" id="Telefono" name="Telefono" placeholder="Ej: 3001234567">
                    </div>

                    <div class="col-md-3">
                        <label for="Direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="Direccion" name="Direccion" placeholder="Ej: Calle 123 #45-67">
                    </div>

                    <div class="col-md-6">
                        <label for="Contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="Contrasena" name="Contrasena" placeholder="••••••••">
                    </div>

                    <div class="col-12 mt-2">
                        <button type="submit" class="btn-registrar">
                            <i class="bi bi-person-check-fill"></i>
                            Registrar Usuario
                        </button>
                    </div>

                    <div class="col-12">
                        <a href="index.php" class="btn-regresar">
                            <i class="bi bi-arrow-left"></i>
                            Regresar al Inicio
                        </a>
                    </div>

                </div>

            </form>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
crossorigin="anonymous"></script>

<script>
    function validarFormulario() {

        var identificacion = document.getElementById('Identificacion').value;
        var nombre         = document.getElementById('Nombre').value;
        var apellido       = document.getElementById('Apellido').value;
        var email          = document.getElementById('Email').value;
        var edad           = document.getElementById('Edad').value;
        var telefono       = document.getElementById('Telefono').value;
        var direccion      = document.getElementById('Direccion').value;
        var contrasena     = document.getElementById('Contrasena').value;

        if (identificacion === '' || nombre === '' || apellido === '' || email === '' ||
            edad === '' || telefono === '' || direccion === '' || contrasena === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return false;
        }

        return true;
    }
</script>

</body>
</html> 
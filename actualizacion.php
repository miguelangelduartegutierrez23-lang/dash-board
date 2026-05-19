<?php include("proteger.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
    crossorigin="anonymous">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap"
    rel="stylesheet">

    <title>BASE USUARIOS — Actualizar</title>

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

        /* ── FORM CARD ── */
        .form-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 20px;
            animation: fadeUp .5s ease both;
        }

        .form-card h5 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-card h5 i { color: var(--accent2); }

        .form-control, .form-select {
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form-control:focus {
            background: var(--bg3);
            border-color: var(--accent);
            color: var(--text);
            box-shadow: 0 0 0 3px rgba(13,110,253,.15);
        }

        .form-control::placeholder { color: var(--text-muted); }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .btn-search {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            transition: background .2s ease, transform .2s ease;
        }

        .btn-search:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--warning), #e0a800);
            color: #000;
            border: none;
            border-radius: 8px;
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: .5px;
            transition: transform .2s ease, box-shadow .2s ease;
            width: 100%;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255,193,7,.25);
        }

        .alert-error {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            color: #ea868f;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 24px;
            color: var(--text);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

    </style>

</head>
<body>

<?php

    include("conexion.php");

    if (isset($_POST['buscar_id'])) {

        $buscar_id = $_POST['buscar_id'];
        $Consulta  = "SELECT * FROM datos_de_usuarios WHERE id='$buscar_id'";
        $Resultado = mysqli_query($conexion_servidor, $Consulta);
        $Fila      = mysqli_fetch_array($Resultado);

        if (!$Fila) {
            $error_busqueda = "No se encontró ningún usuario con el ID <strong>$buscar_id</strong>.";
            $Fila = null;
        }

    } elseif (isset($_GET['id'])) {

        $buscar_id = $_GET['id'];
        $Consulta  = "SELECT * FROM datos_de_usuarios WHERE id='$buscar_id'";
        $Resultado = mysqli_query($conexion_servidor, $Consulta);
        $Fila      = mysqli_fetch_array($Resultado);

    } else {
        $Fila      = null;
        $buscar_id = '';
    }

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

        <a href="index.php">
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

        <a href="actualizacion.php" class="active">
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
        <h4><i class="bi bi-pencil-square me-2" style="color:var(--accent)"></i>Actualizar Usuario</h4>
        <div class="badge-status">Sistema Activo</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <p class="section-title">Buscar y editar usuario</p>

        <!-- BUSCADOR -->
        <div class="form-card">
            <h5><i class="bi bi-search"></i> Buscar usuario por ID</h5>
            <form method="POST" action="actualizacion.php" class="row g-2">
                <div class="col-md-4">
                    <input type="number"
                    class="form-control"
                    name="buscar_id"
                    placeholder="Ingresa el ID del usuario"
                    value="<?php echo isset($buscar_id) ? $buscar_id : ''; ?>"
                    required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-search w-100">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
            </form>
        </div>

        <!-- ERROR -->
        <?php if (isset($error_busqueda)): ?>
            <div class="alert-error">
                <i class="bi bi-x-circle-fill"></i>
                <?php echo $error_busqueda; ?>
            </div>
        <?php endif; ?>

        <!-- FORMULARIO -->
        <?php if (isset($Fila) && $Fila): ?>

        <div class="form-card">
            <h5><i class="bi bi-pencil-square"></i> Editando usuario ID: <?php echo $Fila['id']; ?></h5>

            <form class="row g-3"
            action="script_editar.php"
            method="POST"
            onsubmit="return validarFormulario();">

                <input type="hidden" name="id" value="<?php echo $Fila['id']; ?>">

                <div class="col-md-6">
                    <label class="form-label">Identificación</label>
                    <input type="number" class="form-control"
                    id="Identificacion" name="Identificacion"
                    value="<?php echo $Fila['Identificación']; ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control"
                    id="Nombre" name="Nombre"
                    value="<?php echo $Fila['Nombre']; ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Apellido</label>
                    <input type="text" class="form-control"
                    id="Apellido" name="Apellido"
                    value="<?php echo $Fila['Apellido']; ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control"
                    id="Email" name="Email"
                    value="<?php echo $Fila['Email']; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Edad</label>
                    <input type="number" class="form-control"
                    id="Edad" name="Edad"
                    value="<?php echo $Fila['Edad']; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control"
                    id="Telefono" name="Telefono"
                    value="<?php echo $Fila['Telefono']; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control"
                    id="Direccion" name="Direccion"
                    value="<?php echo $Fila['Dirección']; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control"
                    id="Contrasena" name="Contrasena"
                    value="<?php echo $Fila['Contraseña']; ?>">
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-save me-2"></i> Guardar Cambios
                    </button>
                </div>

            </form>
        </div>

        <?php endif; ?>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
crossorigin="anonymous"></script>

<script>
    function validarFormulario() {
        var nombre   = document.getElementById('Nombre').value;
        var apellido = document.getElementById('Apellido').value;
        if (nombre.trim() === '' || apellido.trim() === '') {
            alert('Por favor, completa todos los campos.');
            return false;
        }
        return true;
    }
</script>

</body>
</html>  
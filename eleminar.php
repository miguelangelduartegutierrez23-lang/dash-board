<?php

    $id = $_GET['id'];

    // 1. Conectar a la base de datos
    include("conexion.php");
    include("registrar_actividad.php");

    // 2. Obtener datos completos del usuario ANTES de eliminarlo
    $Buscar    = "SELECT * FROM datos_de_usuarios WHERE id = '$id'";
    $Resultado = mysqli_query($conexion_servidor, $Buscar);
    $Fila      = mysqli_fetch_assoc($Resultado);

    if ($Fila) {
        $nombre_completo = $Fila['Nombre'] . ' ' . $Fila['Apellido'];

        // 3. Copiar a papelera_usuarios
        $id_original    = $Fila['id'];
        $Identificacion = mysqli_real_escape_string($conexion_servidor, $Fila['Identificación']);
        $Nombre         = mysqli_real_escape_string($conexion_servidor, $Fila['Nombre']);
        $Apellido       = mysqli_real_escape_string($conexion_servidor, $Fila['Apellido']);
        $Email          = mysqli_real_escape_string($conexion_servidor, $Fila['Email']);
        $Edad           = $Fila['Edad'];
        $Telefono       = mysqli_real_escape_string($conexion_servidor, $Fila['Telefono']);
        $Direccion      = mysqli_real_escape_string($conexion_servidor, $Fila['Dirección']);
        $Contrasena     = mysqli_real_escape_string($conexion_servidor, $Fila['Contraseña']);

        $Insertar_papelera = "INSERT INTO papelera_usuarios
            (`id_original`, `Identificación`, `Nombre`, `Apellido`, `Email`, `Edad`, `Telefono`, `Dirección`, `Contraseña`)
            VALUES
            ('$id_original', '$Identificacion', '$Nombre', '$Apellido', '$Email', '$Edad', '$Telefono', '$Direccion', '$Contrasena')";

        mysqli_query($conexion_servidor, $Insertar_papelera);

        // 4. Eliminar de datos_de_usuarios
        $Eliminar = "DELETE FROM datos_de_usuarios WHERE id = '$id'";
        $Resultado_eliminar = mysqli_query($conexion_servidor, $Eliminar);

        // 5. Registrar actividad
        if ($Resultado_eliminar) {
            registrar_actividad($conexion_servidor, 'ELIMINACIÓN', $nombre_completo);
        }

        // 6. Resetear AUTO_INCREMENT si la tabla quedó vacía
        $conteo = mysqli_fetch_assoc(mysqli_query($conexion_servidor, "SELECT COUNT(*) AS total FROM datos_de_usuarios"));
        if ((int)$conteo['total'] === 0) {
            mysqli_query($conexion_servidor, "ALTER TABLE datos_de_usuarios AUTO_INCREMENT = 1");
        }
    }

    // 7. Cerrar la Conexión
    mysqli_close($conexion_servidor);

    // 8. Redirigir al visualizador
    echo '<script>location.href="visualizador.php";</script>';

?> <?php include("proteger.php"); ?>
<!doctype html>
<html lang="es">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <script type="text/javascript" src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <title>Visualizar Usuarios — BASE USUARIOS</title>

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
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(13,110,253,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13,110,253,.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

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

        .sidebar-footer .info span { display: block; font-size: 13px; font-weight: 500; color: var(--text); }
        .sidebar-footer .info small { font-size: 11px; color: var(--text-muted); }

        .main {
            margin-left: 240px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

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

        .content { padding: 32px 28px; }

        .page-header {
            background: linear-gradient(135deg, rgba(13,110,253,.15) 0%, rgba(13,202,240,.08) 100%);
            border: 1px solid rgba(13,110,253,.25);
            border-radius: 16px;
            padding: 24px 32px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        .page-header-left { display: flex; align-items: center; gap: 16px; }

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

        .page-header p { color: var(--text-muted); font-size: 13px; }

        .page-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .btn-agregar {
            background: linear-gradient(135deg, var(--accent), #0a58ca);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 10px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .btn-agregar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13,110,253,.35);
            color: #fff;
        }

        /* ── BOTONES EXPORTAR ── */
        .btn-excel {
            background: rgba(25,135,84,.15);
            border: 1px solid rgba(25,135,84,.4);
            border-radius: 10px;
            color: #75b798;
            font-family: 'Rajdhani', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 10px 18px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .btn-excel:hover {
            background: rgba(25,135,84,.3);
            border-color: rgba(25,135,84,.7);
            color: #a0cfb4;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25,135,84,.2);
        }

        .btn-pdf {
            background: rgba(220,53,69,.15);
            border: 1px solid rgba(220,53,69,.4);
            border-radius: 10px;
            color: #ea868f;
            font-family: 'Rajdhani', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 10px 18px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .btn-pdf:hover {
            background: rgba(220,53,69,.3);
            border-color: rgba(220,53,69,.7);
            color: #f1aeb5;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220,53,69,.2);
        }

        .table-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            animation: fadeUp .5s ease both;
            animation-delay: .1s;
        }

        .dataTables_wrapper {
            padding: 20px 24px 24px;
            color: var(--text);
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: var(--bg3) !important;
            border: 1px solid var(--border) !important;
            border-radius: 8px !important;
            color: var(--text) !important;
            padding: 6px 10px !important;
        }

        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_info {
            color: var(--text-muted) !important;
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: var(--bg3) !important;
            border: 1px solid var(--border) !important;
            border-radius: 8px !important;
            color: var(--text-muted) !important;
            margin: 0 2px !important;
            padding: 5px 12px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(13,110,253,.2) !important;
            border-color: var(--accent) !important;
            color: var(--text) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #fff !important;
        }

        table.dataTable thead th {
            background: var(--bg3) !important;
            color: var(--text-muted) !important;
            border-bottom: 1px solid var(--border) !important;
            font-family: 'Rajdhani', sans-serif !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            letter-spacing: 1px !important;
            text-transform: uppercase !important;
            padding: 12px 14px !important;
        }

        table.dataTable tbody tr,
        table.dataTable tbody tr.odd,
        table.dataTable tbody tr.even {
            background: var(--bg2) !important;
            border-bottom: 1px solid var(--border) !important;
            transition: background .15s ease;
        }

        table.dataTable tbody tr:hover,
        table.dataTable tbody tr.odd:hover,
        table.dataTable tbody tr.even:hover {
            background: rgba(13,110,253,.1) !important;
        }

        table.dataTable tbody td,
        table.dataTable tbody tr.odd td,
        table.dataTable tbody tr.even td {
            background: transparent !important;
            color: var(--text) !important;
            font-size: 13px !important;
            padding: 11px 14px !important;
            border: none !important;
            border-bottom: 1px solid var(--border) !important;
            vertical-align: middle !important;
        }

        .table > :not(caption) > * > * {
            background-color: transparent !important;
            color: var(--text) !important;
            border-bottom-color: var(--border) !important;
        }

        .btn-eliminar {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            border-radius: 7px;
            color: #ea868f;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 12px;
            text-decoration: none;
            transition: all .2s ease;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-eliminar:hover {
            background: rgba(220,53,69,.25);
            border-color: rgba(220,53,69,.6);
            color: #f1aeb5;
        }

        .btn-editar {
            background: rgba(255,193,7,.12);
            border: 1px solid rgba(255,193,7,.3);
            border-radius: 7px;
            color: #ffd670;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 12px;
            text-decoration: none;
            transition: all .2s ease;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-editar:hover {
            background: rgba(255,193,7,.25);
            border-color: rgba(255,193,7,.6);
            color: #ffe499;
        }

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

        <a href="registrar.php">
            <i class="bi bi-person-plus-fill"></i>
            Registrar Usuario
        </a>

        <a href="visualizador.php" class="active">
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
        <h4><i class="bi bi-table me-2" style="color:var(--accent)"></i>Visualizar Usuarios</h4>
        <div class="badge-status">Sistema Activo</div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <?php
            include("conexion.php");
            $Seleccionar_Usuarios = "SELECT * FROM datos_de_usuarios ORDER BY id ASC";
            $Ejercutar_Consulta   = mysqli_query($conexion_servidor, $Seleccionar_Usuarios)
                                    or die("Error en la Consulta");
            $total = mysqli_num_rows($Ejercutar_Consulta);
        ?>

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div class="page-header-left">
                <div class="page-header-icon">
                    <i class="bi bi-table"></i>
                </div>
                <div>
                    <h2>Listado de Usuarios</h2>
                    <p>
                        <?php echo $total; ?> usuario<?php echo $total !== 1 ? 's' : ''; ?>
                        registrado<?php echo $total !== 1 ? 's' : ''; ?> en el sistema
                    </p>
                </div>
            </div>
            <div class="page-header-right">
                <!-- BOTÓN EXCEL -->
                <a href="exportar_excel.php" class="btn-excel">
                    <i class="bi bi-file-earmark-excel-fill"></i>
                    Exportar Excel
                </a>
                <!-- BOTÓN PDF -->
                <a href="exportar_pdf.php" class="btn-pdf" target="_blank">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    Exportar PDF
                </a>
                <!-- BOTÓN AGREGAR -->
                <a href="registrar.php" class="btn-agregar">
                    <i class="bi bi-person-plus-fill"></i>
                    Agregar Usuario
                </a>
            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="table-card">
            <table id="Tabla_lista_de_Usuarios" class="table" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Identificación</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Edad</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Contraseña</th>
                        <th>Eliminar</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($Resultado_Usuarios = mysqli_fetch_array($Ejercutar_Consulta)): ?>
                    <tr>
                        <td><?php echo $Resultado_Usuarios['id']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Identificación']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Nombre']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Apellido']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Email']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Edad']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Telefono']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Dirección']; ?></td>
                        <td><?php echo $Resultado_Usuarios['Contraseña']; ?></td>
                        <td>
                            <a href="eleminar.php?id=<?php echo $Resultado_Usuarios['id']; ?>" class="btn-eliminar">
                                <i class="bi bi-trash3-fill"></i> Eliminar
                            </a>
                        </td>
                        <td>
                            <a href="actualizacion.php?id=<?php echo $Resultado_Usuarios['id']; ?>" class="btn-editar">
                                <i class="bi bi-pencil-fill"></i> Editar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        $('#Tabla_lista_de_Usuarios').DataTable({
            language: {
                search:       "Buscar:",
                lengthMenu:   "Mostrar _MENU_ registros",
                info:         "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
                infoEmpty:    "Mostrando 0 registros",
                infoFiltered: "(filtrado de _MAX_ en total)",
                paginate: {
                    first:    "«",
                    last:     "»",
                    next:     "›",
                    previous: "‹"
                },
                zeroRecords: "No se encontraron usuarios"
            }
        });
    });
</script>

</body>
</html> 
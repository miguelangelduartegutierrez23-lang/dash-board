<?php include("proteger.php"); ?>
<!doctype html>
<html lang="es">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <title>Papelera — CRUD SYSTEM</title>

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

        /* SIDEBAR */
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
            overflow-y: auto;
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
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: var(--bg3);
            color: var(--text);
        }

        .sidebar-nav a.active { color: var(--accent2); }
        .sidebar-nav a i { font-size: 16px; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .info span { display: block; font-size: 13px; font-weight: 600; }
        .info small { font-size: 11px; color: var(--text-muted); }

        /* MAIN */
        .main-content {
            margin-left: 240px;
            padding: 32px;
            position: relative;
            z-index: 1;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .page-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 26px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title i { color: var(--accent2); }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* TABLA */
        .table-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            padding: 20px;
        }

        table.dataTable thead th {
            background: var(--bg3) !important;
            color: var(--text-muted) !important;
            border-bottom: 1px solid var(--border) !important;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
            padding: 12px 14px !important;
        }

        table.dataTable tbody td {
            background: var(--bg2) !important;
            color: var(--text) !important;
            border-bottom: 1px solid var(--border) !important;
            font-size: 13px;
            padding: 12px 14px !important;
            vertical-align: middle;
        }

        table.dataTable tbody tr:hover td {
            background: var(--bg3) !important;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            padding: 6px 10px;
        }

        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_info {
            color: var(--text-muted);
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-muted) !important;
            border-radius: 6px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #fff !important;
        }

        /* BOTONES */
        .btn-restaurar {
            background: rgba(13,110,253,.15);
            border: 1px solid rgba(13,110,253,.3);
            color: #6ea8fe;
            border-radius: 7px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all .2s ease;
        }

        .btn-restaurar:hover {
            background: rgba(13,110,253,.3);
            color: #9ec5fe;
        }

        .btn-borrar-def {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            color: #ea868f;
            border-radius: 7px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all .2s ease;
        }

        .btn-borrar-def:hover {
            background: rgba(220,53,69,.25);
            color: #f1aeb5;
        }

        .badge-papelera {
            background: rgba(220,53,69,.12);
            border: 1px solid rgba(220,53,69,.3);
            color: #ea868f;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 48px;
            display: block;
            margin-bottom: 16px;
            opacity: .3;
        }

        .empty-state p { font-size: 14px; }

        /* Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast-msg {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--text);
            box-shadow: 0 8px 32px rgba(0,0,0,.4);
            animation: slideIn .3s ease;
            min-width: 260px;
        }

        .toast-msg.success { border-left: 3px solid #198754; }
        .toast-msg.success i { color: #75b798; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

    </style>

</head>
<body>

<?php
// Mostrar toast si viene de una acción
$accion = $_GET['accion'] ?? '';
?>

<?php if ($accion === 'restaurado'): ?>
<div class="toast-container">
    <div class="toast-msg success">
        <i class="bi bi-check-circle-fill"></i>
        Usuario restaurado correctamente.
    </div>
</div>
<script>setTimeout(() => document.querySelector('.toast-msg')?.remove(), 3000);</script>
<?php endif; ?>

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

        <a href="actualizacion.php">
            <i class="bi bi-pencil-square"></i>
            Actualizar Usuario
        </a>

        <div class="nav-label">Sistema</div>

        <a href="conexion.php">
            <i class="bi bi-hdd-network-fill"></i>
            Verificar Conexión
        </a>

        <a href="papelera.php" class="active">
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
<main class="main-content">

    <div class="page-header">
        <div>
            <div class="page-title">
                <i class="bi bi-trash3-fill"></i>
                Papelera de Reciclaje
            </div>
            <div class="page-subtitle">Usuarios eliminados — puedes restaurarlos o eliminarlos definitivamente</div>
        </div>
        <?php
        include("conexion.php");
        $total_papelera = mysqli_num_rows(mysqli_query($conexion_servidor, "SELECT id FROM papelera_usuarios"));
        ?>
        <span class="badge-papelera">
            <i class="bi bi-trash3 me-1"></i>
            <?php echo $total_papelera; ?> en papelera
        </span>
    </div>

    <div class="table-card">
        <?php
        $Consulta  = "SELECT * FROM papelera_usuarios ORDER BY fecha_eliminado DESC";
        $Resultado = mysqli_query($conexion_servidor, $Consulta);
        $Total = mysqli_num_rows($Resultado);

        if ($Total > 0):
        ?>
        <table id="TablaPapelera" class="table" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Identificación</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Email</th>
                    <th>Edad</th>
                    <th>Teléfono</th>
                    <th>Fecha eliminado</th>
                    <th>Restaurar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($U = mysqli_fetch_assoc($Resultado)): ?>
                <tr>
                    <td><?php echo $U['id']; ?></td>
                    <td><?php echo htmlspecialchars($U['Identificación']); ?></td>
                    <td><?php echo htmlspecialchars($U['Nombre']); ?></td>
                    <td><?php echo htmlspecialchars($U['Apellido']); ?></td>
                    <td><?php echo htmlspecialchars($U['Email']); ?></td>
                    <td><?php echo $U['Edad']; ?></td>
                    <td><?php echo htmlspecialchars($U['Telefono']); ?></td>
                    <td><?php echo $U['fecha_eliminado'] ? date('d/m/Y H:i', strtotime($U['fecha_eliminado'])) : '—'; ?></td>
                    <td>
                        <a href="restaurar_usuario.php?id=<?php echo $U['id']; ?>"
                           class="btn-restaurar">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Restaurar
                        </a>
                    </td>
                    <td>
                        <a href="eliminar_definitivo.php?id=<?php echo $U['id']; ?>"
                           class="btn-borrar-def"
                           onclick="return confirm('¿Eliminar permanentemente? Esta acción NO se puede deshacer.')">
                            <i class="bi bi-x-lg"></i>
                            Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-trash3"></i>
            <p>La papelera está vacía.</p>
        </div>
        <?php endif; ?>
        <?php mysqli_close($conexion_servidor); ?>
    </div>

</main>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#TablaPapelera').DataTable({
            language: {
                search:       "Buscar:",
                lengthMenu:   "Mostrar _MENU_ registros",
                info:         "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
                infoEmpty:    "Sin registros",
                paginate: { first:"«", last:"»", next:"›", previous:"‹" },
                zeroRecords:  "No se encontraron usuarios"
            },
            order: [[7, 'desc']]
        });
    });
</script>

</body>
</html> 
<?php

    include("conexion.php");

    $Consulta  = "SELECT * FROM datos_de_usuarios ORDER BY id ASC";
    $Resultado = mysqli_query($conexion_servidor, $Consulta);
    $Total     = mysqli_num_rows($Resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Usuarios</title>
    <style>

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #1a1a2e;
            background: #fff;
        }

        .header {
            background: linear-gradient(135deg, #0d1117, #161b22);
            color: #fff;
            padding: 24px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .header-left h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .header-left p { font-size: 12px; color: #8b949e; }

        .header-right {
            text-align: right;
            font-size: 11px;
            color: #8b949e;
        }

        .header-right strong {
            display: block;
            font-size: 20px;
            color: #0dcaf0;
            font-weight: 700;
        }

        .container { padding: 0 32px 32px; }

        .meta {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
        }

        .meta-item {
            background: #f1f5f9;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 12px;
            color: #555;
        }

        .meta-item strong { display: block; font-size: 18px; color: #0d6efd; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        thead tr {
            background: #0d1117;
            color: #fff;
        }

        thead th {
            padding: 10px 10px;
            text-align: left;
            font-size: 11px;
            letter-spacing: .5px;
            text-transform: uppercase;
            font-weight: 600;
        }

        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:nth-child(odd)  { background: #fff; }

        tbody tr:hover { background: #e8f0fe; }

        tbody td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #1a1a2e;
            font-size: 12px;
        }

        .footer {
            margin-top: 28px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #8b949e;
        }

        .btn-print {
            display: block;
            margin: 20px auto;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 28px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: .5px;
        }

        .btn-back {
            display: block;
            margin: 0 auto 20px;
            background: #21262d;
            color: #e6edf3;
            border: none;
            border-radius: 8px;
            padding: 10px 28px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: .5px;
            text-decoration: none;
            text-align: center;
            width: fit-content;
        }

        @media print {
            .no-print { display: none !important; }
            body { font-size: 11px; }
        }

    </style>
</head>
<body>

    <!-- BOTONES (no se imprimen) -->
    <div class="no-print" style="display:flex; gap:10px; justify-content:center; padding:20px 0 0;">
        <button class="btn-print" onclick="window.print()">
            🖨️ Imprimir / Guardar PDF
        </button>
        <a href="visualizador.php" class="btn-back">
            ← Volver
        </a>
    </div>

    <!-- ENCABEZADO -->
    <div class="header">
        <div class="header-left">
            <h1>⚙ CRUD SYSTEM</h1>
            <p>Reporte de usuarios registrados</p>
        </div>
        <div class="header-right">
            <strong><?php echo $Total; ?></strong>
            usuarios en total
            <br>
            Generado: <?php echo date('d/m/Y H:i'); ?>
        </div>
    </div>

    <div class="container">

        <!-- META -->
        <div class="meta">
            <div class="meta-item">
                <strong><?php echo $Total; ?></strong>
                Total de usuarios
            </div>
            <div class="meta-item">
                <strong><?php echo date('d/m/Y'); ?></strong>
                Fecha del reporte
            </div>
            <div class="meta-item">
                <strong>crud</strong>
                Base de datos
            </div>
        </div>

        <!-- TABLA -->
        <table>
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
                </tr>
            </thead>
            <tbody>
                <?php while ($Fila = mysqli_fetch_assoc($Resultado)): ?>
                <tr>
                    <td><?php echo $Fila['id']; ?></td>
                    <td><?php echo $Fila['Identificación']; ?></td>
                    <td><?php echo $Fila['Nombre']; ?></td>
                    <td><?php echo $Fila['Apellido']; ?></td>
                    <td><?php echo $Fila['Email']; ?></td>
                    <td><?php echo $Fila['Edad']; ?></td>
                    <td><?php echo $Fila['Telefono']; ?></td>
                    <td><?php echo $Fila['Dirección']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- FOOTER -->
        <div class="footer">
            <span>CRUD SYSTEM — Sistema de Gestión de Usuarios</span>
            <span>Página generada el <?php echo date('d/m/Y \a \l\a\s H:i:s'); ?></span>
        </div>

    </div>

</body>
</html> 
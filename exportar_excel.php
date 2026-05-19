<?php

    include("conexion.php");

    $Consulta = "SELECT * FROM datos_de_usuarios ORDER BY id ASC";
    $Resultado = mysqli_query($conexion_servidor, $Consulta);

    // Headers para forzar descarga como Excel
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=usuarios_" . date('Y-m-d_H-i-s') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "\xEF\xBB\xBF"; // BOM para que Excel lea tildes correctamente

?>
<table border="1">
    <thead>
        <tr style="background-color:#0d6efd; color:#ffffff; font-weight:bold;">
            <th>ID</th>
            <th>Identificación</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Edad</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Contraseña</th>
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
            <td><?php echo $Fila['Contraseña']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody> 
</table>
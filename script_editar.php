<?php

    $id             = $_POST['id'];
    $Identificacion = $_POST['Identificacion'];
    $Nombre         = $_POST['Nombre'];
    $Apellido       = $_POST['Apellido'];
    $Email          = $_POST['Email'];
    $Edad           = $_POST['Edad'];
    $Telefono       = $_POST['Telefono'];
    $Direccion      = $_POST['Direccion'];
    $Contrasena     = $_POST['Contrasena'];

    // 1. Conectar a la base de datos
    include("conexion.php");
    include("registrar_actividad.php");

    // 2. Ejecutar la Consulta SQL
    $Editar_usuario = "UPDATE datos_de_usuarios SET
        `Identificación` = '$Identificacion',
        `Nombre`         = '$Nombre',
        `Apellido`       = '$Apellido',
        `Email`          = '$Email',
        `Edad`           = '$Edad',
        `Telefono`       = '$Telefono',
        `Dirección`      = '$Direccion',
        `Contraseña`     = '$Contrasena'
        WHERE id         = '$id'";

    $Resultado_Editar_usuario = mysqli_query($conexion_servidor, $Editar_usuario);

    // 3. Registrar actividad en historial
    if ($Resultado_Editar_usuario) {
        registrar_actividad($conexion_servidor, 'EDICIÓN', $Nombre . ' ' . $Apellido);
    }

    // 4. Cerrar la Conexión
    mysqli_close($conexion_servidor);

    // 5. Redirigir al visualizador
    echo '<script>location.href="visualizador.php";</script>';

?>
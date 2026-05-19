<?php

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
    $Consulta_usuario = "INSERT INTO datos_de_usuarios
        (`Identificación`, `Nombre`, `Apellido`, `Email`, `Edad`, `Telefono`, `Dirección`, `Contraseña`)
        VALUES
        ('$Identificacion', '$Nombre', '$Apellido', '$Email', '$Edad', '$Telefono', '$Direccion', '$Contrasena')";

    $Ejercutar_Consulta = mysqli_query($conexion_servidor, $Consulta_usuario);

    // 3. Registrar actividad en historial
    if ($Ejercutar_Consulta) {
        registrar_actividad($conexion_servidor, 'REGISTRO', $Nombre . ' ' . $Apellido);
    }

    // 4. Cerrar la Conexión
    mysqli_close($conexion_servidor);

    // 5. Redirigir al visualizador
    echo '<script>location.href="visualizador.php";</script>';

?>
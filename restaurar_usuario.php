<?php
ob_start();
include("proteger.php");
include("conexion.php");
include("registrar_actividad.php");

$id = $_GET['id'];

// 1. Obtener datos de la papelera
$Fila = mysqli_fetch_assoc(mysqli_query($conexion_servidor, "SELECT * FROM papelera_usuarios WHERE id = '$id'"));

if ($Fila) {
    $nombre_completo = $Fila['Nombre'] . ' ' . $Fila['Apellido'];
    $Identificacion  = mysqli_real_escape_string($conexion_servidor, $Fila['Identificación']);
    $Nombre          = mysqli_real_escape_string($conexion_servidor, $Fila['Nombre']);
    $Apellido        = mysqli_real_escape_string($conexion_servidor, $Fila['Apellido']);
    $Email           = mysqli_real_escape_string($conexion_servidor, $Fila['Email']);
    $Edad            = $Fila['Edad'];
    $Telefono        = mysqli_real_escape_string($conexion_servidor, $Fila['Telefono']);
    $Direccion       = mysqli_real_escape_string($conexion_servidor, $Fila['Dirección']);
    $Contrasena      = mysqli_real_escape_string($conexion_servidor, $Fila['Contraseña']);

    // 2. Reinsertar en datos_de_usuarios
    $Restaurar = "INSERT INTO datos_de_usuarios
        (`Identificación`, `Nombre`, `Apellido`, `Email`, `Edad`, `Telefono`, `Dirección`, `Contraseña`)
        VALUES
        ('$Identificacion', '$Nombre', '$Apellido', '$Email', '$Edad', '$Telefono', '$Direccion', '$Contrasena')";

    $Resultado = mysqli_query($conexion_servidor, $Restaurar);

    if ($Resultado) {
        // 3. Eliminar de papelera
        mysqli_query($conexion_servidor, "DELETE FROM papelera_usuarios WHERE id = '$id'");

        // 4. Registrar actividad
        registrar_actividad($conexion_servidor, 'REGISTRO', $nombre_completo . ' (restaurado)');
    }
}

mysqli_close($conexion_servidor);
ob_end_clean();
header("Location: papelera.php?accion=restaurado");
exit;
?>
<?php

    ob_start();
    include("proteger.php");
    include("conexion.php");

    $Limpiar = "DELETE FROM historial_actividad";
    mysqli_query($conexion_servidor, $Limpiar);

    mysqli_close($conexion_servidor);
    ob_end_clean();

    header("Location: index.php");
    exit;

?>
<?php
ob_start();
include("proteger.php");
include("conexion.php");

$id = $_GET['id'];

// Eliminar permanentemente de la papelera
mysqli_query($conexion_servidor, "DELETE FROM papelera_usuarios WHERE id = '$id'");

mysqli_close($conexion_servidor);
ob_end_clean();
header("Location: papelera.php");
exit;
?>  
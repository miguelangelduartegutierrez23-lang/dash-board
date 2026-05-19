<?php
/**
 * registrar_actividad.php
 * Función reutilizable — incluir en script_registrar_usuario.php,
 * script_editar.php y eleminar.php para registrar cada acción.
 *
 * Uso:
 *   include("registrar_actividad.php");
 *   registrar_actividad($conexion_servidor, 'REGISTRO', 'Juan Pérez');
 *
 * Tipos de acción: REGISTRO | EDICIÓN | ELIMINACIÓN
 */

function registrar_actividad($conexion, $accion, $nombre_usuario) {
    $accion         = mysqli_real_escape_string($conexion, $accion);
    $nombre_usuario = mysqli_real_escape_string($conexion, $nombre_usuario);

    $detalle = match($accion) {
        'REGISTRO'    => "Usuario \"$nombre_usuario\" registrado",
        'EDICIÓN'     => "Usuario \"$nombre_usuario\" editado",
        'ELIMINACIÓN' => "Usuario \"$nombre_usuario\" eliminado",
        default       => $accion . ": " . $nombre_usuario
    };

    $sql = "INSERT INTO historial_actividad (accion, detalle)
            VALUES ('$accion', '$detalle')";

    mysqli_query($conexion, $sql);
}
?>
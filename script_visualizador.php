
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

    // 2. Ejecutar la Consulta SQL
    $Consulta_usuario = "INSERT INTO datos_de_usuarios
        (`Identificación`, `Nombre`, `Apellido`, `Email`, `Edad`, `Telefono`, `Dirección`, `Contraseña`)
        VALUES
        ('$Identificacion', '$Nombre', '$Apellido', '$Email', '$Edad', '$Telefono', '$Direccion', '$Contrasena')";

    $Ejercutar_Consulta = mysqli_query($conexion_servidor, $Consulta_usuario);

    // 3. Verificar si se insertó correctamente
    if ($Ejercutar_Consulta) {
        echo "<h3 style='color:green'>✅ Registro insertado correctamente.</h3>";
        echo "<p>Filas afectadas: " . mysqli_affected_rows($conexion_servidor) . "</p>";
    } else {
        echo "<h3 style='color:red'>❌ Error al insertar:</h3>";
        echo "<p>" . mysqli_error($conexion_servidor) . "</p>";
        echo "<p><strong>Consulta ejecutada:</strong> " . $Consulta_usuario . "</p>";
    }

    // 4. Cerrar la Conexión
    mysqli_close($conexion_servidor);

    // 5. Redirigir al visualizador (descomenta cuando funcione)
    // echo '<script>location.href="visualizador.php";</script>';

?> 
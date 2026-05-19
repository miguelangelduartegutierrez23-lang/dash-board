<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
    crossorigin="anonymous">

    <title>BASE USUARIOS</title>

</head>

<body>

<div class="row bg-success p-3">
    <p class="text-center fs-1 fw-bold text-dark">
        BASE USUARIOS
    </p>
</div>

<div class="container">

    <h1></h1>

    <br>

    <h2 class="text-center bg-info fw-bold">
        EDITAR USUARIO
    </h2>

    <br>

    <?php  

    $Codigo = $_GET['Codigo'];

    //1. Conectar a la base de datos
    include("conexion_base_datos.php");

    //2. Ejecutar la consulta SQL
    $Editar_usuario = "SELECT * FROM usuario WHERE Codigo='$Codigo'";

    $Resultado_Editar_usuario = mysqli_query($Conexion_Servidor, $Editar_usuario);

    $Fila = mysqli_fetch_array($Resultado_Editar_usuario);

    //3. Cerrar la Conexión
    mysqli_close($Conexion_Servidor);      

    ?>

    <form class="row g-3 bg-light" 
    action="script_editar_usuario.php" 
    method="POST" 
    onsubmit="return validarFormulario();">

        <div class="col-md-2">
            <label for="Codigo_usuarios" class="form-label">
                Codigo
            </label>

            <input type="text" 
            class="form-control" 
            id="Codigo_usuarios" 
            name="Codigo_usuarios" 
            value="<?php echo $Codigo; ?>" 
            readonly>
        </div>

        <div>
            <br>
        </div>

        <div class="col-md-6">
            <label for="Nombre_usuarios" class="form-label">
                Nombre
            </label>

            <input type="text" 
            class="form-control" 
            id="Nombre_usuarios" 
            name="Nombre_usuarios" 
            value="<?php echo $Fila['Nombre']; ?>">
        </div>

        <div class="col-md-6">
            <label for="Apellido_usuarios" class="form-label">
                Apellido
            </label>

            <input type="text" 
            class="form-control" 
            id="Apellido_usuarios" 
            name="Apellido_usuarios" 
            value="<?php echo $Fila['Apellido']; ?>">
        </div>

        <div class="col-md-6">
            <label for="Email_usuarios" class="form-label">
                Email
            </label>

            <input type="email" 
            class="form-control" 
            id="Email_usuarios" 
            name="Email_usuarios" 
            value="<?php echo $Fila['Email']; ?>">
        </div>

        <div class="col-md-2">
            <label for="Edad_usuarios" class="form-label">
                Edad
            </label>

            <input type="number" 
            class="form-control" 
            id="Edad_usuarios" 
            name="Edad_usuarios" 
            value="<?php echo $Fila['Edad']; ?>">
        </div>

        <div class="col-md-4">
            <label for="Telefono_usuarios" class="form-label">
                Telefono
            </label>

            <input type="text" 
            class="form-control" 
            id="Telefono_usuarios" 
            name="Telefono_usuarios" 
            value="<?php echo $Fila['Telefono']; ?>">
        </div>

        <div class="col-12 d-grid gap-2">

            <button type="submit" class="btn btn-success col-2 mx-auto">
                Editar
            </button>

            <a class="col-1"></a>

            <a href="index.php" type="button" class="btn btn-warning col-2 mx-auto">
                Inicio
            </a>

        </div>

    </form>

</div>

<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" 
crossorigin="anonymous"></script>

<script>

var cambiosRealizados = false;

document.getElementById('Nombre_usuarios').addEventListener('input', function() {
    cambiosRealizados = true;
});

document.getElementById('Apellido_usuarios').addEventListener('input', function() {
    cambiosRealizados = true;
});

function validarFormulario() {

    var nombre = document.getElementById('Nombre_usuarios').value;

    var apellido = document.getElementById('Apellido_usuarios').value;

    if (nombre.trim() === '' || apellido.trim() === '') {

        alert('Por favor, completa todos los campos.');

        return false;
    }

    if (!cambiosRealizados) {

        return confirm('No se han realizado cambios. ¿Deseas continuar?');
    }

    return true;
}

</script>

</body>
</html> 
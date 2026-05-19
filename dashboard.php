<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla - Plantilla</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">

<div class="container">

    <h4 class="mb-4">
        <!-- ✏️ CAMBIAR: Título de la tabla -->
        Tabla [Nombre del módulo]
    </h4>

    <table class="table table-hover table-bordered">

        <thead class="table-dark">
            <tr>
                <!-- ✏️ CAMBIAR: Encabezados de columnas -->
                <th>ID</th>
                <th>Columna 1</th>
                <th>Columna 2</th>
                <th>Columna 3</th>
                <th>Columna 4</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>

        <tbody>

        <?php

        // ✏️ CAMBIAR: Reemplaza $Resultado con tu variable de resultado de consulta
        // Ejemplo de consulta:
        // $Resultado = mysqli_query($Conexion, "SELECT * FROM nombre_tabla");

        while($Fila = mysqli_fetch_array($Resultado)){

            echo "<tr>";

            // ✏️ CAMBIAR: Reemplaza los campos con los de tu tabla en la base de datos
            echo "<td>".$Fila['id']."</td>";
            echo "<td>".$Fila['campo1']."</td>";
            echo "<td>".$Fila['campo2']."</td>";
            echo "<td>".$Fila['campo3']."</td>";
            echo "<td>".$Fila['campo4']."</td>";

            // ✏️ CAMBIAR: Reemplaza 'actualizar.php' con tu archivo de edición
            echo "<td>
                <a href='actualizar.php?id=".$Fila['id']."'
                class='btn btn-warning btn-sm'>
                    Editar
                </a>
            </td>";

            // ✏️ CAMBIAR: Reemplaza 'eliminar.php' con tu archivo de eliminación
            echo "<td>
                <a href='eliminar.php?id=".$Fila['id']."'
                class='btn btn-danger btn-sm'
                onclick=\"return confirm('¿Seguro que deseas eliminar este registro?')\">
                    Eliminar
                </a>
            </td>";

            echo "</tr>";
        }

        ?>

        </tbody> 

    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
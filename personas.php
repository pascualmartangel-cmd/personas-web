
<?php
$host = "mysql-mtzangel.alwaysdata.net";
$usuario = "mtzangel";
$contrasena = "angelito-11";
$base_datos = "mtzangel_colegio";

$conexion = mysqli_connect($host, $usuario, $contrasena, $base_datos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Consulta para obtener los datos de la tabla personas
$sql = "SELECT id, nombre, apellido, correo, telefono, fecha_nacimiento, ciudad, creado_en FROM personas";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Personas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Listado de Personas</h1>
    <?php if(mysqli_num_rows($resultado) > 0): ?>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha Nacimiento</th>
                <th>Ciudad</th>
                <th>Creado En</th>
            </tr>
        </thead>
        <tbody>
            <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= $fila['nombre'] ?></td>
                <td><?= $fila['apellido'] ?></td>
                <td><?= $fila['correo'] ?></td>
                <td><?= $fila['telefono'] ?></td>
                <td><?= $fila['fecha_nacimiento'] ?></td>
                <td><?= $fila['ciudad'] ?></td>
                <td><?= $fila['creado_en'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="alert alert-warning">No hay registros en la tabla.</p>
    <?php endif; ?>
</div>
<script src="https://cdn
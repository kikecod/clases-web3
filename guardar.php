<?php

include 'db.php';

if(isset($_POST['crear'])){
    $ru = $_POST['ru'];
    $ci = $_POST['ci'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $carrera = $_POST['carrera'];

    $sql = ("INSERT INTO estudiante (RU, ci, nombre, apellido, telefono, direccion, carrera) VALUES ('$ru', '$ci', '$nombre', '$apellido', '$telefono', '$direccion', '$carrera')");

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Crea un nuevo estudiante</h2>
        <form action="" method="POST">
            <label for="">RU:</label>
            <input type="text" name="ru"><br>
            <label for="">CI:</label>
            <input type="number" name="ci"><br>
            <label for="">Nombre:</label>
            <input type="text" name="nombre"><br>
            <label for="">Apellido:</label>
            <input type="text" name="apellido"><br>
            <label for="">Telefono:</label>
            <input type="number" name="telefono"><br>
            <label for="">Direccion:</label>
            <input type="text" name="direccion"><br>
            <label for="">Carrera:</label>
            <input type="text" name="carrera"><br>

            <button type="submit" name="crear">Guardar</button>
        </form>
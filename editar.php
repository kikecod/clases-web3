<?php
include 'db.php';
include 'obtener.php';

if(isset($_POST['actualizar'])){
    $ru = $_POST['ru'];
    $ci = $_POST['ci'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $carrera = $_POST['carrera'];

    $sql = ("UPDATE `estudiante` SET `ci`='$ci',`nombre`='$nombre',`apellido`='$apellido',`telefono`='$telefono',`direccion`='$direccion',`carrera`='$carrera' WHERE RU ='$ru'");

    $conn->query($sql);

    header("Location: index.php");
}

?>

<h2>Edita al estudiante <?php echo $estudiante['nombre'];?></h2>
        <form action="" method="POST">
            <label for="">RU:</label>
            <input type="text" name="ru" value="<?php echo $estudiante['RU'];?>"><br>
            <label for="">CI:</label >
            <input type="number" name="ci" value="<?php echo $estudiante['ci'];?>"><br>
            <label for="">Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $estudiante['nombre'];?>"><br>
            <label for="">Apellido:</label>
            <input type="text" name="apellido" value="<?php echo $estudiante['apellido'];?>"><br>
            <label for="">Telefono:</label>
            <input type="number" name="telefono" value="<?php echo $estudiante['telefono'];?>"><br>
            <label for="">Direccion:</label>
            <input type="text" name="direccion" value="<?php echo $estudiante['direccion'];?>"><br>
            <label for="">Carrera:</label>
            <input type="text" name="carrera" value="<?php echo $estudiante['carrera'];?>"><br>

            <button type="submit" name="actualizar">Guardar</button>
        </form>
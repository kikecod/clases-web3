<?php
include 'db.php';
if(isset($_GET['idEliminar'])){
    $id = $_GET['idEliminar'];

    $sql = ("DELETE FROM estudiante WHERE RU = '$id'");

    $conn->query($sql);
    header("Location: index.php");
}

?>
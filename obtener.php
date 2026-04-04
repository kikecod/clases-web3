<?php
include 'db.php';
if(isset($_GET['idEditar'])){
    $ru = $_GET['idEditar'];

    $sql = ("SELECT * FROM `estudiante` WHERE ru = $ru;");

    $resultado = $conn->query($sql);

    $estudiante = $resultado->fetch_assoc();
}
?>
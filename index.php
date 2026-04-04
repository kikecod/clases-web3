<?php

include 'db.php';


?>

<html>
    <head>
        <title>SSA-Informatica</title>
    </head>
    <body>
        

        <h3>
            <a href="guardar.php">CREA UN NUEVO ESTUDIANTE</a>
        </h3>
        
        <h2>ESTUDIANTES</h2>
        <h3>Bienvenidos al SSA, estos son los estudiantes de informatica</h3>
        <div class="position-relative">
        <table border="1">
            <thead>
                <tr>
                    <th>RU</th>
                    <th>CI</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Telefono</th>
                    <th>Direccion</th>
                    <th>Carrera</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $resultado = $conn->query("SELECT * FROM estudiante");
                while($fila = $resultado->fetch_assoc()){ ?>
                    <tr>
                        <td><?php echo $fila ['RU']; ?></td>
                        <td><?php echo $fila ['ci']; ?></td>
                        <td><?php echo $fila ['nombre']; ?></td>
                        <td><?php echo $fila ['apellido']; ?></td>
                        <td><?php echo $fila ['telefono']; ?></td>
                        <td><?php echo $fila ['direccion']; ?></td>
                        <td><?php echo $fila ['carrera']; ?></td>
                        <td>
                            <a href="editar.php?idEditar=<?php echo $fila['RU'];?>" class="btn btn-primary">Editar</a>
                            <a href="eliminar.php?idEliminar=<?php echo $fila['RU'];?> " class="btn btn-danger">Eliminar</a>
                           
                        </td>
                    </tr>
                <?php } ?>
                
            </tbody>
        </table>
        </div>
    
    </body>

</html>

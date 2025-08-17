<?php

include("conexion.php");


$id = $_GET['id'];

$sql = "SELECT * FROM docente WHERE ID = '$id'";
$query = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>INFORMACIÓN DOCENTE</title>
</head>
<body class="bg-light">
<div class="container mt-5">

    <!-- Formulario -->
    <div class="card mb-4">
        <div class="card-header">
            <h4>ACTUALIZAR INFORMACIÓN</h4>
           </div>
          <div class="card-body">
            <form action="edit_admin.php" method="post" class="row g-3">
            <input type = "hidden" name = "ID" value ="<?=$row['ID']?>"/>
                 
                <div class="col-md-3">
                    <input type="text" name = "nombre" class="form-control" placeholder="nombre"value ="<?=$row['nombre']?>">
                </div>
                 <div class="col-md-3">
                    <input type="text" name = "apellido" class="form-control" placeholder="apellido"value ="<?=$row['apellido']?>">
                </div>
                 <div class="col-md-3">
                    <input type="text" name = "email" class="form-control" placeholder="email"value ="<?=$row['email']?>">
                </div>
                 <div class="col-md-3">
                    <input type="text" name = "telefono" class="form-control" placeholder="telefono"value ="<?=$row['telefono']?>">
                </div>
                 <div class="col-md-3">
                    <input type="text" name = "curso" class="form-control" placeholder="curso"value ="<?=$row['curso']?>">
                </div>
                <div class="col-6">
                    <input type="submit" value="ACTUALIZAR" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>
</body>
 </html>
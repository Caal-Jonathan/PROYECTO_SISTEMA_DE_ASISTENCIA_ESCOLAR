<?php 

include("conexion.php");


$id = null;
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$email=$_POST['email'];
$telefono=$_POST['telefono'];
$curso=$_POST['curso'];

$sql = "INSERT INTO docente VALUES ('$id','$nombre','$apellido','$email','$telefono','$curso')";
$query = mysqli_query($conn,$sql);

if($query){
    header("location: crud_admin.php");
}

?>
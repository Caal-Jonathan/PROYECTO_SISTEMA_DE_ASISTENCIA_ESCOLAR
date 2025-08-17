<?php 

include("conexion.php");

$id = $_POST['ID'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$curso = $_POST['curso'];

$sql = "UPDATE docente SET nombre = '$nombre', apellido = '$apellido', email = '$email', 
telefono = '$telefono',curso = '$curso' WHERE id = '$id'";
$query = mysqli_query($conn,$sql);

if($query){
    header("location: crud_admin.php");
}

?>
<?php 

include("conexion.php");


$id = $_POST['ID'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$grado = $_POST['grado'];
$seccion = $_POST['sección'];
$asistencia = $_POST['asistencia'];

$sql = "UPDATE estudiante SET nombre = '$nombre', apellido = '$apellido', email = '$email', 
grado = '$grado', sección = '$seccion', asistencia = '$asistencia' WHERE id = '$id'";
$query = mysqli_query($conn,$sql);

if($query){
    header("location: crud_estudiante.php");
}

?>
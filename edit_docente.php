<?php 

include("conexion.php");


$id = $_POST['ID'];
$asistencia = $_POST['asistencia'];

$sql = "UPDATE estudiante SET asistencia = '$asistencia' WHERE id = '$id'";
$query = mysqli_query($conn,$sql);

if($query){
    header("location: crud_docente.php");
}

?>
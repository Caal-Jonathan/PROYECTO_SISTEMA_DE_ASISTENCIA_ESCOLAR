<?php  
include("conexion.php");


$id = $_GET['id'];

$sql = "DELETE FROM estudiante WHERE id='$id' ";

$elim = mysqli_query($conn, $sql);

if($elim){
    header("location: crud_estudiante.php");
}


?>
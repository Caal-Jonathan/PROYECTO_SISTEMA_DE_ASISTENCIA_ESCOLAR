<?php

include("conexion.php");


$id = $_GET['id'];

$sql = "SELECT ID, asistencia FROM estudiante WHERE ID = '$id'";
$query = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ASISTENCIA - Docente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background: url('IMAGES/fondo.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    header {
        background: rgba(46, 125, 50, 0.9);
    }

    .card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        margin-top: 30px;
        animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-primary {
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #1b5e20;
        transform: scale(1.05);
        color: #fff;
    }

    footer {
        background: rgba(46, 125, 50, 0.9);
        color: #fff;
        text-align: center;
        padding: 15px 0;
        margin-top: auto;
    }
</style>
</head>
<body>

<header class="text-white shadow-sm">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="IMAGES/elpino-logo.png" alt="Logo Colegio" width="80" height="80" class="me-3 rounded-circle border border-light">
            <h2 class="m-0">ACTUALIZAR ASISTENCIA</h2>
        </div>
        <nav>
            <a href="crud_docente.php" class="btn btn-outline-light me-2">
                <i class="bi bi-house-door"></i> INICIO
            </a>
        </nav>
    </div>
</header>

<div class="container mt-5 mb-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="bi bi-person-check-fill"></i> ASISTENCIA DEL ESTUDIANTE</h4>
        </div>
        <div class="card-body">
            <form action="edit_docente.php" method="post" class="row g-3">
                <input type="hidden" name="ID" value="<?=$row['ID']?>"/>
                
                <div class="col-md-6">
                    <label class="form-label">Asistencia</label>
                    <select name="asistencia" class="form-select" required>
                        <option value="<?=$row['asistencia']?>" selected><?=$row['asistencia']?></option>
                        <option value="PRESENTE">PRESENTE</option>
                        <option value="AUSENTE">AUSENTE</option>
                        <option value="EXCUSA">EXCUSA</option>
                    </select>
                </div>
                <div class="col-6">
                    <input type="submit" value="ACTUALIZAR" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>
</div>

<footer>
    &copy; TODOS LOS DERECHOS RESERVADOS: COLEGIO EL PINO / <?= date("d-m-Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
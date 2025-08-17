<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ESTUDIANTES - Docente</title>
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

    .btn-warning, .btn-success {
        transition: all 0.3s ease;
    }

    .btn-warning:hover {
        background-color: #1b5e20;
        transform: scale(1.05);
        color: #fff;
    }

    .btn-success:hover {
        background-color: #2e7d32;
        transform: scale(1.05);
        color: #fff;
    }

    .table thead {
        background-color: #2e7d32;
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
            <h2 class="m-0">CUADRO DE ASISTENCIA</h2>
        </div>
        <nav>
            <a href="interfaz_docente.php" class="btn btn-outline-light me-2">
                <i class="bi bi-house-door"></i> INICIO
            </a>
        </nav>
    </div>
</header>

<div class="container mt-5 mb-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="bi bi-person-badge-fill"></i> LISTADO DE ESTUDIANTES</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0 text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>APELLIDO</th>
                        <th>EMAIL</th>
                        <th>GRADO</th>
                        <th>SECCIÓN</th>
                        <th>ASISTENCIA</th>
                        <th colspan="2">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    include("conexion.php");
                    $sql = "SELECT * FROM estudiante";
                    $query = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <td><?= $row['ID'] ?></td>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['apellido'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['grado'] ?></td>
                        <td><?= $row['sección'] ?></td>
                        <td>
                            <?php if($row['asistencia'] == "PRESENTE"): ?>
                                <span class="badge bg-warning text-dark"><?= $row['asistencia'] ?></span>
                            <?php elseif($row['asistencia'] == "AUSENTE"): ?>
                                <span class="badge bg-danger"><?= $row['asistencia'] ?></span>
                            <?php elseif($row['asistencia'] == "EXCUSA"): ?>
                                <span class="badge bg-secondary"><?= $row['asistencia'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="update_docente.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> ACTUALIZAR
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer>
    &copy; TODOS LOS DERECHOS RESERVADOS: COLEGIO EL PINO / <?= date("d-m-Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

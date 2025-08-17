<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOCENTE - Colegio Los Pinos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('IMAGES/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            margin-top: 50px;
            animation: fadeIn 0.8s ease;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-action {
            transition: all 0.3s ease;
            margin: 10px;
            min-width: 200px;
        }

        .btn-action:hover {
            transform: scale(1.05);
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
                <h2 class="m-0">PANEL DOCENTE</h2>
            </div>
        </div>
    </header>

    <div class="container d-flex justify-content-center align-items-center flex-grow-1">
        <div class="card p-5">
            <h3 class="mb-4">DOCENTE</h3>
            <form action="crud_docente.php" method="post">
                <button type="submit" class="btn btn-success btn-action">
                    <i class="bi bi-people-fill"></i> ESTUDIANTES
                </button>
            </form>
            <form action="login.php" method="post">
                <button type="submit" class="btn btn-danger btn-action">
                    <i class="bi bi-box-arrow-right"></i> SALIR
                </button>
            </form>
        </div>
    </div>

    <footer>
        &copy; TODOS LOS DERECHOS RESERVADOS: COLEGIO EL PINO / <?= date("d-m-Y") ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
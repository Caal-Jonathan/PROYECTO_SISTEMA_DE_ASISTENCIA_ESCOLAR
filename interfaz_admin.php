<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Colegio Los Pinos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Fondo bosque */
        body {
            height: 100vh;
            background: url('IMAGES/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Contenedor de la tarjeta */
        .admin-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
            text-align: center;
            animation: scaleIn 0.6s ease;
        }

        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .admin-card h2 {
            color: #2e7d32;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .logo {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            border-radius: 50%;
            border: 3px solid #2e7d32;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            animation: logoBounce 1s ease;
        }

        @keyframes logoBounce {
            0% { transform: translateY(-20px); opacity: 0; }
            50% { transform: translateY(5px); opacity: 1; }
            100% { transform: translateY(0); }
        }

        .btn-admin {
            background-color: #2e7d32;
            color: #fff;
            font-weight: bold;
            border-radius: 12px;
            padding: 15px;
            margin: 10px 0;
            transition: all 0.3s ease;
        }

        .btn-admin:hover {
            background-color: #1b5e20;
            transform: scale(1.05);
        }

        header {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="admin-card">
        <img src="IMAGES/elpino-logo.png" alt="Logo Colegio" class="logo">
        <h2>ADMINISTRADOR</h2>

        <form action="crud_admin.php" method="post">
            <button type="submit" class="btn btn-admin w-100"><i class="bi bi-person-badge-fill me-2"></i> DOCENTES</button>
        </form>

        <form action="crud_estudiante.php" method="post">
            <button type="submit" class="btn btn-admin w-100"><i class="bi bi-people-fill me-2"></i> ESTUDIANTES</button>
        </form>

        <form action="login.php" method="post">
            <button type="submit" class="btn btn-admin w-100"><i class="bi bi-box-arrow-left me-2"></i> EXIT</button>
        </form>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
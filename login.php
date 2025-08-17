<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Colegio Los Pinos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Fondo con imagen de bosque */
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('IMAGES/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            animation: fadeIn 1s ease-in-out;
        }

        /* Animación de fadeIn */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Tarjeta del formulario */
        .login-card {
            background: rgba(255, 255, 255, 0.95); /* Fondo blanco semi-transparente */
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: scaleIn 0.6s ease;
        }

        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .login-card h2 {
            color: #2e7d32; /* Verde pino */
            margin-bottom: 30px;
            font-weight: bold;
        }

        /* Inputs con iconos */
        .form-control {
            padding-left: 2.5rem;
        }

        .input-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #2e7d32;
        }

        .btn-login {
            background-color: #2e7d32; /* Verde pino */
            color: #fff;
            font-weight: bold;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #1b5e20;
            transform: scale(1.05);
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

        .position-relative {
            position: relative;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="IMAGES/elpino-logo.png" alt="Logo Colegio" class="logo">
        <h2>INICIAR SESIÓN</h2>
        <form action="validar.php" method="POST">
            <div class="mb-3 position-relative">
                <i class="bi bi-person-fill input-icon"></i>
                <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
            </div>
            <div class="mb-4 position-relative">
                <i class="bi bi-key-fill input-icon"></i>
                <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-login btn-lg">INGRESAR</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
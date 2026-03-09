<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Portal Académico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #001f3f 0%, #0056b3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .brand-color {
            color: #0056b3;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            background-color: #f8f9fc;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
            border-color: #0056b3;
            background-color: #ffffff;
        }
        .btn-custom {
            background: linear-gradient(to right, #0056b3, #007bff);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: background 0.3s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(to right, #004494, #0056b3);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
        .badge-system {
            background-color: #e6f2ff;
            color: #0056b3;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

<main class="form-signin w-100 m-auto d-flex justify-content-center">
    <div class="login-card text-center">
        
        <span class="badge-system">v2.0.0</span>
        <h2 class="brand-color mb-1">Sistema de Reservas</h2>
        <p class="text-muted mb-4 small">Gestión Inteligente de Ambientes</p>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger" style="border-radius: 10px; font-size: 0.9rem;" role="alert">
                Credenciales incorrectas. Intente de nuevo.
            </div>
        <?php endif; ?>

        <form action="../../controllers/AuthController.php" method="POST" class="text-start">
            <div class="mb-3">
                <label for="correo" class="form-label text-secondary fw-semibold small mb-1">CORREO INSTITUCIONAL</label>
                <input type="email" class="form-control" id="correo" name="correo" placeholder="ejemplo@institucion.edu" required>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label text-secondary fw-semibold small mb-1">CONTRASEÑA</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button class="w-100 btn btn-primary btn-custom text-white" type="submit">Ingresar al Sistema</button>
        </form>
    </div>
</main>

</body>
</html>
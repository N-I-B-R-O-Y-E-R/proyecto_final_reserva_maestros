<?php
session_start();
if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'docente') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Académico UDS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f4f7fe; 
            color: #2b3674; 
        }
        
        .navbar {
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 12px 0;
        }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; font-size: 1.4rem; }
        .nav-link { font-weight: 500; opacity: 0.8; transition: opacity 0.3s; }
        .nav-link:hover, .nav-link.active { opacity: 1; color: #fff !important; }
        
        .card-custom { 
            border-radius: 16px; 
            border: none; 
            background: #ffffff;
            box-shadow: 0 10px 30px 0 rgba(82, 63, 105, 0.05); 
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .card-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px 0 rgba(82, 63, 105, 0.1);
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid #e9edf7 !important;
            padding-top: 20px;
        }
        
 
        .table-responsive .table { margin-bottom: 0; }
        .table-responsive .table th {
            font-weight: 600;
            color: #a3aed1;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e9edf7;
            padding: 15px;
            background-color: #f8f9fa;
        }
        .table-responsive .table td {
            vertical-align: middle;
            color: #2b3674;
            padding: 15px;
            border-bottom: 1px solid #f4f7fe;
        }
        
        .badge { padding: 7px 12px; border-radius: 8px; font-weight: 500; letter-spacing: 0.3px; }
        .btn { border-radius: 8px; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
        .btn-primary { background-color: #4318FF; border-color: #4318FF; }
        .btn-primary:hover { background-color: #3311db; box-shadow: 0 5px 15px rgba(67, 24, 255, 0.3); }
        .btn-danger { background-color: #e3342f; }
        .form-control, .form-select {
            border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 15px; color: #2b3674; font-size: 0.9rem; background-color: #f8f9fc;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(67, 24, 255, 0.1); border-color: #4318FF; background-color: #ffffff;
        }

        .fc { font-family: 'Poppins', sans-serif; }
        .fc .fc-toolbar-title { font-weight: 700; color: #2b3674; font-size: 1.3rem !important; }
        .fc .fc-button-primary {
            background-color: #4318FF !important; border: none !important; border-radius: 8px !important;
            text-transform: capitalize; font-weight: 500; padding: 8px 15px !important; box-shadow: none !important;
        }
        .fc .fc-button-primary:hover { background-color: #3311db !important; }
        .fc .fc-button-primary:not(:disabled).fc-button-active { background-color: #2b3674 !important; }
        .fc-theme-standard td, .fc-theme-standard th { border-color: #e9edf7 !important; }
        .fc .fc-col-header-cell-cushion { color: #2b3674; font-weight: 600; padding: 10px 0; text-decoration: none; }
        .fc-timegrid-slot-label-cushion { font-size: 0.8rem; color: #a3aed1; }
        .fc-event { border: none !important; border-radius: 4px !important; padding: 2px 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .fc-event-main { font-weight: 500; font-size: 0.8rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 Portal Académico</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Mis Reservas</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="profile.php">Mi Perfil</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3 fw-medium">Prof. <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                <a href="../auth/logout.php" class="btn btn-light btn-sm fw-bold text-primary">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</nav>

<div class="container px-4 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header bg-white text-center pt-4 pb-0 border-0">
                    <h4 class="text-primary fw-bold">Seguridad de la Cuenta</h4>
                    <p class="text-muted small">Actualice su contraseña periódicamente.</p>
                </div>
                <div class="card-body p-4">
                    <form action="../../controllers/ProfileController.php" method="POST">
                        <input type="hidden" name="action" value="cambiar_password">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">CONTRASEÑA ACTUAL</label>
                            <input type="password" class="form-control" name="password_actual" required>
                        </div>
                        
                        <hr class="my-4 text-muted">

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">NUEVA CONTRASEÑA</label>
                            <input type="password" class="form-control" name="nuevo_password" required minlength="6">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small">CONFIRMAR NUEVA CONTRASEÑA</label>
                            <input type="password" class="form-control" name="confirmar_password" required minlength="6">
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold py-2">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == 'password_actualizado'): ?>
            Swal.fire({ icon: 'success', title: '¡Contraseña Actualizada!', text: 'Su cuenta ahora es más segura.', timer: 2500, showConfirmButton: false });
        <?php elseif($_GET['msg'] == 'error_coincidencia'): ?>
            Swal.fire({ icon: 'warning', title: 'Error', text: 'Las nuevas contraseñas no coinciden.' });
        <?php elseif($_GET['msg'] == 'error_actual'): ?>
            Swal.fire({ icon: 'error', title: 'Acceso Denegado', text: 'La contraseña actual ingresada es incorrecta.' });
        <?php elseif($_GET['msg'] == 'error_general'): ?>
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo actualizar la contraseña. Intente más tarde.' });
        <?php endif; ?>
    <?php endif; ?>
</script>
</body>
</html>
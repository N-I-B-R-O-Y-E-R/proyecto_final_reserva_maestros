<?php
session_start();
if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/database.php';
require_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

$userModel = new User($db);
$usuarios = $userModel->obtenerTodos();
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

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="dashboard.php">⚙️ Administración</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Solicitudes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="users.php">Usuarios</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3 fw-medium">Admin: <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm fw-bold">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white pb-0 pt-3 border-0">
                    <h5 class="text-primary fw-bold">Registrar Personal</h5>
                </div>
                <div class="card-body">
                    <form action="../../controllers/UserController.php" method="POST">
                        <input type="hidden" name="action" value="registrar">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">NOMBRE COMPLETO</label>
                            <input type="text" class="form-control" name="nombre" required placeholder="Ej: Juan Pérez">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">CORREO INSTITUCIONAL</label>
                            <input type="email" class="form-control" name="correo" required placeholder="docente@institucion.edu">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">CONTRASEÑA TEMPORAL</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small">ROL DEL USUARIO</label>
                            <select class="form-select" name="rol" required>
                                <option value="docente" selected>Docente</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Crear Usuario</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white pb-0 pt-3 border-0">
                    <h5 class="text-dark fw-bold">Lista de Personal Registrado</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo Electrónico</th>
                                    <th>Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($usuarios as $row): ?>
                                    <tr>
                                        <td class="text-muted fw-bold">#<?php echo $row['id']; ?></td>
                                        <td class="fw-medium text-dark"><?php echo htmlspecialchars($row['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($row['correo']); ?></td>
                                        <td>
                                            <?php if($row['rol'] == 'admin'): ?>
                                                <span class="badge bg-danger">Administrador</span>
                                            <?php else: ?>
                                                <span class="badge bg-info text-dark">Docente</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == 'usuario_creado'): ?>
            Swal.fire({ icon: 'success', title: '¡Usuario Creado!', text: 'El docente ya puede acceder al sistema.', timer: 2500, showConfirmButton: false });
        <?php elseif($_GET['msg'] == 'correo_duplicado'): ?>
            Swal.fire({ icon: 'warning', title: 'Correo en Uso', text: 'Ese correo ya está registrado en la base de datos.' });
        <?php elseif($_GET['msg'] == 'error'): ?>
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo guardar el usuario.' });
        <?php endif; ?>
    <?php endif; ?>
</script>
</body>
</html>
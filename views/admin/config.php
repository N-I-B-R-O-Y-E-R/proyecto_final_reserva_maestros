<?php

session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/database.php';
require_once '../../models/Space.php';

$database = new Database();
$db = $database->getConnection();
$spaceModel = new Space($db);

$espacios = $spaceModel->obtenerEspacios();
$materias = $spaceModel->obtenerMaterias();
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if (isset($_GET['msg'])): ?>

            <?php if ($_GET['msg'] == 'espacio_creado'): ?>
                Swal.fire({
                    icon: 'success',
                    title: '¡Espacio Creado!',
                    text: 'El ambiente fue registrado correctamente.',
                    timer: 2000,
                    showConfirmButton: false
                });

            <?php elseif ($_GET['msg'] == 'estado_actualizado'): ?>
                Swal.fire({
                    icon: 'success',
                    title: '¡Estado Actualizado!',
                    text: 'El estado del ambiente ha cambiado.',
                    timer: 1000,
                    showConfirmButton: false
                });

            <?php elseif ($_GET['msg'] == 'materia_creada'): ?>
                Swal.fire({
                    icon: 'success',
                    title: '¡Materia Creado!',
                    text: 'La nueva materia ya está disponible.',
                    timer: 1000,
                    showConfirmButton: false
                });

            <?php elseif ($_GET['msg'] == 'materia_editada'): ?>
                Swal.fire({
                    icon: 'success',
                    title: '¡Actualizado!',
                    text: 'La materia se modificó correctamente.',
                    timer: 1000,
                    showConfirmButton: false
                });

            <?php elseif ($_GET['msg'] == 'materia_eliminada'): ?>
                Swal.fire({
                    icon: 'success',
                    title: '¡Eliminada!',
                    text: 'La materia fue borrada del sistema.',
                    timer: 1000,
                    showConfirmButton: false
                });

            <?php elseif ($_GET['msg'] == 'error_materia_uso'): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Acción Denegada',
                    text: 'No puede eliminar esta materia porque ya tiene reservas registradas en el historial.'
                });

            <?php endif; ?>

        <?php endif; ?>
    </script>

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

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.4rem;
        }

        .nav-link {
            font-weight: 500;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            opacity: 1;
            color: #fff !important;
        }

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


        .table-responsive .table {
            margin-bottom: 0;
        }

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

        .badge {
            padding: 7px 12px;
            border-radius: 8px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-primary {
            background-color: #4318FF;
            border-color: #4318FF;
        }

        .btn-primary:hover {
            background-color: #3311db;
            box-shadow: 0 5px 15px rgba(67, 24, 255, 0.3);
        }

        .btn-danger {
            background-color: #e3342f;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            color: #2b3674;
            font-size: 0.9rem;
            background-color: #f8f9fc;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 3px rgba(67, 24, 255, 0.1);
            border-color: #4318FF;
            background-color: #ffffff;
        }

        .fc {
            font-family: 'Poppins', sans-serif;
        }

        .fc .fc-toolbar-title {
            font-weight: 700;
            color: #2b3674;
            font-size: 1.3rem !important;
        }

        .fc .fc-button-primary {
            background-color: #4318FF !important;
            border: none !important;
            border-radius: 8px !important;
            text-transform: capitalize;
            font-weight: 500;
            padding: 8px 15px !important;
            box-shadow: none !important;
        }

        .fc .fc-button-primary:hover {
            background-color: #3311db !important;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #2b3674 !important;
        }

        .fc-theme-standard td,
        .fc-theme-standard th {
            border-color: #e9edf7 !important;
        }

        .fc .fc-col-header-cell-cushion {
            color: #2b3674;
            font-weight: 600;
            padding: 10px 0;
            text-decoration: none;
        }

        .fc-timegrid-slot-label-cushion {
            font-size: 0.8rem;
            color: #a3aed1;
        }

        .fc-event {
            border: none !important;
            border-radius: 4px !important;
            padding: 2px 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .fc-event-main {
            font-weight: 500;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="dashboard.php">⚙️ Administración</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Solicitudes</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="config.php">Aulas y Materias</a></li>
                </ul>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm fw-bold">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white pb-0 pt-3">
                        <h5 class="text-primary fw-bold">Gestión de Espacios (Aulas/Labs)</h5>
                    </div>
                    <div class="card-body">
                        <form action="../../controllers/ConfigController.php" method="POST" class="row g-2 mb-4 bg-light p-3 rounded">
                            <input type="hidden" name="action" value="add_espacio">
                            <div class="col-md-4">
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Aula 101" required>
                            </div>
                            <div class="col-md-3">
                                <select name="tipo" class="form-select" required>
                                    <option value="aula">Aula</option>
                                    <option value="laboratorio">Laboratorio</option>
                                    <option value="coliseo">Coliseo</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="area" class="form-control" placeholder="Área (Ej: Sistemas)" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">+</button>
                            </div>
                        </form>

                        <table class="table table-sm table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($espacios as $esp): ?>
                                    <?php
                                    // DEFENSA: Si la columna 'estado' no existe en la BD, por defecto será 'activo'
                                    $estado_actual = isset($esp['estado']) ? $esp['estado'] : 'activo';
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($esp['nombre']); ?></td>
                                        <td><?php echo ucfirst($esp['tipo']); ?></td>
                                        <td>
                                            <?php if ($estado_actual == 'activo'): ?>
                                                <span class="badge bg-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Mantenimiento</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form action="../../controllers/ConfigController.php" method="POST">
                                                <input type="hidden" name="action" value="toggle_estado">
                                                <input type="hidden" name="espacio_id" value="<?php echo $esp['id']; ?>">
                                                <input type="hidden" name="estado_actual" value="<?php echo $estado_actual; ?>">
                                                <?php if ($estado_actual == 'activo'): ?>
                                                    <button type="submit" class="btn btn-warning btn-sm">Inhabilitar</button>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-success btn-sm">Habilitar</button>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100 card-custom">
                    <div class="card-header bg-white pb-0 pt-3">
                        <h5 class="text-success fw-bold"><i class="bi bi-journal-bookmark me-2"></i>Gestión de Materias</h5>
                    </div>
                    <div class="card-body">
                        <form action="../../controllers/ConfigController.php" method="POST" class="row g-2 mb-4 bg-light p-3 rounded">
                            <input type="hidden" name="action" value="add_materia">
                            <div class="col-md-3">
                                <input type="text" name="sigla" class="form-control" placeholder="SIS-100" required>
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="nombre" class="form-control" placeholder="Nombre de la Materia" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success w-100 fw-bold">+</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sigla</th>
                                        <th>Nombre</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($materias as $mat): ?>
                                        <tr>
                                            <td class="fw-bold text-secondary"><?php echo htmlspecialchars($mat['sigla']); ?></td>
                                            <td><?php echo htmlspecialchars($mat['nombre']); ?></td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $mat['id']; ?>">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>

                                                    <form action="../../controllers/ConfigController.php" method="POST" onsubmit="confirmarEliminacion(event, this);">
                                                        <input type="hidden" name="action" value="delete_materia">
                                                        <input type="hidden" name="materia_id" value="<?php echo $mat['id']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar Materia">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div> <?php foreach ($materias as $mat): ?>
                <div class="modal fade" id="editModal<?php echo $mat['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header bg-primary text-white border-0">
                                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Materia</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../../controllers/ConfigController.php" method="POST">
                                <div class="modal-body p-4">
                                    <input type="hidden" name="action" value="edit_materia">
                                    <input type="hidden" name="materia_id" value="<?php echo $mat['id']; ?>">

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small text-secondary">SIGLA DE LA MATERIA</label>
                                        <input type="text" name="sigla" class="form-control form-control-lg" value="<?php echo htmlspecialchars($mat['sigla']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small text-secondary">NOMBRE DE LA MATERIA</label>
                                        <input type="text" name="nombre" class="form-control form-control-lg" value="<?php echo htmlspecialchars($mat['nombre']); ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 bg-light">
                                    <button type="button" class="btn btn-outline-secondary fw-bold" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-primary fw-bold">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
                <?php if (isset($_GET['msg'])): ?>

                    <?php if ($_GET['msg'] == 'espacio_creado'): ?>
                        Swal.fire({
                            icon: 'success',
                            title: '¡Espacio Registrado!',
                            text: 'El ambiente fue añadido al sistema.',
                            timer: 2500,
                            showConfirmButton: false
                        });

                    <?php elseif ($_GET['msg'] == 'estado_actualizado'): ?>
                        Swal.fire({
                            icon: 'success',
                            title: '¡Estado Modificado!',
                            text: 'Se actualizó la disponibilidad del ambiente.',
                            timer: 2500,
                            showConfirmButton: false
                        });

                    <?php elseif ($_GET['msg'] == 'materia_creada'): ?>
                        Swal.fire({
                            icon: 'success',
                            title: '¡Materia Creada!',
                            text: 'La nueva materia ya está disponible en la lista.',
                            timer: 2500,
                            showConfirmButton: false
                        });

                    <?php elseif ($_GET['msg'] == 'materia_editada'): ?>
                        Swal.fire({
                            icon: 'success',
                            title: '¡Materia Actualizada!',
                            text: 'Los datos de la materia se guardaron correctamente.',
                            timer: 2500,
                            showConfirmButton: false
                        });

                    <?php elseif ($_GET['msg'] == 'materia_eliminada'): ?>
                        Swal.fire({
                            icon: 'success',
                            title: '¡Materia Eliminada!',
                            text: 'Se borró el registro de la base de datos.',
                            timer: 2500,
                            showConfirmButton: false
                        });

                    <?php elseif ($_GET['msg'] == 'error_materia_uso'): ?>
                        Swal.fire({
                            icon: 'error',
                            title: 'No se puede eliminar',
                            text: 'Esta materia ya fue solicitada por un docente. No puedes borrarla para no arruinar el historial.'
                        });

                    <?php elseif ($_GET['msg'] == 'error'): ?>
                        Swal.fire({
                            icon: 'error',
                            title: 'Error del Sistema',
                            text: 'Ocurrió un problema inesperado. Intente nuevamente.'
                        });

                    <?php endif; ?>

                    window.history.replaceState(null, null, window.location.pathname);

                <?php endif; ?>

                function confirmarEliminacion(event, formulario) {
                    event.preventDefault();

                    Swal.fire({
                        title: '¿Estás completamente seguro?',
                        text: "Esta acción borrará la materia de la base de datos de forma permanente.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e3342f', 
                        cancelButtonColor: '#a3aed1', 
                        confirmButtonText: '<i class="bi bi-trash"></i> Sí, eliminar materia',
                        cancelButtonText: 'Cancelar',
                        background: '#ffffff',
                        borderRadius: '15px'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            formulario.submit(); 
                        }
                    });
                }
            </script>
</body>

</html>
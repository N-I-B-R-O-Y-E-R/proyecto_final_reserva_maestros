<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'docente') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/database.php';
require_once '../../models/Space.php';
require_once '../../models/Reservation.php';

$database = new Database();
$db = $database->getConnection();

$spaceModel = new Space($db);
$espacios = $spaceModel->obtenerEspacios();
$materias = $spaceModel->obtenerMaterias();

$espacios_activos = array_filter($espacios, function ($e) {
    if (isset($e['estado'])) {
        return $e['estado'] == 'activo';
    }
    return true;
});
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

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="#">🎓 Portal Académico</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="bi bi-person-circle me-1"></i>Mi Perfil</a>
                    </li>
                    <div class="d-flex align-items-center">
                        <span class="navbar-text text-white me-3 fw-medium">Prof. <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                        <a href="../auth/logout.php" class="btn btn-light btn-sm fw-bold text-primary">Cerrar Sesión</a>
                    </div>
            </div>
    </nav>



    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card card-custom h-100">
                    <div class="card-header bg-white pb-0 pt-3 border-0">
                        <h5 class="text-primary fw-bold">Nueva Solicitud</h5>
                        <p class="text-muted small">Revise el calendario antes de solicitar un ambiente.</p>
                    </div>
                    <div class="card-body">
                        <form action="../../controllers/TeacherController.php" method="POST">
                            <input type="hidden" name="action" value="solicitar">

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">MATERIA</label>
                                <select class="form-select" name="materia_id" required>
                                    <option value="" selected disabled>Seleccione una materia...</option>
                                    <?php foreach ($materias as $mat): ?>
                                        <option value="<?php echo $mat['id']; ?>"><?php echo $mat['sigla'] . ' - ' . $mat['nombre']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">ESPACIO REQUERIDO</label>
                                <select class="form-select" name="espacio_id" required>
                                    <option value="" selected disabled>Seleccione el ambiente...</option>
                                    <?php foreach ($espacios_activos as $esp): ?>
                                        <option value="<?php echo $esp['id']; ?>"><?php echo ucfirst($esp['tipo']) . ': ' . $esp['nombre']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">FECHA</label>
                                <input type="date" class="form-control" name="fecha_reserva" id="fecha_input" required>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6">
                                    <label class="form-label fw-bold text-secondary small">HORA INICIO</label>
                                    <input type="time" class="form-control" name="hora_inicio" id="hora_inicio_input" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold text-secondary small">HORA FIN</label>
                                    <input type="time" class="form-control" name="hora_fin" id="hora_fin_input" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Enviar Solicitud</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 mb-4">
                <div class="card card-custom h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-dark fw-bold mb-0">Disponibilidad de Aulas</h5>
                        <div>
                            <span class="badge bg-success me-2">Aprobadas</span>
                            <span class="badge bg-warning text-dark">Pendientes</span>
                        </div>
                    </div>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                locale: 'es',
                slotMinTime: '07:00:00',
                slotMaxTime: '22:00:00',
                allDaySlot: false,
                displayEventTime: true,

                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },

                events: {
                    url: '../../controllers/api_eventos.php',
                    failure: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Conexión',
                            text: 'No se pudieron cargar los horarios de la base de datos.'
                        });
                    }
                },

                dateClick: function(info) {
                    let fechaHora = info.dateStr.split('T');
                    if (fechaHora.length > 1) {
                        document.getElementById('fecha_input').value = fechaHora[0];
                        document.getElementById('hora_inicio_input').value = fechaHora[1].substring(0, 5);
                    } else {
                        document.getElementById('fecha_input').value = info.dateStr;
                    }
                }
            });

            calendar.render();
        });

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'exito'): ?>
                Swal.fire({
                    icon: 'success',
                    title: '¡Solicitud Enviada!',
                    text: 'Revise el calendario para ver el estado.',
                    timer: 3000,
                    showConfirmButton: false
                });
            <?php elseif ($_GET['msg'] == 'conflicto'): ?>
                Swal.fire({
                    icon: 'warning',
                    title: 'Horario Ocupado',
                    text: 'El ambiente ya está reservado a esa hora.'
                });
            <?php elseif ($_GET['msg'] == 'fecha_pasada'): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Fecha Inválida',
                    text: 'No puedes reservar en el pasado.'
                });
            <?php endif; ?>
        <?php endif; ?>
    </script>
</body>

</html>
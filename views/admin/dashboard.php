<?php
session_start();
if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

$estado_filtro = isset($_GET['estado']) ? $_GET['estado'] : '';
$fecha_filtro = isset($_GET['fecha']) ? $_GET['fecha'] : '';

$where = [];
if($estado_filtro != '') $where[] = "s.estado = :estado";
if($fecha_filtro != '') $where[] = "s.fecha_reserva = :fecha";

$whereClause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT s.id, u.nombre as docente, e.nombre as espacio, e.tipo, m.sigla as materia, s.fecha_reserva, s.hora_inicio, s.hora_fin, s.estado 
          FROM solicitudes s
          JOIN usuarios u ON s.docente_id = u.id
          JOIN espacios e ON s.espacio_id = e.id
          JOIN materias m ON s.materia_id = m.id
          $whereClause
          ORDER BY s.fecha_reserva DESC, s.hora_inicio DESC";

$stmt = $db->prepare($query);
if($estado_filtro != '') $stmt->bindParam(':estado', $estado_filtro);
if($fecha_filtro != '') $stmt->bindParam(':fecha', $fecha_filtro);
$stmt->execute();
$solicitudes = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuAdmin">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active fw-bold" href="dashboard.php">Control de Solicitudes</a></li>
                <li class="nav-item"><a class="nav-link" href="users.php">Gestión de Docentes</a></li>
                <li class="nav-item"><a class="nav-link" href="config.php">Aulas y Materias</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3 fw-medium">Admin: <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm fw-bold">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="card card-custom mb-4">
        <div class="card-body bg-light">
            <form method="GET" action="dashboard.php" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Filtrar por Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="pendiente" <?php echo $estado_filtro == 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                        <option value="aprobada" <?php echo $estado_filtro == 'aprobada' ? 'selected' : ''; ?>>Aprobadas</option>
                        <option value="rechazada" <?php echo $estado_filtro == 'rechazada' ? 'selected' : ''; ?>>Rechazadas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Filtrar por Fecha</label>
                    <input type="date" name="fecha" class="form-control" value="<?php echo htmlspecialchars($fecha_filtro); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Buscar</button>
                </div>
                <div class="col-md-2">
                    <a href="dashboard.php" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
                <div class="col-md-2">
                    <button type="button" onclick="generarPDF()" class="btn btn-danger w-100 fw-bold">📄 Exportar PDF</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-custom" id="zona-impresion">
        
        <div id="membrete-pdf" class="text-center mb-4 mt-2">
            <h2>UNIVERSIDAD DOMINGO SAVIO</h2>
            <h4>Reporte Oficial de Asignación de Ambientes</h4>
            <p>Fecha de emisión: <?php echo date('d/m/Y H:i'); ?></p>
            <hr>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Docente</th>
                            <th>Materia</th>
                            <th>Espacio</th>
                            <th>Fecha</th>
                            <th>Horario</th>
                            <th>Estado</th>
                            <th class="acciones-col text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($solicitudes) > 0): ?>
                            <?php foreach($solicitudes as $row): ?>
                                <tr>
                                    <td class="text-muted fw-bold">#<?php echo $row['id']; ?></td>
                                    <td class="fw-medium text-primary"><?php echo htmlspecialchars($row['docente']); ?></td>
                                    <td><?php echo htmlspecialchars($row['materia']); ?></td>
                                    <td><?php echo htmlspecialchars($row['espacio']); ?></td>
                                    <td><?php echo htmlspecialchars($row['fecha_reserva']); ?></td>
                                    <td><?php echo htmlspecialchars($row['hora_inicio']) . ' - ' . htmlspecialchars($row['hora_fin']); ?></td>
                                    <td>
                                        <?php if($row['estado'] == 'pendiente'): ?>
                                            <span class="badge bg-warning text-dark">Pendiente</span>
                                        <?php elseif($row['estado'] == 'aprobada'): ?>
                                            <span class="badge bg-success">Aprobada</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rechazada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="acciones-col text-center">
                                        <?php if($row['estado'] == 'pendiente'): ?>
                                            <div class="d-flex justify-content-center gap-1">
                                                <form action="../../controllers/AdminController.php" method="POST">
                                                    <input type="hidden" name="action" value="cambiar_estado">
                                                    <input type="hidden" name="solicitud_id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="nuevo_estado" value="aprobada">
                                                    <button type="submit" class="btn btn-success btn-sm">Aprobar</button>
                                                </form>
                                                <form action="../../controllers/AdminController.php" method="POST">
                                                    <input type="hidden" name="action" value="cambiar_estado">
                                                    <input type="hidden" name="solicitud_id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="nuevo_estado" value="rechazada">
                                                    <button type="submit" class="btn btn-danger btn-sm">Rechazar</button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">Procesada</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">No se encontraron solicitudes.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    // Función mágica que genera el PDF
    function generarPDF() {
        // 1. Mostrar el membrete
        document.getElementById('membrete-pdf').style.display = 'block';
        
        // 2. Ocultar la columna de "Acciones" (botones) porque no sirven en papel
        let columnasAcciones = document.querySelectorAll('.acciones-col');
        columnasAcciones.forEach(col => col.style.display = 'none');

        // 3. Capturar el elemento que queremos imprimir
        var elemento = document.getElementById('zona-impresion');

        // 4. Configurar el PDF
        var opciones = {
            margin:       10,
            filename:     'Reporte_Reservas_UDS.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' } // Horizontal para que quepa la tabla
        };

        // 5. Generar PDF
        html2pdf().set(opciones).from(elemento).save().then(() => {
            // 6. Volver la pantalla a la normalidad después de descargar
            document.getElementById('membrete-pdf').style.display = 'none';
            columnasAcciones.forEach(col => col.style.display = '');
            
            Swal.fire({ icon: 'success', title: '¡PDF Generado!', text: 'Su reporte se ha descargado correctamente.', timer: 2000, showConfirmButton: false });
        });
    }

    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == 'exito'): ?>
            Swal.fire({ icon: 'success', title: '¡Operación Exitosa!', text: 'Estado actualizado.', timer: 2500, showConfirmButton: false });
        <?php endif; ?>
    <?php endif; ?>
</script>
</body>
</html>
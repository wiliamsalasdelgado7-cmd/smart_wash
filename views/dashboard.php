<?php
session_start();

// Control de seguridad: Si no hay sesión activa, redirige al login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/index.php");
    exit();
}

require_once '../config/database.php';
require_once '../src/Paquete.php';

$database = new Database();
$db = $database->getConnection();
$paqueteManager = new Paquete($db);

// Procesar acciones de paquete
if (isset($_GET['action'], $_GET['id'])) {
    $id = $_GET['id'];

    if ($_GET['action'] === 'entregar') {
        $paqueteManager->registrarSalida($id);
        header("Location: dashboard.php");
        exit();
    }

    if ($_GET['action'] === 'eliminar') {
        $paqueteManager->eliminar($id);
        header("Location: dashboard.php");
        exit();
    }

    if ($_GET['action'] === 'editar') {
        header("Location: entrada.php?edit=" . urlencode($id));
        exit();
    }
}

$paquetes = $paqueteManager->listarTodos();
include_once 'modules/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold text-secondary">Control de Paquetes (Entradas y Salidas)</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="entrada.php" class="btn btn-custom fw-bold">+ Registrar Nueva Entrada</a>
    </div>
</div>

<div class="card card-custom">
    <div class="card-header card-header-custom py-3">
        <h5 class="mb-0">Paquetes en el Sistema</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Descripción</th>
                        <th>Peso (Kg)</th>
                        <th>Total</th>
                        <th>Color Colgador</th>
                        <th>Estado</th>
                        <th>Fecha Entrada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($paquetes)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No hay paquetes registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($paquetes as $row): ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $row['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['cliente']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                                <td><?php echo $row['text'] ?? $row['peso_kg']; ?> kg</td>
                                <td class="text-success fw-bold">S/ <?php echo number_format($row['precio'], 2); ?></td>
                                <td><?php echo htmlspecialchars($row['color_colgador']); ?></td>
                                <td>
                                    <span class="badge badge-status <?php echo $row['estado'] == 'Entregado' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?php echo $row['estado']; ?>
                                    </span>
                                </td>
                                <td class="small text-muted"><?php echo $row['fecha_entrada']; ?></td>
                                <td class="d-flex gap-1">
                                    <a href="dashboard.php?action=editar&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary fw-bold">
                                        Editar
                                    </a>
                                    <a href="dashboard.php?action=eliminar&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger fw-bold" onclick="return confirm('¿Eliminar este paquete?');">
                                        Eliminar
                                    </a>
                                    <?php if($row['estado'] != 'Entregado'): ?>
                                        <a href="dashboard.php?action=entregar&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success fw-bold">
                                            Dar Salida
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">Entregado:<br><?php echo $row['fecha_salida']; ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once 'modules/footer.php'; ?>
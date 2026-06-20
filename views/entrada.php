<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/index.php");
    exit();
}

require_once '../config/database.php';
require_once '../src/Paquete.php';

$editMode = false;
$paqueteData = [
    'cliente' => '',
    'descripcion' => '',
    'peso_kg' => '',
    'precio' => '',
    'color_colgador' => ''
];

$database = new Database();
$db = $database->getConnection();
$paquete = new Paquete($db);
$coloresColgador = ['Rojo', 'Azul', 'Verde', 'Amarillo', 'Negro', 'Blanco', 'Rosa', 'Naranja', 'Morado'];

if (isset($_GET['edit'])) {
    $editMode = true;
    $paqueteData = $paquete->obtenerPorId($_GET['edit']);
    if (!$paqueteData) {
        header("Location: dashboard.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_SESSION['user_id']; 

    if (!empty($_POST['id'])) {
        if ($paquete->actualizarEntrada($_POST['id'], $_POST['cliente'], $_POST['descripcion'], $_POST['peso'], $_POST['precio'], $_POST['color_colgador'])) {
            header("Location: dashboard.php");
            exit();
        }
    } else {
        if ($paquete->registrarEntrada($_POST['cliente'], $_POST['descripcion'], $_POST['peso'], $_POST['precio'], $_POST['color_colgador'], $usuario_id)) {
            header("Location: dashboard.php");
            exit();
        }
    }
}

include_once 'modules/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header card-header-custom py-3">
                <h5 class="mb-0"><?php echo $editMode ? 'Editar Paquete' : 'Registrar Ingreso de Ropa'; ?></h5>
            </div>
            <div class="card-body p-4">
                <form action="entrada.php" method="POST">
                    <?php if ($editMode): ?>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($paqueteData['id']); ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre del Cliente</label>
                        <input type="text" name="cliente" class="form-control" value="<?php echo htmlspecialchars($paqueteData['cliente']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción del Paquete</label>
                        <textarea name="descripcion" class="form-control" rows="3" required><?php echo htmlspecialchars($paqueteData['descripcion']); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Peso (Kg)</label>
                            <input type="number" step="0.01" name="peso" class="form-control" value="<?php echo htmlspecialchars($paqueteData['peso_kg']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Precio Total (S/)</label>
                            <input type="number" step="0.10" name="precio" class="form-control" value="<?php echo htmlspecialchars($paqueteData['precio']); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Color del Colgador</label>
                        <select name="color_colgador" class="form-select" required>
                            <option value="">Seleccionar color</option>
                            <?php foreach ($coloresColgador as $color): ?>
                                <option value="<?php echo htmlspecialchars($color); ?>" <?php echo htmlspecialchars($paqueteData['color_colgador']) === $color ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($color); ?>
                                </option>
                            <?php endforeach; ?>
                            <?php if ($editMode && $paqueteData['color_colgador'] !== '' && !in_array($paqueteData['color_colgador'], $coloresColgador)): ?>
                                <option value="<?php echo htmlspecialchars($paqueteData['color_colgador']); ?>" selected>
                                    <?php echo htmlspecialchars($paqueteData['color_colgador']); ?>
                                </option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-custom fw-bold py-2"><?php echo $editMode ? 'Actualizar Paquete' : 'Guardar Paquete'; ?></button>
                        <a href="dashboard.php" class="btn btn-light border">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once 'modules/footer.php'; ?>
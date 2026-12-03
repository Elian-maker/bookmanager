<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda();
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->obtenerPorId($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiendaModel->eliminar($id);
    header('Location: index.php?msg=eliminado');
    exit;
}

$base = '../../';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow mb-4 border-left-danger">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-danger">Confirmar Eliminación de Tienda</h6>
    </div>
    <div class="card-body">
        <p>¿Estás seguro de que deseas eliminar la tienda <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong> (ID: <code><?= htmlspecialchars($tienda['id_tienda']) ?></code>)?</p>
        <p class="text-muted small">Esta acción no se puede deshacer.</p>
        <form method="POST">
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash mr-1"></i> Sí, Eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
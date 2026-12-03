<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda();
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->obtenerPorId($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (trim($_POST['nombre_tienda'] ?? '') === '') {
        $error = 'El nombre de la tienda no puede estar vacío.';
    } else {
        try {
            $tiendaModel->actualizar($id, $_POST);
            header('Location: index.php?msg=actualizado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar: ' . $e->getMessage();
        }
    }
}

$base = '../../';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Editar Tienda (<?= htmlspecialchars($tienda['id_tienda']) ?>)</h1>
    <a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>ID Tienda</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($tienda['id_tienda']) ?>" disabled>
                </div>
                <div class="form-group col-md-9">
                    <label>Nombre de la Tienda *</label>
                    <input type="text" name="nombre_tienda" maxlength="40" class="form-control" value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Dirección *</label>
                    <input type="text" name="direcc_tienda" maxlength="40" class="form-control" value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Ciudad *</label>
                    <input type="text" name="ciudad" maxlength="15" class="form-control" value="<?= htmlspecialchars($tienda['ciudad']) ?>" required>
                </div>
                <div class="form-group col-md-2">
                    <label>Estado *</label>
                    <input type="text" name="estado" maxlength="2" class="form-control" value="<?= htmlspecialchars($tienda['estado']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>País *</label>
                    <input type="text" name="pais" maxlength="3" class="form-control" value="<?= htmlspecialchars($tienda['pais']) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Código Postal *</label>
                    <input type="text" name="cod_postal" maxlength="5" class="form-control" value="<?= htmlspecialchars($tienda['cod_postal']) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Términos de Pago *</label>
                    <select name="terminos" class="form-control" required>
                        <option value="Net 30" <?= $tienda['terminos'] === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                        <option value="Net 60" <?= $tienda['terminos'] === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Actualizar Tienda</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
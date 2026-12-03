<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id_tienda'] ?? '');
    $nombre = trim($_POST['nombre_tienda'] ?? '');

    if ($id === '' || strlen($id) > 4) {
        $error = 'El ID de la tienda es obligatorio y debe tener máximo 4 caracteres.';
    } elseif ($nombre === '') {
        $error = 'El nombre de la tienda no puede estar vacío.';
    } else {
        try {
            $tiendaModel->crear($_POST);
            header('Location: index.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo guardar la tienda (verifica que el ID no esté duplicado): ' . $e->getMessage();
        }
    }
}

$base = '../../';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Registrar Nueva Tienda</h1>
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
                    <label>ID Tienda (Máx. 4 caracteres) *</label>
                    <input type="text" name="id_tienda" maxlength="4" class="form-control" placeholder="Ej. 9010" required>
                </div>
                <div class="form-group col-md-9">
                    <label>Nombre de la Tienda *</label>
                    <input type="text" name="nombre_tienda" maxlength="40" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Dirección *</label>
                    <input type="text" name="direcc_tienda" maxlength="40" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Ciudad *</label>
                    <input type="text" name="ciudad" maxlength="15" class="form-control" required>
                </div>
                <div class="form-group col-md-2">
                    <label>Estado (2 letras) *</label>
                    <input type="text" name="estado" maxlength="2" class="form-control" placeholder="CA" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>País (3 letras) *</label>
                    <input type="text" name="pais" maxlength="3" class="form-control" value="USA" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Código Postal *</label>
                    <input type="text" name="cod_postal" maxlength="5" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Términos de Pago *</label>
                    <select name="terminos" class="form-control" required>
                        <option value="Net 30">Net 30</option>
                        <option value="Net 60">Net 60</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar Tienda</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
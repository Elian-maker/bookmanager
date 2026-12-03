<?php
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo();
$publicadores = $tituloModel->obtenerPublicadores();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id_titulo'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $avance = $_POST['avance'] ?? '';

    if ($id === '' || strlen($id) > 6) {
        $error = 'El ID del título es obligatorio y debe tener máximo 6 caracteres (ej. BK1001).';
    } elseif ($titulo === '') {
        $error = 'El nombre del título no puede estar vacío.';
    } elseif (($precio !== '' && (float)$precio < 0) || ($avance !== '' && (float)$avance < 0)) {
        $error = 'El precio y el avance no pueden ser valores negativos.';
    } else {
        try {
            $tituloModel->crear($_POST);
            header('Location: index.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo guardar el título (verifica que el ID no esté duplicado): ' . $e->getMessage();
        }
    }
}

$base = '../../';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Registrar Nuevo Título</h1>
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
                    <label>ID Título (Máx. 6 chars) *</label>
                    <input type="text" name="id_titulo" maxlength="6" class="form-control" placeholder="Ej. BK1001" required>
                </div>
                <div class="form-group col-md-9">
                    <label>Título del Libro *</label>
                    <input type="text" name="titulo" maxlength="60" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Categoría / Tipo *</label>
                    <select name="tipo" class="form-control" required>
                        <option value="business">business</option>
                        <option value="popular_comp">popular_comp</option>
                        <option value="psychology">psychology</option>
                        <option value="mod_cook">mod_cook</option>
                        <option value="trad_cook">trad_cook</option>
                        <option value="UNDECIDED">UNDECIDED</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Editorial (Publicador) *</label>
                    <select name="id_pub" class="form-control" required>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>">
                                <?= htmlspecialchars($pub['nombre_pub']) ?> (<?= htmlspecialchars($pub['id_pub']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Fecha de Publicación *</label>
                    <input type="date" name="fecha_pub" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Precio ($)</label>
                    <input type="number" step="0.01" min="0" name="precio" class="form-control" placeholder="19.99">
                </div>
                <div class="form-group col-md-4">
                    <label>Avance / Adelanto ($)</label>
                    <input type="number" step="0.01" min="0" name="avance" class="form-control" placeholder="5000">
                </div>
                <div class="form-group col-md-4">
                    <label>Total Ventas</label>
                    <input type="number" min="0" name="total_ventas" class="form-control" value="0">
                </div>
            </div>
            <div class="form-group">
                <label>Notas / Sinopsis</label>
                <textarea name="notas" maxlength="255" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" name="contrato" value="1" class="form-check-input" id="contratoCheck" checked>
                <label class="form-check-label" for="contratoCheck">Contrato firmado</label>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar Título</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
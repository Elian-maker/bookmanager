<?php
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo();
$id = $_GET['id'] ?? '';
$titulo = $tituloModel->obtenerPorId($id);

if (!$titulo) {
    header('Location: index.php');
    exit;
}

$publicadores = $tituloModel->obtenerPublicadores();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['titulo'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $avance = $_POST['avance'] ?? '';

    if ($nombre === '') {
        $error = 'El nombre del título no puede estar vacío.';
    } elseif (($precio !== '' && (float)$precio < 0) || ($avance !== '' && (float)$avance < 0)) {
        $error = 'El precio y el avance no pueden ser negativos.';
    } else {
        try {
            $tituloModel->actualizar($id, $_POST);
            header('Location: index.php?msg=actualizado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar el título: ' . $e->getMessage();
        }
    }
}

$base = '../../';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Editar Título (<?= htmlspecialchars($titulo['id_titulo']) ?>)</h1>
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
                    <label>ID Título</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($titulo['id_titulo']) ?>" disabled>
                </div>
                <div class="form-group col-md-9">
                    <label>Título del Libro *</label>
                    <input type="text" name="titulo" maxlength="60" class="form-control" value="<?= htmlspecialchars($titulo['titulo']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Categoría / Tipo *</label>
                    <select name="tipo" class="form-control" required>
                        <?php foreach (['business', 'popular_comp', 'psychology', 'mod_cook', 'trad_cook', 'UNDECIDED'] as $cat): ?>
                            <option value="<?= $cat ?>" <?= $titulo['tipo'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Editorial (Publicador) *</label>
                    <select name="id_pub" class="form-control" required>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>" <?= $titulo['id_pub'] === $pub['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pub['nombre_pub']) ?> (<?= htmlspecialchars($pub['id_pub']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Fecha de Publicación *</label>
                    <input type="date" name="fecha_pub" class="form-control" value="<?= htmlspecialchars(substr($titulo['fecha_pub'], 0, 10)) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Precio ($)</label>
                    <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars((string)($titulo['precio'] ?? '')) ?>">
                </div>
                <div class="form-group col-md-4">
                    <label>Avance / Adelanto ($)</label>
                    <input type="number" step="0.01" min="0" name="avance" class="form-control" value="<?= htmlspecialchars((string)($titulo['avance'] ?? '')) ?>">
                </div>
                <div class="form-group col-md-4">
                    <label>Total Ventas</label>
                    <input type="number" min="0" name="total_ventas" class="form-control" value="<?= htmlspecialchars((string)($titulo['total_ventas'] ?? '0')) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Notas / Sinopsis</label>
                <textarea name="notas" maxlength="255" rows="2" class="form-control"><?= htmlspecialchars($titulo['notas']) ?></textarea>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" name="contrato" value="1" class="form-check-input" id="contratoCheck" <?= $titulo['contrato'] === '1' ? 'checked' : '' ?>>
                <label class="form-check-label" for="contratoCheck">Contrato firmado</label>
            </div>
            <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Actualizar Título</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
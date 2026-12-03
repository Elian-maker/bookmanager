<?php
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo();
$titulos = $tituloModel->listar();

$base = '../../';
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Catálogo de Títulos (Libros)</h1>
    <a href="crear.php" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Nuevo Título
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Operación realizada correctamente (<?= htmlspecialchars($_GET['msg']) ?>).
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Listado de Libros Registrados</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Contrato</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $lib): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($lib['id_titulo']) ?></strong></td>
                            <td><?= htmlspecialchars($lib['titulo']) ?></td>
                            <td><span class="badge badge-secondary"><?= htmlspecialchars($lib['tipo']) ?></span></td>
                            <td><?= htmlspecialchars($lib['nombre_pub'] ?? $lib['id_pub']) ?></td>
                            <td><?= $lib['precio'] !== null ? '$' . number_format((float)$lib['precio'], 2) : '<span class="text-muted">N/D</span>' ?></td>
                            <td><?= $lib['total_ventas'] !== null ? number_format((int)$lib['total_ventas']) : '0' ?></td>
                            <td>
                                <?php if ($lib['contrato'] === '1'): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pendiente</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="editar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-warning btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-danger btn-sm" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
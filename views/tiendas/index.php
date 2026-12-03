<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda();
$tiendas = $tiendaModel->listar();

$base = '../../';
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Gestión de Tiendas</h1>
    <a href="crear.php" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Nueva Tienda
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
        <h6 class="m-0 font-weight-bold text-primary">Listado de Tiendas Registradas</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Cód. Postal</th>
                        <th>Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiendas as $t): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($t['id_tienda']) ?></strong></td>
                            <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                            <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                            <td><?= htmlspecialchars($t['ciudad']) ?></td>
                            <td><?= htmlspecialchars($t['estado']) ?></td>
                            <td><?= htmlspecialchars($t['pais']) ?></td>
                            <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                            <td><span class="badge badge-info"><?= htmlspecialchars($t['terminos']) ?></span></td>
                            <td class="text-nowrap">
                                <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-warning btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-danger btn-sm" title="Eliminar">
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
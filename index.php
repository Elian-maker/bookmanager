<?php
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$tiendaModel = new Tienda();
$tituloModel = new Titulo();

$totalTiendas      = $tiendaModel->contar();
$totalTitulos      = $tituloModel->contar();
$totalPublicadores = $tituloModel->contarPublicadores();
$totalVentas       = $tituloModel->sumarVentas();

$base = './';
$paginaActiva = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Panel General - BookManager</h1>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Títulos Registrados</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalTitulos ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-book fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tiendas Activas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalTiendas ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-store fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Publicadores</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalPublicadores ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-building fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Unidades Vendidas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalVentas) ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-chart-line fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Gestión de Catálogo de Títulos</h6>
            </div>
            <div class="card-body">
                <p>Administra el inventario de libros, precios, adelantos, editoriales asociadas y estado de contrato.</p>
                <a href="views/titulos/index.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-book mr-1"></i> Ir a Títulos
                </a>
                <a href="views/titulos/crear.php" class="btn btn-success btn-sm">
                    <i class="fas fa-plus mr-1"></i> Nuevo Título
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Gestión de Sucursales y Tiendas</h6>
            </div>
            <div class="card-body">
                <p>Consulta, registra, edita y elimina las librerías distribuidoras y sus términos de crédito.</p>
                <a href="views/tiendas/index.php" class="btn btn-success btn-sm">
                    <i class="fas fa-store mr-1"></i> Ir a Tiendas
                </a>
                <a href="views/tiendas/crear.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Nueva Tienda
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
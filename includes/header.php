<?php
$base = $base ?? './';
$paginaActiva = $paginaActiva ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>BookManager - Gestión de Librería</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet"></head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= $base ?>index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="sidebar-brand-text mx-3">BookManager</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item <?= $paginaActiva === 'dashboard' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= $base ?>index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Módulos CRUD</div>

            <li class="nav-item <?= $paginaActiva === 'titulos' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= $base ?>views/titulos/index.php">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Títulos (Libros)</span>
                </a>
            </li>

            <li class="nav-item <?= $paginaActiva === 'tiendas' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= $base ?>views/tiendas/index.php">
                    <i class="fas fa-fw fa-store"></i>
                    <span>Tiendas</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="font-weight-bold text-primary">Sistema Administrativo de Librería (PHP 8 + PDO)</span>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <span class="nav-link text-gray-600 small">
                                <i class="fas fa-user-circle fa-fw mr-1"></i> Elian Ramírez
                            </span>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <div class="container-fluid">
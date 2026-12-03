<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Librería';
$current = $current ?? '';
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($pageTitle) ?> | BookManager</title><link href="<?= $assetRoot ?? '' ?>assets/css/all.min.css" rel="stylesheet"><link href="<?= $assetRoot ?? '' ?>assets/css/sb-admin-2.min.css" rel="stylesheet"></head><body id="page-top"><div id="wrapper">
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar"><a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= $homeRoot ?? '' ?>index.php"><div class="sidebar-brand-icon"><i class="fas fa-book"></i></div><div class="sidebar-brand-text mx-2">BookManager</div></a><hr class="sidebar-divider my-0">
<li class="nav-item <?= $current==='home'?'active':'' ?>"><a class="nav-link" href="<?= $homeRoot ?? '' ?>index.php"><i class="fas fa-fw fa-home"></i><span>Inicio</span></a></li><hr class="sidebar-divider"><div class="sidebar-heading">Catálogo</div>
<li class="nav-item <?= $current==='tiendas'?'active':'' ?>"><a class="nav-link" href="<?= $homeRoot ?? '' ?>views/tiendas/index.php"><i class="fas fa-fw fa-store"></i><span>Tiendas</span></a></li><li class="nav-item <?= $current==='titulos'?'active':'' ?>"><a class="nav-link" href="<?= $homeRoot ?? '' ?>views/titulos/index.php"><i class="fas fa-fw fa-book-open"></i><span>Títulos</span></a></li><hr class="sidebar-divider d-none d-md-block"><div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div></ul>
<div id="content-wrapper" class="d-flex flex-column"><div id="content"><nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow"><button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button><span class="text-gray-600"><?= e($pageTitle) ?></span></nav><div class="container-fluid">

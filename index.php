<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
$db = Database::getConnection();
$tiendas = (new Tienda($db))->getAll();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();
$tiposTitulo = $tituloModel->getCountsByType();
$maxTipo = $tiposTitulo ? max(array_map(static fn(array $item): int => (int)$item['total'], $tiposTitulo)) : 0;
$pageTitle = 'Inicio';
$current = 'home';
require __DIR__ . '/includes/header.php';
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4"><h1 class="h3 mb-0 text-gray-800">Panel de la librería</h1></div>
<p class="mb-4">Administra las tiendas y los títulos desde el menú lateral.</p>
<div class="row">
 <div class="col-xl-6 col-md-6 mb-4"><div class="card border-left-primary shadow h-100 py-2"><div class="card-body"><div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tiendas registradas</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($tiendas) ?></div><a href="views/tiendas/index.php">Ver tiendas</a></div></div></div>
 <div class="col-xl-6 col-md-6 mb-4"><div class="card border-left-success shadow h-100 py-2"><div class="card-body"><div class="text-xs font-weight-bold text-success text-uppercase mb-1">Títulos registrados</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($titulos) ?></div><a href="views/titulos/index.php">Ver títulos</a></div></div></div>
</div>
<div class="row"><div class="col-12 mb-4"><div class="card shadow"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Títulos por tipo</h6></div><div class="card-body">
<?php if ($tiposTitulo): foreach ($tiposTitulo as $item): $cantidad=(int)$item['total']; $porcentaje=$maxTipo>0?(int)round($cantidad*100/$maxTipo):0; ?>
<div class="mb-3"><div class="d-flex justify-content-between mb-1"><span><?=e($item['tipo'])?></span><span class="font-weight-bold"><?=$cantidad?></span></div><div class="progress"><div class="progress-bar bg-primary" role="progressbar" style="width: <?=$porcentaje?>%" aria-valuenow="<?=$porcentaje?>" aria-valuemin="0" aria-valuemax="100"></div></div></div>
<?php endforeach; else: ?><p class="mb-0 text-muted">Aún no hay títulos para mostrar.</p><?php endif; ?>
</div></div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/database.php'; require_once __DIR__.'/../../models/Tienda.php';
$rows=(new Tienda(Database::getConnection()))->getAll(); $pageTitle='Tiendas'; $current='tiendas'; $assetRoot='../../'; $homeRoot='../../'; require __DIR__.'/../../includes/header.php';
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4"><h1 class="h3 text-gray-800">Tiendas</h1><a class="btn btn-primary" href="crear.php">Nueva tienda</a></div>
<div class="card shadow mb-4"><div class="card-body"><div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Código</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th><th>Estado</th><th>País</th><th>C.P.</th><th>Términos</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><td><?=e($row['id_tienda'])?></td><td><?=e($row['nombre_tienda'])?></td><td><?=e($row['direcc_tienda'])?></td><td><?=e($row['ciudad'])?></td><td><?=e($row['estado'])?></td><td><?=e($row['pais'])?></td><td><?=e($row['cod_postal'])?></td><td><?=e($row['terminos'])?></td><td><a class="btn btn-sm btn-warning" href="editar.php?id=<?=rawurlencode($row['id_tienda'])?>">Editar</a> <a class="btn btn-sm btn-danger" href="eliminar.php?id=<?=rawurlencode($row['id_tienda'])?>">Eliminar</a></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="9" class="text-center">Aún no hay tiendas registradas.</td></tr><?php endif; ?></tbody></table></div></div></div><?php require __DIR__.'/../../includes/footer.php'; ?>

<?php ['product' => $product, 'token' => $token] = $data; ?>
<div class="page-heading"><h1><?= $escape($title) ?></h1></div>
<form class="panel form" method="post" action="/?action=delete&amp;id=<?= $product->id() ?>">
    <input type="hidden" name="_token" value="<?= $escape($token) ?>">
    <p><strong><?= $escape($product->name()) ?></strong> se eliminará del catálogo. Esta acción no se puede deshacer.</p>
    <div class="actions">
        <a class="button" href="/">Cancelar</a>
        <button class="button danger" type="submit">Confirmar eliminación</button>
    </div>
</form>

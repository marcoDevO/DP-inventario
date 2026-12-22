<?php ['products' => $products, 'notice' => $notice] = $data; ?>
<div class="page-heading">
    <div><h1>Productos</h1><p>Consulta los precios y las existencias del catálogo.</p></div>
    <a class="button primary" href="/?action=create">Agregar producto</a>
</div>
<?php if ($notice !== null): ?>
    <p class="notice" role="status"><?= $escape($notice) ?></p>
<?php endif; ?>
<?php if (!$products): ?>
    <section class="panel empty"><h2>Aún no hay productos</h2><p>Agrega un producto para registrar sus existencias.</p></section>
<?php else: ?>
    <div class="panel table-scroll" role="region" aria-label="Catálogo de productos" tabindex="0">
        <table role="table">
            <caption class="visually-hidden">Catálogo de productos</caption>
            <thead role="rowgroup">
                <tr role="row">
                    <th scope="col">Producto</th>
                    <th class="number" scope="col">Precio</th>
                    <th class="number" scope="col">Existencias</th>
                    <th scope="col">Fecha de registro</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody role="rowgroup">
            <?php foreach ($products as $product): ?>
                <tr role="row">
                    <th scope="row" role="rowheader">
                        <?= $escape($product->name()) ?>
                        <?php if ($product->description() !== null): ?>
                            <span class="description"><?= $escape($product->description()) ?></span>
                        <?php endif; ?>
                    </th>
                    <td class="number" role="cell"><span class="mobile-label" aria-hidden="true">Precio</span><?= $escape($product->price()) ?></td>
                    <td class="number" role="cell"><span class="mobile-label" aria-hidden="true">Existencias</span><?= $product->stock() ?></td>
                    <td role="cell">
                        <span class="mobile-label" aria-hidden="true">Fecha de registro</span>
                        <time datetime="<?= $escape($product->registeredOn()) ?>"><?= $escape($product->registeredOn()) ?></time>
                    </td>
                    <td role="cell">
                        <div class="row-actions">
                            <a href="/?action=edit&amp;id=<?= $product->id() ?>"
                               aria-label="Editar <?= $escape($product->name()) ?>">Editar</a>
                            <a class="destructive-link" href="/?action=delete&amp;id=<?= $product->id() ?>"
                               aria-label="Eliminar <?= $escape($product->name()) ?>">Eliminar</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

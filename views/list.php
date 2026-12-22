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
        <table>
            <caption class="visually-hidden">Catálogo de productos</caption>
            <thead>
                <tr>
                    <th scope="col">Producto</th>
                    <th class="number" scope="col">Precio</th>
                    <th class="number" scope="col">Existencias</th>
                    <th scope="col">Fecha de registro</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <th scope="row">
                        <?= $escape($product->name()) ?>
                        <?php if ($product->description() !== null): ?>
                            <span class="description"><?= $escape($product->description()) ?></span>
                        <?php endif; ?>
                    </th>
                    <td class="number"><?= $escape($product->price()) ?></td>
                    <td class="number"><?= $product->stock() ?></td>
                    <td><time datetime="<?= $escape($product->registeredOn()) ?>"><?= $escape($product->registeredOn()) ?></time></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

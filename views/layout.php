<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Administra el catálogo local de productos y sus existencias.">
    <title><?= $escape($title) ?> · Inventario</title>
    <link rel="stylesheet" href="/inventory.css">
</head>
<body>
<a class="skip-link" href="#main">Saltar al contenido</a>
<header class="masthead">
    <div class="wrap">
        <a class="brand" href="/">Inventario</a>
        <span>Catálogo de almacén</span>
    </div>
</header>
<main id="main" class="wrap" tabindex="-1">
    <?php require __DIR__ . '/' . $view . '.php'; ?>
</main>
</body>
</html>

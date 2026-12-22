<?php
['action' => $action, 'values' => $values, 'errors' => $errors, 'token' => $token] = $data;
$fields = [
    'name' => ['Nombre', 'text', ' required maxlength="100"'],
    'description' => ['Descripción (opcional)', 'textarea', ' maxlength="255"'],
    'price' => ['Precio', 'text', ' required inputmode="decimal"'],
    'stock' => ['Existencias', 'text', ' required inputmode="numeric"'],
];
?>
<div class="page-heading"><div><h1><?= $escape($title) ?></h1><p>Completa los datos del producto.</p></div></div>
<form class="panel form" method="post" action="<?= $escape($action) ?>">
    <input type="hidden" name="_token" value="<?= $escape($token) ?>">
    <?php if ($errors): ?>
        <p class="field-error" role="alert">Corrige los campos indicados e inténtalo de nuevo.</p>
    <?php endif; ?>
    <?php foreach ($fields as $key => [$label, $type, $attributes]): ?>
        <?php $errorAttributes = isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : ''; ?>
        <div class="field">
            <label for="<?= $key ?>"><?= $label ?></label>
            <?php if ($type === 'textarea'): ?>
                <textarea id="<?= $key ?>" name="<?= $key ?>" rows="3"<?= $attributes . $errorAttributes ?>><?= $escape($values[$key]) ?></textarea>
            <?php else: ?>
                <input id="<?= $key ?>" name="<?= $key ?>" type="<?= $type ?>" value="<?= $escape($values[$key]) ?>"<?= $attributes . $errorAttributes ?>>
            <?php endif; ?>
            <?php if (isset($errors[$key])): ?>
                <p class="field-error" id="<?= $key ?>-error"><?= $escape($errors[$key]) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <div class="actions">
        <button class="button primary" type="submit">Guardar producto</button>
        <a class="button" href="/">Cancelar</a>
    </div>
</form>

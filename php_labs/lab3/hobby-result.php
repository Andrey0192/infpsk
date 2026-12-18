<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Данные формы</title>
</head>
<body>
<?php foreach ($params as $key => $value): ?>
    <?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?> =
    <?php if (is_array($value)): ?>
        <br>
        <?php foreach ($value as $item): ?>
            <?= is_array($item) ? 'Array' : htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?><br>
        <?php endforeach; ?>
    <?php else: ?>
        <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?><br>
    <?php endif; ?>
<?php endforeach; ?>
<p><a href="<?= $back ?>">Назад</a></p>
</body>
</html>

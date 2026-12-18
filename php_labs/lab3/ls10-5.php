<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Листинг 10-5</title>
</head>
<body>
<?php foreach ($_POST as $key => $value): ?>
    <?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?> =
    <?= is_array($value) ? 'Array' : htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?><br>
<?php endforeach; ?>
<p><a href="z4-45.php">Назад</a></p>
</body>
</html>

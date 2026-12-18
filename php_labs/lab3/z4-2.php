<?php require __DIR__ . '/alignment.php'; ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Расположение текста</title>
</head>
<body>
<table border="1">
    <tr><td align="<?= $align ?>" valign="<?= $valign ?>" style="width: 100px; height: 100px">Текст</td></tr>
</table>
<form action="z4-2.php" method="get">
    <fieldset>
        <legend>Горизонтальное расположение</legend>
        <?php foreach ($horizontal as $value => $label): ?>
            <label><input type="radio" name="align" value="<?= $value ?>" <?= $align === $value ? 'checked' : '' ?>> <?= $label ?></label>
        <?php endforeach; ?>
    </fieldset>
    <fieldset>
        <legend>Вертикальное расположение</legend>
        <?php foreach ($vertical as $value => $label): ?>
            <label><input type="checkbox" name="valign[]" value="<?= $value ?>" <?= in_array($value, $selectedVertical, true) ? 'checked' : '' ?>> <?= $label ?></label>
        <?php endforeach; ?>
    </fieldset>
    <p><button type="submit">Выполнить</button></p>
</form>
</body>
</html>

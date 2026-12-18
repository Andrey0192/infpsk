<?php
require __DIR__ . '/notebook.php';
$rows = $db->query('SELECT * FROM notebook ORDER BY id');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Записи книжки</title>
</head>
<body>
<h1>Записная книжка</h1>
<?php notebookTable($rows, $fields); ?>
<p><a href="ex2.php">Добавить запись</a> · <a href="ex4.php">Изменить запись</a></p>
</body>
</html>
<?php require __DIR__ . '/z10-6.inc'; ?>

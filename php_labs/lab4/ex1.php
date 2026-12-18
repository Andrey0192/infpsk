<?php
$database = 'sample';
require __DIR__ . '/z10-4.inc';

try {
    $db->query(
        'CREATE TABLE IF NOT EXISTS notebook (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL,
            city VARCHAR(50),
            address VARCHAR(50),
            birthday DATE,
            mail VARCHAR(20) NOT NULL
        )'
    );
    $message = 'Таблица notebook создана.';
} catch (mysqli_sql_exception $exception) {
    $message = 'Нельзя создать таблицу notebook';
}

require __DIR__ . '/z10-6.inc';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Создание таблицы notebook</title>
</head>
<body>
<p><?= $message ?></p>
<p><a href="ex2.php">Добавить запись</a></p>
</body>
</html>

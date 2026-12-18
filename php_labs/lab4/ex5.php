<?php
$database = 'sample';
require __DIR__ . '/z10-4.inc';

try {
    $db->query(
        "INSERT INTO notebook (name, city, address, birthday, mail) VALUES
        ('Анна Иванова', 'Новосибирск', 'Ленина, 10', '2001-04-15', 'anna@example.org'),
        ('Иван Петров', 'Барнаул', 'Молодёжная, 21', '1999-11-07', 'ivan@example.org'),
        ('Ольга Сидорова', 'Томск', 'Советская, 5', '2000-02-19', 'olga@example.org')"
    );
    $message = 'Добавлено записей: ' . $db->affected_rows;
} catch (mysqli_sql_exception $exception) {
    $message = 'Не удалось добавить записи.';
}

require __DIR__ . '/z10-6.inc';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Добавление трёх записей</title>
</head>
<body>
<p><?= $message ?></p>
<p><a href="ex3.php">Посмотреть записи</a></p>
</body>
</html>

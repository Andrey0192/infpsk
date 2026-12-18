<?php
require __DIR__ . '/notebook.php';

$name = postText('name');
$city = postText('city');
$address = postText('address');
$birthday = postText('birthday');
$mail = postText('mail');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '' || $mail === '') {
        $error = 'Введите имя и e-mail.';
    } else {
        $date = $birthday === '' ? null : $birthday;

        try {
            $stmt = $db->prepare(
                'INSERT INTO notebook (name, city, address, birthday, mail) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssss', $name, $city, $address, $date, $mail);
            $stmt->execute();

            header('Location: ex2.php?saved=1', true, 303);
            exit;
        } catch (mysqli_sql_exception $exception) {
            $error = notebookError($exception, 'Не удалось добавить запись.');
        }
    }
}

require __DIR__ . '/z10-6.inc';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Добавление записи</title>
</head>
<body>
<h1>Записная книжка</h1>
<?php if (($_GET['saved'] ?? null) === '1'): ?>
    <p>Запись добавлена.</p>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <p><?= h($error) ?></p>
<?php endif; ?>
<form action="ex2.php" method="post">
    <p><label>Имя <input name="name" maxlength="50" value="<?= h($name) ?>" required></label></p>
    <p><label>Город <input name="city" maxlength="50" value="<?= h($city) ?>"></label></p>
    <p><label>Адрес <input name="address" maxlength="50" value="<?= h($address) ?>"></label></p>
    <p><label>Дата рождения (ГГГГ-ММ-ДД) <input name="birthday" value="<?= h($birthday) ?>"></label></p>
    <p><label>E-mail <input name="mail" maxlength="20" value="<?= h($mail) ?>" required></label></p>
    <p><button type="submit">Записать</button></p>
</form>
<p><a href="ex3.php">Посмотреть записи</a></p>
</body>
</html>

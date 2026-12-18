<?php
require __DIR__ . '/notebook.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$field = postText('field_name');
$value = postText('field_value');
$message = '';
$a_row = null;

if ($id) {
    $stmt = $db->prepare('SELECT * FROM notebook WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $a_row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($a_row === null) {
        $message = 'Запись не найдена.';
    }
}

if ($a_row !== null && isset($_POST['field_name'])) {
    if (!isset($fields[$field])) {
        $message = 'Выберите поле для изменения.';
    } elseif (in_array($field, ['name', 'mail'], true) && $value === '') {
        $message = 'Имя и e-mail не могут быть пустыми.';
    } else {
        $newValue = $field === 'birthday' && $value === '' ? null : $value;

        try {
            $stmt = $db->prepare("UPDATE notebook SET `$field` = ? WHERE id = ?");
            $stmt->bind_param('si', $newValue, $id);
            $stmt->execute();
            $message = $stmt->affected_rows > 0 ? 'Запись изменена.' : 'Значение поля осталось прежним.';
            $a_row[$field] = $newValue;
        } catch (mysqli_sql_exception $exception) {
            $message = notebookError($exception, 'Не удалось изменить запись.');
        }
    }
}

$rows = $a_row === null ? $db->query('SELECT * FROM notebook ORDER BY id') : null;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Изменение записи</title>
</head>
<body>
<h1>Изменение записи</h1>
<?php if ($message !== ''): ?>
    <p><?= h($message) ?></p>
<?php endif; ?>

<?php if ($a_row !== null): ?>
    <form action="ex4.php" method="post">
        <input type="hidden" name="id" value="<?= h($id) ?>">
        <label>Поле
            <select name="field_name">
                <option value="name" <?= $field === 'name' ? 'selected' : '' ?>><?= h($a_row['name']) ?></option>
                <option value="city" <?= $field === 'city' ? 'selected' : '' ?>><?= h($a_row['city']) ?: 'Город (пусто)' ?></option>
                <option value="address" <?= $field === 'address' ? 'selected' : '' ?>><?= h($a_row['address']) ?: 'Адрес (пусто)' ?></option>
                <option value="birthday" <?= $field === 'birthday' ? 'selected' : '' ?>><?= h($a_row['birthday']) ?: 'Дата рождения (пусто)' ?></option>
                <option value="mail" <?= $field === 'mail' ? 'selected' : '' ?>><?= h($a_row['mail']) ?></option>
            </select>
        </label>
        <label>Новое значение <input name="field_value" maxlength="50"></label>
        <p><button type="submit">Заменить</button></p>
    </form>
    <p><a href="ex4.php">Выбрать другую запись</a></p>
<?php elseif ($rows->num_rows > 0): ?>
    <form action="ex4.php" method="post">
        <?php notebookTable($rows, $fields, true); ?>
        <p><button type="submit">Выбрать</button></p>
    </form>
<?php else: ?>
    <p>В записной книжке пока нет записей.</p>
<?php endif; ?>
<p><a href="ex3.php">Посмотреть записи</a></p>
</body>
</html>
<?php require __DIR__ . '/z10-6.inc'; ?>

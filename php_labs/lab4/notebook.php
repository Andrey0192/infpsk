<?php
$database = 'sample';
require __DIR__ . '/z10-4.inc';

$db->query("SET SESSION sql_mode = CONCAT_WS(',', NULLIF(@@SESSION.sql_mode, ''), 'STRICT_TRANS_TABLES')");

$fields = [
    'name' => 'Имя',
    'city' => 'Город',
    'address' => 'Адрес',
    'birthday' => 'Дата рождения',
    'mail' => 'E-mail'
];

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function postText($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function notebookError(mysqli_sql_exception $exception, $message)
{
    if (in_array($exception->getCode(), [1292, 1525], true)) {
        return 'Введите дату в формате ГГГГ-ММ-ДД.';
    }

    if ($exception->getCode() === 1406) {
        return 'Введённое значение слишком длинное.';
    }

    return $message;
}

function notebookTable($rows, $fields, $selectable = false)
{
    ?>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <?php if ($selectable): ?><th>Выбор</th><?php endif; ?>
                <th>ID</th>
                <?php foreach ($fields as $label): ?>
                    <th><?= h($label) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $rows->fetch_assoc()): ?>
            <tr>
                <?php if ($selectable): ?>
                    <td><input type="radio" name="id" value="<?= h($row['id']) ?>" aria-label="Запись <?= h($row['id']) ?>" required></td>
                <?php endif; ?>
                <td><?= h($row['id']) ?></td>
                <?php foreach ($fields as $field => $label): ?>
                    <td><?= h($row[$field]) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php
}

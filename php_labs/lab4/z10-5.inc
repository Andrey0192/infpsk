<?php
function vid_structure($table)
{
    global $db;

    $result = $db->query("SHOW COLUMNS FROM `$table`");
    echo "<h4>Структура таблицы $table</h4>\n";
    echo "<table border=\"1\" cellpadding=\"5\">\n";
    echo '<tr><th>Поле</th><th>Тип</th><th>NULL</th><th>Ключ</th><th>По умолчанию</th><th>Дополнительно</th></tr>';

    while ($row = $result->fetch_row()) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>', htmlspecialchars((string) $value), '</td>';
        }
        echo "</tr>\n";
    }

    echo "</table>\n";
}

function vid_content($table)
{
    global $db;

    $rus_name = [
        'snum' => 'номер продавца',
        'sname' => 'имя продавца',
        'city' => 'город',
        'comm' => 'комиссионные',
        'cnum' => 'номер покупателя',
        'cname' => 'имя покупателя',
        'rating' => 'рейтинг покупателя',
        'onum' => 'номер заказа',
        'amt' => 'стоимость заказа',
        'odate' => 'дата заказа'
    ];

    $result = $db->query("SELECT * FROM `$table`");
    echo "<h4>Содержимое таблицы $table</h4>\n";
    echo "<table border=\"1\" cellpadding=\"5\">\n<tr>";

    foreach ($result->fetch_fields() as $field) {
        $name = $field->name;
        echo '<th>', htmlspecialchars($rus_name[$name] ?? $name), '<br>', htmlspecialchars($name), '</th>';
    }

    echo "</tr>\n";
    while ($row = $result->fetch_row()) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>', htmlspecialchars((string) $value), '</td>';
        }
        echo "</tr>\n";
    }

    echo "</table>\n";
}

$structure = (array) ($_GET['structure'] ?? []);
$content = (array) ($_GET['content'] ?? []);
$shown = false;

foreach (['sal', 'cust', 'ord'] as $table) {
    if (in_array($table, $structure, true)) {
        vid_structure($table);
        $shown = true;
    }

    if (in_array($table, $content, true)) {
        vid_content($table);
        $shown = true;
    }
}

if (!$shown) {
    echo '<p>Выберите, какие таблицы вывести.</p>';
}
?>
<p><a href="z10-1.htm">Возврат к выбору таблицы</a></p>

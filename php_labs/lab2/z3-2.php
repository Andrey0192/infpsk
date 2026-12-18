<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Таблица сложения</title>
    <style>
        table { border-collapse: collapse; }
        td { border: 1px solid; padding: 5px; text-align: center; }
    </style>
</head>
<body>
<?php
$color = 'blue';
echo "<table>\n";

for ($row = 1; $row <= 10; $row++) {
    echo "\t<tr>\n";

    for ($column = 1; $column <= 10; $column++) {
        if ($row === 1 && $column === 1) {
            echo "\t\t<td style=\"color: red\">+</td>\n";
        } elseif ($row === 1 || $column === 1) {
            $number = max($row, $column);
            echo "\t\t<td style=\"color: $color\">$number</td>\n";
        } else {
            $sum = $row + $column;
            echo "\t\t<td>$sum</td>\n";
        }
    }

    echo "\t</tr>\n";
}

echo "</table>\n";
?>
</body>
</html>

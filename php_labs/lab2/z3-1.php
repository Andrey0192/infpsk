<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Таблица Пифагора</title>
    <style>
        table { border-collapse: collapse; }
        td { border: 1px solid; padding: 5px; text-align: center; }
    </style>
</head>
<body>
<?php
$color = 'lightblue';
echo "<table>\n";

$row = 1;
while ($row <= 10) {
    echo "\t<tr>\n";
    $column = 1;

    while ($column <= 10) {
        $product = $row * $column;
        $style = $row === $column ? " style=\"background-color: $color\"" : '';
        echo "\t\t<td$style>$product</td>\n";
        $column++;
    }

    echo "\t</tr>\n";
    $row++;
}

echo "</table>\n";
?>
</body>
</html>

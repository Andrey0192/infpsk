<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Ассоциативный массив</title>
</head>
<body>
<?php
function printCustomer($cust)
{
    echo "<ul>\n";
    foreach ($cust as $key => $value) {
        echo "<li>$key: $value</li>\n";
    }
    echo "</ul>\n";
}

$cust = [
    'cnum' => 2001,
    'cname' => 'Hoffman',
    'city' => 'London',
    'snum' => 1001,
    'rating' => 100
];

echo '<p>Исходный массив</p>';
printCustomer($cust);

asort($cust);
echo '<p>Сортировка по значениям</p>';
printCustomer($cust);

ksort($cust);
echo '<p>Сортировка по ключам</p>';
printCustomer($cust);

sort($cust);
echo '<p>Сортировка с перенумерацией ключей</p>';
printCustomer($cust);
?>
</body>
</html>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Треугольные числа и квадраты</title>
    <style>
        p { white-space: pre-wrap; }
    </style>
</head>
<body>
<?php
$treug = [];
for ($n = 1; $n <= 10; $n++) {
    $treug[] = intdiv($n * ($n + 1), 2);
}
echo '<p>Треугольные числа: ', implode('  ', $treug), '</p>';

$kvd = [];
for ($n = 1; $n <= 10; $n++) {
    $kvd[] = $n * $n;
}
echo '<p>Квадраты: ', implode('  ', $kvd), '</p>';

$rez = array_merge($treug, $kvd);
echo '<p>Объединённый массив: ', implode('  ', $rez), '</p>';

sort($rez);
echo '<p>После сортировки: ', implode('  ', $rez), '</p>';

array_shift($rez);
echo '<p>Без первого элемента: ', implode('  ', $rez), '</p>';

$rez1 = array_unique($rez);
echo '<p>Без повторов: ', implode('  ', $rez1), '</p>';
?>
</body>
</html>

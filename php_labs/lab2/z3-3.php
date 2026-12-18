<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Приветствие</title>
</head>
<body>
<?php
function Ru($color)
{
    echo "<p style=\"color: $color\">Здравствуйте!</p>";
}

function En($color)
{
    echo "<p style=\"color: $color\">Hello!</p>";
}

function Fr($color)
{
    echo "<p style=\"color: $color\">Bonjour!</p>";
}

function De($color)
{
    echo "<p style=\"color: $color\">Guten Tag!</p>";
}

$lang = $_GET['lang'] ?? 'Ru';
$color = $_GET['color'] ?? 'black';

if (!is_string($color) || !preg_match('/\A[a-zA-Z]+\z/', $color)) {
    $color = 'black';
}

if (in_array($lang, ['Ru', 'En', 'Fr', 'De'], true)) {
    $lang($color);
} else {
    echo '<p>язык неизвестен</p>';
}
?>
</body>
</html>

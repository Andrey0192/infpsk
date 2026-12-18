<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Название языка</title>
</head>
<body>
<?php
$lang = $_GET['lang'] ?? '';

if ($lang === 'ru') {
    echo 'русский';
} elseif ($lang === 'en') {
    echo 'английский';
} elseif ($lang === 'fr') {
    echo 'французский';
} elseif ($lang === 'de') {
    echo 'немецкий';
} else {
    echo 'язык неизвестен';
}
?>
</body>
</html>

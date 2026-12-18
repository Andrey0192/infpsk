<?php
$list_sites = [
    'https://www.yandex.ru/',
    'https://www.rambler.ru/',
    'https://www.google.com/',
    'https://search.yahoo.com/'
];

$site = $_GET['site'] ?? '';
if (in_array($site, $list_sites, true)) {
    header('Location: ' . $site);
    exit;
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Поисковые системы</title>
</head>
<body>
<form action="z4-5.php" method="get">
    <select name="site" aria-label="Поисковые системы" required>
        <option value="">Поисковые системы</option>
        <?php
        $i = 0;
        while ($i < count($list_sites)) {
            $url = htmlspecialchars($list_sites[$i], ENT_QUOTES, 'UTF-8');
            $host = parse_url($url, PHP_URL_HOST);
            echo "<option value=\"$url\">$host</option>\n";
            $i++;
        }
        ?>
    </select>
    <button type="submit">Перейти</button>
</form>
</body>
</html>

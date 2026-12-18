<?php
$user = $_POST['user'] ?? '';
$user = is_string($user) ? trim($user) : '';
$answers = $_POST['answer'] ?? [];
$otv = ['6', '9', '4', '1', '3', '2', '5', '8', '7'];
$correct = 0;

foreach ($otv as $index => $answer) {
    if (is_array($answers) && ($answers[$index] ?? null) === $answer) {
        $correct++;
    }
}

switch ($correct) {
    case 9:
        $grade = 'великолепно знаете географию';
        break;
    case 8:
        $grade = 'отлично знаете географию';
        break;
    case 7:
        $grade = 'очень хорошо знаете географию';
        break;
    case 6:
        $grade = 'хорошо знаете географию';
        break;
    case 5:
        $grade = 'удовлетворительно знаете географию';
        break;
    case 4:
        $grade = 'терпимо знаете географию';
        break;
    case 3:
        $grade = 'плохо знаете географию';
        break;
    case 2:
        $grade = 'очень плохо знаете географию';
        break;
    default:
        $grade = 'вообще не знаете географию';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Результат теста</title>
</head>
<body>
<?php if ($user === ''): ?>
    <p>Введите ваше имя.</p>
<?php else: ?>
    <p><?= htmlspecialchars($user, ENT_QUOTES, 'UTF-8') ?>, вы <?= $grade ?>.</p>
    <p>Правильных ответов: <?= $correct ?> из <?= count($otv) ?>.</p>
<?php endif; ?>
<p><a href="z4-3a.htm">Назад</a></p>
</body>
</html>

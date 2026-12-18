<?php
$horizontal = ['left' => 'слева', 'center' => 'по центру', 'right' => 'справа'];
$vertical = ['top' => 'сверху', 'middle' => 'посередине', 'bottom' => 'внизу'];

$align = $_GET['align'] ?? 'left';
if (!in_array($align, array_keys($horizontal), true)) {
    $align = 'left';
}

$selectedVertical = (array) ($_GET['valign'] ?? []);
$valign = 'top';

foreach ($selectedVertical as $choice) {
    if (in_array($choice, array_keys($vertical), true)) {
        $valign = $choice;
        break;
    }
}

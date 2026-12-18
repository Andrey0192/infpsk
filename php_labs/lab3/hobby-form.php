<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Выбор увлечений</title>
</head>
<body>
<form action="<?= $handler ?>" method="post">
    <p><label>Введите ваше имя <input type="text" name="user"></label></p>
    <fieldset>
        <legend>Что вы любите делать в свободное время?</legend>
        <label><input type="checkbox" name="hobby[]" value="слушать музыку"> слушать музыку</label><br>
        <label><input type="checkbox" name="hobby[]" value="читать книгу"> читать книгу</label><br>
        <label><input type="checkbox" name="hobby[]" value="смотреть телевизор"> смотреть телевизор</label><br>
        <label><input type="checkbox" name="hobby[]" value="гулять на улице"> гулять на улице</label>
    </fieldset>
    <p><button type="submit">Выбор сделан</button></p>
</form>
</body>
</html>

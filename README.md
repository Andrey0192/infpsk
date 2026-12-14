# Запуск

Нужен Python 3.10 или новее.

## Python
Задания на треугольник Паскаля ,скобочную последовательность и Шифр Цезаря

```text
python python/pascal.py
python python/brackets.py
python python/caesar.py
```

Для шифра указатьб 
путь к текстовому файлу UTF-8, целый сдвиг и язык (`en` или `ru`). Результат появится рядом с исходным файлом.

## Django и Flask

```text
python -m pip install -r requirements.txt
```

### Django

```text
python django_app/manage.py migrate
python django_app/manage.py createsuperuser
python django_app/manage.py runserver
```

Страницы доступны по адресу http://127.0.0.1:8000/, панель администратора по адресу http://127.0.0.1:8000/admin/.

### Flask

```text
python -m flask --app flask_app/app.py init-db
python -m flask --app flask_app/app.py run
```

Откройте http://127.0.0.1:5000/. Чтобы добавлять и изменять записи, зарегистрируйтесь и войдите.

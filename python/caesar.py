from itertools import count
from pathlib import Path
from string import ascii_lowercase

ALPHABETS = {
    "en": ascii_lowercase,
    "ru": "абвгдеёжзийклмнопрстуфхцчшщъыьэюя",
}


def encrypt(text, shift, alphabet):
    shift %= len(alphabet)
    shifted = alphabet[shift:] + alphabet[:shift]
    table = str.maketrans(alphabet + alphabet.upper(), shifted + shifted.upper())
    return text.translate(table)


def save_encrypted(source, text):
    for number in count(1):
        suffix = "" if number == 1 else f"_{number}"
        output = source.with_name(f"{source.stem}_encrypted{suffix}{source.suffix}")
        try:
            with output.open("x", encoding="utf-8", newline="") as file:
                file.write(text)
        except FileExistsError:
            continue
        return output


def main():
    source = Path(input("Путь к файлу UTF-8: ").strip().strip('"')).expanduser()

    try:
        shift = int(input("Сдвиг: "))
    except ValueError:
        print("Сдвиг должен быть целым числом.")
        return

    language = input("Язык (en/ru): ").strip().lower()
    if language not in ALPHABETS:
        print("Введите en или ru.")
        return

    try:
        with source.open(encoding="utf-8", newline="") as file:
            text = file.read()
        result = save_encrypted(source, encrypt(text, shift, ALPHABETS[language]))
    except (OSError, UnicodeError) as error:
        print(f"Ошибка при работе с файлом: {error}")
        return

    print(f"Файл сохранён: {result}")


if __name__ == "__main__":
    main()

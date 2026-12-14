def main():

    while True:
        try:
            n = int(input("Введите число строк: "))
        except ValueError:
            print("Введите целое положительное число.")
            continue
        except (EOFError, KeyboardInterrupt):
            return

        if n > 0:
            break

        print("Введите целое положительное число.")

    row = [1]
    for _ in range(n):
        print(*row)
        row = [1] + [left + right for left, right in zip(row, row[1:])] + [1]


if __name__ == "__main__":
    main()

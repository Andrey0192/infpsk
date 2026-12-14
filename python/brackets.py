def is_balanced(sequence):
    pairs = {")": "(", "]": "[", "}": "{"}
    opening = set(pairs.values())
    stack = []

    for bracket in sequence:
        if bracket in opening:
            stack.append(bracket)
        elif bracket not in pairs or not stack or stack.pop() != pairs[bracket]:
            return False

    return not stack


def main():
    sequence = input("Введите скобочную последовательность: ").strip()
    if is_balanced(sequence):
        print("Правильная последовательность")
    else:
        print("Неправильная последовательность")


if __name__ == "__main__":
    main()

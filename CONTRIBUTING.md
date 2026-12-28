# Contributing

## Naming rules

| Item | Rule | Example |
| --- | --- | --- |
| Pattern docs folder | `kebab-case` | `docs/patterns/behavioral/strategy/` |
| Algorithm docs folder | four-digit LeetCode number and `kebab-case` name | `docs/algorithms/arrays/0001-two-sum/` |
| PHP folder and namespace | `PascalCase` | `Patterns/Behavioral/Strategy` |
| Java package | lowercase, no separators | `patterns.behavioral.strategy` |
| Class | `PascalCase`, same name in both languages | `TwoSum` |
| Test class | class name and `Test` | `TwoSumTest` |

## Add a pattern

1. Copy `docs/_templates/pattern.md` to `docs/patterns/<type>/<pattern>/README.md` and fill it in.
2. Add the PHP code to `php/src/Patterns/<Type>/<Pattern>/`.
3. Add the PHP tests to the same folder under `php/tests/`.
4. Add the Java code to `java/src/main/java/com/example/sandbox/patterns/<type>/<pattern>/`.
5. Add the Java tests to the same package under `java/src/test/java/`.
6. Add a row to the patterns table in `README.md`.

## Add an algorithm

1. Copy `docs/_templates/algorithm.md` to `docs/algorithms/<topic>/<number>-<name>/README.md` and fill it in.
2. Add the PHP class to `php/src/Algorithms/<Topic>/`.
3. Add the PHP test to the same folder under `php/tests/`.
4. Add the Java class to `java/src/main/java/com/example/sandbox/algorithms/<topic>/`.
5. Add the Java test to the same package under `java/src/test/java/`.
6. Add a row to the algorithms table in `README.md`.

## Before you finish

- Start every PHP file with `declare(strict_types=1);`.
- Keep the behavior and test cases the same in both languages.
- Test normal cases and edge cases.
- Describe LeetCode tasks in your own words. Do not copy the original text.
- Use simple English.
- Run all tests in both languages. The commands are in [README.md](README.md#run-the-tests).

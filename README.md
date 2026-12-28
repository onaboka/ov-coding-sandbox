# ov-coding-sandbox

A learning repository for design patterns and LeetCode algorithms.
Each example is written in both PHP and Java, with the same behavior and tests.

## Structure

```text
docs/   explanations and templates
php/    PHP code (src/) and tests (tests/)
java/   Java code (src/main/) and tests (src/test/)
```

Patterns are grouped by type (for example, `behavioral`).
Algorithms are grouped by topic (for example, `arrays`).

## Run the tests

### PHP

You need PHP 8.2 or newer and Composer.

```bash
cd php
composer install
composer test
```

### Java

You need Java 21 or newer and Maven.

```bash
cd java
mvn test
```

## Patterns

| Pattern | Type | Docs | PHP | Java |
| --- | --- | --- | --- | --- |
| Strategy | Behavioral | [Docs](docs/patterns/behavioral/strategy/README.md) | [PHP](php/src/Patterns/Behavioral/Strategy/) | [Java](java/src/main/java/com/example/sandbox/patterns/behavioral/strategy/) |

## Algorithms

| No. | Algorithm | Topic | Docs | PHP | Java |
| --- | --- | --- | --- | --- | --- |
| 0001 | Two Sum | Arrays | [Docs](docs/algorithms/arrays/0001-two-sum/README.md) | [PHP](php/src/Algorithms/Arrays/TwoSum.php) | [Java](java/src/main/java/com/example/sandbox/algorithms/arrays/TwoSum.java) |

## Add more examples

See [CONTRIBUTING.md](CONTRIBUTING.md).

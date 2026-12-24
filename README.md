# Вычислитель отличий (PHP)

[![hexlet-check](https://github.com/temuryqudrat/php-project-48/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/temuryqudrat/php-project-48/actions)
[![CI](https://github.com/temuryqudrat/php-project-48/actions/workflows/ci.yml/badge.svg)](https://github.com/temuryqudrat/php-project-48/actions/workflows/ci.yml)

В этом проекте отрабатывается работа с коллекциями. Изучаются способы построения и обхода деревьев. Вы познакомитесь с разными форматами данных (json, yml), научитесь их парсить и формировать. Начнете писать тесты (PHPUnit) и освоите разработку через них. Познакомитесь с непрерывной интеграцией (CI) и элементами экстремального программирования (XP). Прокачаете ООП мышление.

Учебный проект Хекслета: https://ru.hexlet.io/programs/php
Как это должно работать: https://asciinema.org/a/Pe6QypnLEmFWssNAjCOJN1iii

## Стек

- PHP

## Установка

<!-- Опишите установку: клонирование, зависимости, переменные окружения -->

```bash
git clone https://github.com/temuryqudrat/php-project-48.git
cd php-project-48
composer install
```

Для запуска `gendiff` по имени добавьте каталог `bin` в `PATH`.
Выполните из корня проекта:

```bash
export PATH="$PWD/bin:$PATH"
```

## Использование

```bash
gendiff -h
gendiff file1.json file2.json
gendiff tests/fixtures/file1.json tests/fixtures/file2.json
gendiff tests/fixtures/file1.yml tests/fixtures/file2.yaml
gendiff --format plain tests/fixtures/file1.json tests/fixtures/file2.json
gendiff --format json file1.json file2.json
```

[Запись asciinema со сравнением JSON-файлов](https://asciinema.org/a/sM6xno7P164k0G6F)

[Запись asciinema со сравнением YAML-файлов](https://asciinema.org/a/P5mUS30MqFhmp8e7)

[Запись asciinema с форматом stylish по умолчанию и явным выбором](https://asciinema.org/a/ipLeygj8eCkGZKc5)

[Запись asciinema с рекурсивным сравнением JSON-файлов](https://asciinema.org/a/JqzjjIa8bLB68SgZ)

[Запись asciinema с форматом plain](https://asciinema.org/a/DdRVyh5bLu8B4F4h)

[Запись asciinema с выводом отчёта в JSON](https://asciinema.org/a/NO3YThSuhUwDkeRC)

### Вызов из PHP

```php
<?php

use function Differ\Differ\genDiff;

require __DIR__ . '/vendor/autoload.php';

echo genDiff('file1.json', 'file2.json'), PHP_EOL;
```

## Проверки

```bash
make lint
make test
make test-coverage
```

Для подсчёта покрытия нужен PCOV или Xdebug. Отчёт Clover сохраняется в
`build/coverage.xml`. Минимальное покрытие строк по умолчанию — 80%, его можно
задать через `COVERAGE_MIN`.

---

<details>
<summary>Автоматические тесты Хекслета</summary>

Тесты запускаются на каждый коммит. За запуск отвечает файл `.github/workflows/hexlet-check.yml` — не удаляйте и не переименовывайте ни его, ни репозиторий.

</details>

## О Хекслете

[Хекслет](https://ru.hexlet.io/) — школа программирования: авторские программы обучения с практикой, поддержкой наставников и реальными проектами, которые остаются в резюме. Этот репозиторий — один из таких проектов.

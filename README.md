# Вычислитель отличий (PHP)

[![hexlet-check](https://github.com/aniamarkh/php-project-48/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/aniamarkh/php-project-48/actions)
[![CI](https://github.com/aniamarkh/php-project-48/actions/workflows/ci.yml/badge.svg)](https://github.com/aniamarkh/php-project-48/actions/workflows/ci.yml)

В этом проекте отрабатывается работа с коллекциями. Изучаются способы построения и обхода деревьев. Вы познакомитесь с разными форматами данных (json, yml), научитесь их парсить и формировать. Начнете писать тесты (PHPUnit) и освоите разработку через них. Познакомитесь с непрерывной интеграцией (CI) и элементами экстремального программирования (XP). Прокачаете ООП мышление.

Учебный проект Хекслета: https://ru.hexlet.io/programs/php
Как это должно работать: https://asciinema.org/a/Pe6QypnLEmFWssNAjCOJN1iii

## Стек

- PHP

## Установка

Для разработки нужны PHP 8.1 или новее, Composer и Make.

```bash
git clone https://github.com/aniamarkh/php-project-48.git
cd php-project-48
make install
```

## Использование

Сравнение двух плоских JSON-файлов

```bash
./bin/gendiff file1.json file2.json
```

```text
{
  - follow: false
  host: hexlet.io
  - proxy: 123.234.53.22
  - timeout: 50
  + timeout: 20
  + verbose: true
}
```

Функция `genDiff()` принимает относительные или абсолютные пути и возвращает строку с различиями.

[![Демонстрация gendiff](https://asciinema.org/a/eiXuDYvGbgErtSB1.svg)](https://asciinema.org/a/eiXuDYvGbgErtSB1)

## Проверки

Для покрытия требуется Xdebug с режимом `coverage` или PCOV. В GitHub Actions Xdebug подключается через `setup-php`.

```bash
make lint
make test
make test-coverage
```

`make lint` проверяет PHP-код через PHP_CodeSniffer по стандарту PSR-12.

`make test-coverage` запускает тесты, сохраняет Clover-отчёт в `build/logs/clover.xml` и проверяет покрытие строк в `src`. Порог 80% задаётся переменной `COVERAGE_MIN` в Makefile. При покрытии ниже порога команда завершается с ошибкой.

```bash
make test-coverage COVERAGE_MIN=90
```

GitHub Actions запускает установку зависимостей, линтер и тесты с проверкой покрытия при каждом push и pull request.

---

<details>
<summary>Автоматические тесты Хекслета</summary>

Тесты запускаются на каждый коммит. За запуск отвечает файл `.github/workflows/hexlet-check.yml` — не удаляйте и не переименовывайте ни его, ни репозиторий.

</details>

## О Хекслете

[Хекслет](https://ru.hexlet.io/) — школа программирования: авторские программы обучения с практикой, поддержкой наставников и реальными проектами, которые остаются в резюме. Этот репозиторий — один из таких проектов.

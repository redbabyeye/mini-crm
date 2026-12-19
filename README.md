# Mini CRM для малого бизнеса

ЛР1 и ЛР2. Планирование и каркас сервиса.

**Дисциплина** — «Методы оптимизации в разработке программных решений».

**Преподаватель** — Гаспарян Эдик Арамович.

**Участники** — [redbabyeye](https://github.com/redbabyeye) и [KotZaglot](https://github.com/KotZaglot).

Небольшая дизайн-студия ведёт клиентов, сделки, дела и договорённости в одном месте. Владелец видит сумму выигранных заказов за выбранный период. Сервер использует PHP 8.4 и Laravel 13, данные хранятся в PostgreSQL 17.

## Запуск

В корне проекта выполните `docker compose up`. Для пересборки после изменений используйте `docker compose up --build`.

Откройте [Swagger UI](http://localhost:8080/docs), выберите GET /api/health и нажмите **Try it out → Execute**. Приложение выполняет SELECT 1. При доступной базе ответ будет `200 {"status":"ok"}`, при ошибке подключения — `503 {"status":"unavailable"}`. [Схема OpenAPI](http://localhost:8080/openapi.json) и файлы Swagger загружаются локально. Пока доступна только проверка соединения.

HTTP-сервер PHP предназначен для локальной разработки. Если порт занят, задайте APP_PORT в .env. Для постоянного ключа Laravel укажите APP_KEY в .env, иначе при старте генерируется временный ключ. Пароль DB_PASSWORD меняйте до первого создания тома. PostgreSQL доступен внутри сети Compose по адресу db:5432. Команда `docker compose down` остановит сервис и сохранит данные в томе pgdata.

[Ветки и ревью](docs/02-pipeline/branching.md) · [Исходники API](src/) · [Тесты](tests/)

Для запуска тестов установите зависимости командой `composer install` на PHP 8.4 с pdo_pgsql, запустите Compose и выполните из корня проекта:

```sh
docker compose run --rm --no-deps -v ./vendor:/app/vendor:ro -v ./tests:/app/tests:ro app php vendor/bin/phpunit tests --do-not-cache-result
```

## Планирование

**[Итоги расчёта](docs/01-planning/summary.md)** · [Задачи](https://github.com/redbabyeye/mini-crm/issues) · [Доска задач](docs/01-planning/board.md) · [GitHub Projects](https://github.com/redbabyeye/mini-crm/projects) · [Проверка изменений](https://github.com/redbabyeye/mini-crm/pulls)

Для первого выпуска выбраны 8 из 16 историй. Они занимают 30 из 31 доступного балла. В основе расчёта лежит модель двух раундов Planning Poker. В отчёте показано, как изменится состав выпуска при сокращении ёмкости на 20 %.

## Материалы работы

| Задание | Материалы |
|---|---|
| 1.1 | [Видение продукта](docs/01-planning/vision.md) |
| 1.2 | [Карта историй](docs/01-planning/story-map.md) и [бэклог с проверкой INVEST](docs/01-planning/backlog.md) |
| 1.3 | [Два раунда оценок и три точки](docs/01-planning/estimates.md) |
| 1.4 | [WSJF, ёмкость и задача о рюкзаке](docs/01-planning/prioritization.md) |
| 1.5 | [Сеть, критический путь и прогноз](docs/01-planning/release-plan.md) |
| 1.6 | [Процесс, WIP и критерии готовности](docs/01-planning/process.md), [рабочее соглашение](docs/01-planning/team-agreement.md) |
| Защита | [Краткий план выступления и ответы](docs/01-planning/defense.md) |

## Взаимная проверка

| Ведёт | Проверяет | Задачи |
|---|---|---|
| redbabyeye | KotZaglot | [№17 · Видение и карта](https://github.com/redbabyeye/mini-crm/issues/17), [№19 · Сетевой график и процесс](https://github.com/redbabyeye/mini-crm/issues/19) |
| KotZaglot | redbabyeye | [№18 · Бэклог и расчёты](https://github.com/redbabyeye/mini-crm/issues/18), [№20 · Доска и сдача](https://github.com/redbabyeye/mini-crm/issues/20) |

## Командная работа

[Инструкция для пары](docs/01-planning/github.md) · [Таблица полей для доски](docs/01-planning/data/board.csv) · [Повтор расчётов](docs/01-planning/reproduce.md).

[Первый выпуск](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3AMVP) и [отложенные истории](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3ALater) разделены метками. Номер истории в бэклоге сохраняется при переносе в Issues. Все функции пока находятся на этапе планирования.

После взаимной проверки принятую версию отмечаем тегом `lab1` в [списке тегов](https://github.com/redbabyeye/mini-crm/tags).

## Структура

В `docs/01-planning` лежат отчёты, входные данные, графики и протоколы вычислений. В `scripts` находятся PHP-инструменты, в `scripts/course` сохранены три исходных расчётных скрипта преподавателя. Пустые каталоги обозначают структуру из общего задания.

[ЛР2. Как изменилось время CI](docs/02-pipeline/ci-optimization.md)

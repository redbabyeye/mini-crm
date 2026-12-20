# Mini CRM для малого бизнеса

ЛР1–ЛР3. Планирование, API на Laravel, CI и публикация Docker-образа.

**Дисциплина** — «Методы оптимизации в разработке программных решений».

**Преподаватель** — Гаспарян Эдик Арамович.

**Участники** — [redbabyeye](https://github.com/redbabyeye) и [KotZaglot](https://github.com/KotZaglot).

Небольшая дизайн-студия ведёт клиентов, сделки, дела и договорённости в одном месте. Отчёт по выигранным заказам пока в планах. Сервер использует PHP 8.4 и Laravel 13, данные хранятся в PostgreSQL 17.

## Запуск

В корне проекта выполните `docker compose up`. Для пересборки после изменений используйте `docker compose up --build`.

Откройте [Swagger UI](http://localhost:8080/docs), выберите GET /api/health и нажмите **Try it out → Execute**. Приложение выполняет SELECT 1. При доступной базе ответ будет `200 {"status":"ok"}`, при ошибке подключения — `503 {"status":"unavailable"}`. [Схема OpenAPI](http://localhost:8080/openapi.json) и файлы Swagger загружаются локально. Для работы с клиентами нажмите Authorize. Локальные учётные записи — `anna` с паролем `demo-anna` и `ivan` с паролем `demo-ivan`. Собственные ANNA_PASSWORD и IVAN_PASSWORD задаются в .env до первого запуска миграций. Для демонстрации используйте только вымышленные контакты. HTTP Basic без TLS подходит только для локального запуска.

HTTP-сервер PHP предназначен для локальной разработки. Если порт занят, задайте APP_PORT в .env. Для постоянного ключа Laravel укажите APP_KEY в .env, иначе при старте генерируется временный ключ. Пароль DB_PASSWORD меняйте до первого создания тома. PostgreSQL доступен внутри сети Compose по адресу db:5432. Команда `docker compose down` остановит сервис и сохранит данные в томе pgdata.

[Ветки и ревью](docs/02-pipeline/branching.md) · [Исходники API](src/) · [Тесты](tests/)

Для тестов нужны PHP 8.4 с pdo_pgsql, `composer install` и отдельная PostgreSQL с пустой базой `mini_crm_test`. Задайте APP_ENV=testing, DB_CONNECTION=pgsql, DB_DATABASE=mini_crm_test, DB_HOST, DB_USERNAME и DB_PASSWORD. Для тестовых менеджеров используется пароль test-password. Выполните `php artisan migrate --force` и `vendor/bin/phpunit tests`. В CI база создаётся заново для каждой проверки.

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

[Первый выпуск](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3AMVP) и [отложенные истории](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3ALater) разделены метками. Номер истории в бэклоге сохраняется при переносе в Issues. В API реализованы US01–US08.

После взаимной проверки принятую версию отмечаем тегом `lab1` в [списке тегов](https://github.com/redbabyeye/mini-crm/tags).

## Как проверить US01–US04 в Swagger

После авторизации под anna используйте идентификаторы из ответов API.

1. Создайте клиента через `POST /api/clients`. Повтор с тем же email в верхнем регистре вернёт существующую карточку.
2. Передайте его `client_id` в `POST /api/deals` и укажите сумму в целых рублях. У новой сделки версия 1.
3. Пока сделка открыта, создайте звонок через `POST /api/activities`. Укажите `deal_id` и дату в формате ГГГГ-ММ-ДД. В `GET /api/activities` будет ссылка на сделку.
4. Выполните `PATCH /api/activities/{id}/complete`. Звонок исчезнет из списка, а `GET /api/activities/{id}` покажет время выполнения.
5. Через `PATCH /api/deals/{id}/stage` отправьте negotiation с версией 1, затем won с версией 2. Проверьте `GET /api/deals?stage=won`. Повторная отправка версии 2 вернёт 409.

## Как проверить US05–US08 в Swagger

В разделе «Клиенты» добавьте заметку через POST /api/clients/{id}/notes, откройте карточку и проверьте автора. В списке клиентов укажите часть названия в q. Через PATCH /api/clients/{id} измените телефон или email. В разделе «Отчёты» задайте даты from и to для GET /api/sales. Учитываются выигранные сделки за оба граничных дня по Москве.

## ЛР3

[Качество кода и тесты](docs/03-quality/quality-report.md) · [Технический долг](docs/03-quality/tech-debt.md) · [Нагрузка](docs/03-quality/performance.md) · [Публикация и журнал](docs/03-quality/deployments.md)

После ревью, слияния и проверки выпуска фиксируем принятую версию [тегом lab3](https://github.com/redbabyeye/mini-crm/tags).

## Структура

В `docs/01-planning` лежат отчёты, входные данные, графики и протоколы вычислений. В `scripts` находятся PHP-инструменты, в `scripts/course` сохранены три исходных расчётных скрипта преподавателя. Пустые каталоги обозначают структуру из общего задания.

[ЛР2. Как изменилось время CI](docs/02-pipeline/ci-optimization.md)

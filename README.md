# Mini CRM для малого бизнеса

Лабораторная работа № 1. Проектирование процесса и планирование продукта.

**Дисциплина** — «Методы оптимизации в разработке программных решений».

**Преподаватель** — Гаспарян Эдик Арамович.

**Участники** — [redbabyeye](https://github.com/redbabyeye) и [KotZaglot](https://github.com/KotZaglot).

Небольшая дизайн-студия ведёт клиентов, сделки, дела и договорённости в одном месте. Владелец видит сумму выигранных заказов за выбранный период. Планируемый стек — PHP 8.3 для сервера и шаблонов интерфейса, MySQL 8.4, PDO и REST API.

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

[Проверка бэклога, расчётов и доски](docs/01-planning/review.md)

## Структура

В `docs/01-planning` лежат отчёты, входные данные, графики и протоколы вычислений. В `scripts` находятся PHP-инструменты, в `scripts/course` сохранены три исходных расчётных скрипта преподавателя. Пустые каталоги обозначают структуру из общего задания.

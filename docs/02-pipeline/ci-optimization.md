# ЛР2. Сколько времени занимает CI

Сравниваем четыре версии одного конвейера. Во всех версиях одинаковые Dockerfile, composer.lock и два теста PHPUnit с PostgreSQL 17. Запуски выполнялись на ubuntu-latest с PHP 8.4 в [PR №25](https://github.com/redbabyeye/mini-crm/pull/25).

Каждый коммит запускал первую попытку. Остальные замеры получены повторным запуском того же workflow на том же коммите. Серии разных версий частично пересекались по времени. Первые попытки с холодным кешем включены в выборку.

## Результаты

В таблице указано время в секундах. Ссылки в названиях ведут на соответствующую версию конвейера.

| Версия | Попытки GitHub Actions | Время попыток | Медиана |
|---|---|---|---:|
| [Базовый](https://github.com/redbabyeye/mini-crm/blob/f060ba1/.github/workflows/ci.yml) | [1](https://github.com/redbabyeye/mini-crm/actions/runs/50489299971/attempts/1) · [2](https://github.com/redbabyeye/mini-crm/actions/runs/50489299971/attempts/2) · [3](https://github.com/redbabyeye/mini-crm/actions/runs/50489299971/attempts/3) · [4](https://github.com/redbabyeye/mini-crm/actions/runs/50489299971/attempts/4) · [5](https://github.com/redbabyeye/mini-crm/actions/runs/50489299971/attempts/5) | 79, 85, 78, 88, 91 | 85 |
| [Кеш Composer](https://github.com/redbabyeye/mini-crm/blob/7084ee0/.github/workflows/ci.yml) | [1](https://github.com/redbabyeye/mini-crm/actions/runs/50489447754/attempts/1) · [2](https://github.com/redbabyeye/mini-crm/actions/runs/50489447754/attempts/2) · [3](https://github.com/redbabyeye/mini-crm/actions/runs/50489447754/attempts/3) | 91, 76, 84 | 84 |
| [Кеш Docker](https://github.com/redbabyeye/mini-crm/blob/686cf38/.github/workflows/ci.yml) | [1](https://github.com/redbabyeye/mini-crm/actions/runs/50489618376/attempts/1) · [2](https://github.com/redbabyeye/mini-crm/actions/runs/50489618376/attempts/2) · [3](https://github.com/redbabyeye/mini-crm/actions/runs/50489618376/attempts/3) | 141, 87, 100 | 100 |
| [Параллельные задания](https://github.com/redbabyeye/mini-crm/blob/da4896d/.github/workflows/ci.yml) | [1](https://github.com/redbabyeye/mini-crm/actions/runs/50502753716/attempts/1) · [2](https://github.com/redbabyeye/mini-crm/actions/runs/50502753716/attempts/2) · [3](https://github.com/redbabyeye/mini-crm/actions/runs/50502753716/attempts/3) | 49, 42, 56 | 49 |

```text
Базовый                ██████████████████████████ 85 с
Кеш Composer           █████████████████████████ 84 с
Кеш Docker             ██████████████████████████████ 100 с
Параллельные задания   ███████████████ 49 с
```

## Медианы по этапам, с

| Этап | База | + Composer | + Docker | Параллельно |
|---|---:|---:|---:|---:|
| Ожидание первого задания | 8 | 8 | 10 | 9 |
| Подготовка PostgreSQL | 19 | 21 | 15 | 14 |
| Установка PHP | 3 | 3 | 3 | 2 |
| Работа с кешем Composer | — | 2 | 2 | 2 |
| Проверка и установка зависимостей | 5 | 2 | 2 | 2 |
| Синтаксис и Pint | 1 | 1 | 2 | 1 |
| PHPUnit | 0 | 0 | 0 | 0 |
| Настройка Buildx | — | — | 12 | 18 |
| Сборка образа | 42 | 41 | 21 | 18 |
| Финиш verify от старта | 84 | 84 | 100 | 36 |
| Финиш image от старта | — | — | — | 49 |

В [runs.csv](runs.csv) время total взято от run_started_at до updated_at завершённой попытки. Время этапов рассчитано по started_at и completed_at шагов. Ноль означает, что начало и конец попали в одну секунду. В total входят ожидание, служебные шаги и завершение контейнеров. Медианы отдельных этапов не складываются.

## Что изменилось

1. Кеш Composer сократил установку зависимостей с 5 до 2 с. Сам кеш занял ещё 2 с. Медиана конвейера уменьшилась всего на секунду.
2. С кешем слоёв Docker этап сборки сократился с 41 до 21 с, но появилась настройка Buildx. Первый прогон занял 141 с, повторные — 87 и 100 с. По общему времени ускорения на этом шаге нет.
3. Вынесли image в отдельное задание. Теперь проверка PHP и сборка идут одновременно. Критический путь проходит через image во всех трёх попытках. От старта до завершения image прошло 49, 42 и 55 с, а verify закончился через 40, 34 и 36 с. Дальнейшее ускорение тестов само по себе мало повлияет на итог.

Медиана сократилась с 85 до 49 с, то есть на 42,4 %. Выборка небольшая, а состояние кеша и скорость GitHub Actions меняются. Результат относится к каркасу сервиса до добавления функций CRM.

Для пересчёта из корня проекта выполните `php scripts/ci-medians.php`. Варианты в CSV пронумерованы от 0 до 3 в порядке таблицы. Для повторного эксперимента запускайте каждую версию с тем же кодом приложения, сохраняя все попытки.

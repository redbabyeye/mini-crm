# Доска Mini CRM

[Все карточки](https://github.com/redbabyeye/mini-crm/issues) · [Первый выпуск](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3AMVP) · [Позднее](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3ALater) · [Документы](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+label%3Aplanning) · [GitHub Projects](https://github.com/redbabyeye/mini-crm/projects)

Каждый заголовок открывает текущую очередь в GitHub Issues. Истории без меток активной работы попадают в бэклог. Меняя этап, снимите предыдущую метку. После приёмки закройте задачу. Если подключено представление Board, перемещайте карточку и в нём.

| [Бэклог](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+is%3Aopen+-label%3Aready+-label%3Ain-progress+-label%3Areview) | [Готово к работе](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+is%3Aopen+label%3Aready) | [В работе](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+is%3Aopen+label%3Ain-progress) | [Ревью](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+is%3Aopen+label%3Areview) | [Готово](https://github.com/redbabyeye/mini-crm/issues?q=is%3Aissue+is%3Aclosed) |
|---|---|---|---|---|
| Открытые без метки этапа | `ready` · до 3 | `in-progress` · до 2 | `review` · до 1 | Закрытые |
| Описаны критерии | Выполнен DoR | Назначен исполнитель | Открыт PR | Выполнен DoD |

**Общий лимит** — не больше двух карточек в работе и на ревью вместе. Если один участник ждёт проверки, второй сначала разбирает его PR. [Расчёт WIP и правила приёмки](process.md).

## Как найти историю

Код в первом столбце открывает карточку Issue. Плановое распределение ролей относится к реализации. Состав выпуска и баллы после пересчёта приведены в [актуальной таблице](data/board.csv).

<!-- stories -->

| Код | История | Выпуск | Ведёт | SP | WSJF | Зависит от |
|---|---|---|---|---:|---:|---|
| [US01](https://github.com/redbabyeye/mini-crm/issues/1) | Карточка клиента | MVP | redbabyeye | 3 | 11,33 | — |
| [US02](https://github.com/redbabyeye/mini-crm/issues/2) | Новая сделка | MVP | KotZaglot | 5 | 6,8 | US01 |
| [US03](https://github.com/redbabyeye/mini-crm/issues/3) | Этапы воронки | MVP | redbabyeye | 5 | 5,8 | US02 |
| [US04](https://github.com/redbabyeye/mini-crm/issues/4) | Следующее действие | MVP | KotZaglot | 3 | 7 | US02 |
| [US05](https://github.com/redbabyeye/mini-crm/issues/5) | Заметки о контакте | MVP | redbabyeye | 3 | 5,33 | US01 |
| [US06](https://github.com/redbabyeye/mini-crm/issues/6) | Поиск клиента | MVP | redbabyeye | 3 | 6 | US01 |
| [US07](https://github.com/redbabyeye/mini-crm/issues/7) | Продажи за период | MVP | KotZaglot | 5 | 5,2 | US03 |
| [US08](https://github.com/redbabyeye/mini-crm/issues/8) | Правка контактов | MVP | KotZaglot | 3 | 4,67 | US01 |
| [US09](https://github.com/redbabyeye/mini-crm/issues/9) | Фильтр просрочек | Later | KotZaglot | 2 | 5 | US04 |
| [US10](https://github.com/redbabyeye/mini-crm/issues/10) | Причина проигрыша | Later | redbabyeye | 3 | 3,33 | US03 |
| [US11](https://github.com/redbabyeye/mini-crm/issues/11) | Выгрузка продаж | Later | KotZaglot | 5 | 2,2 | US07 |
| [US12](https://github.com/redbabyeye/mini-crm/issues/12) | Смена ответственного | Later | redbabyeye | 5 | 2,6 | US02 |
| [US13](https://github.com/redbabyeye/mini-crm/issues/13) | Импорт клиентов | Later | KotZaglot | 8 | 2 | US01 |
| [US14](https://github.com/redbabyeye/mini-crm/issues/14) | Напоминание на сегодня | Later | redbabyeye | 5 | 2,2 | US04 |
| [US15](https://github.com/redbabyeye/mini-crm/issues/15) | Конверсия закрытых сделок | Later | KotZaglot | 5 | 2 | US07 |
| [US16](https://github.com/redbabyeye/mini-crm/issues/16) | Метка клиента | Later | redbabyeye | 3 | 2 | US01 |

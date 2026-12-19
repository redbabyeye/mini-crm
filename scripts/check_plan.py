"""Проверка результатов планирования без обращения к GitHub."""
import csv
import json
from pathlib import Path

root = Path(__file__).resolve().parents[1] / "docs/01-planning"
data = root / "data"


def check(ok, message):
    if not ok:
        raise SystemExit(message)


def table(name):
    with (data / f"{name}.csv").open(encoding="utf-8-sig", newline="") as stream:
        rows = list(csv.DictReader(stream))
    by_id = {row["id"]: row for row in rows}
    check(len(rows) == len(by_id) and by_id.keys() == stories.keys(), f"{name}: проверьте ID")
    return by_id


stories = json.loads((data / "stories.json").read_text(encoding="utf-8"))
check(len(stories) >= 15, "Для пары нужно минимум 15 историй")
board = table("board")
scores = table("wsjf")
estimates = table("estimates")
links = (root / "board.md").read_text(encoding="utf-8")
backlog = (root / "backlog.md").read_text(encoding="utf-8")
mvp = {key for key, row in board.items() if row["release"] == "MVP"}
check(6 <= len(mvp) <= 10, "Проверьте размер MVP")
count = 0
for key, story in stories.items():
    scenarios = story["criteria"]
    check(len(scenarios) >= 2, f"{key}: мало сценариев")
    section = backlog.partition(f"## {key} ·")[2].split("\n## ")[0]
    check(story["story"] in section, f"{key}: проверьте формулировку")
    for scenario in scenarios:
        check(len(scenario) == 3, f"{key}: нужен формат Дано / Когда / Тогда")
        for label, text in zip(("Дано", "Когда", "Тогда"), scenario):
            check(text.strip() and f"**{label}.** {text}" in section, f"{key}: проверьте {label}")
        count += 1
    row = board[key]
    url = f"https://github.com/redbabyeye/mini-crm/issues/{int(key[2:])}"
    check(f"[{key}]({url})" in links, f"{key}: ошибка в ссылке")
    check(row["owner"] != row["reviewer"], f"{key}: проверьте проверяющего")
    check(not story["must"] or key in mvp, f"{key}: обязательная история вне MVP")
    dep = story["dep"]
    check(not dep or key not in mvp or dep in mvp, f"{key}: нет зависимости {dep}")
    check(row["sp"] == scores[key]["sp"] == estimates[key]["sp"], f"{key}: разные SP")
    ratio = sum(story["wsjf"]) / int(row["sp"])
    for item, tolerance in ((row, 0.005001), (scores[key], 0.000051)):
        check(abs(float(item["wsjf"]) - ratio) <= tolerance, f"{key}: неверный WSJF")

print(f"Историй: {len(stories)}, сценариев: {count}, MVP: {len(mvp)}, ссылок: {len(board)}")

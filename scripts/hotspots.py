"""Plot measured file history and complexity from the pre-refactoring snapshot."""
import csv
from pathlib import Path
from html import escape

folder = Path("docs/03-quality")
with (folder / "base-files.csv").open(encoding="utf-8") as data:
    rows = list(csv.DictReader(data))

svg = ['<svg xmlns="http://www.w3.org/2000/svg" width="740" height="490" viewBox="0 0 740 490">',
       '<rect width="100%" height="100%" fill="white"/>',
       '<g font-family="sans-serif" fill="#20354b" font-size="15">']


def text(x, y, label):
    svg.append(f'<text x="{x}" y="{y}">{escape(str(label))}</text>')


text(20, 26, 'Сумма цикломатической сложности функций файла')
for n in range(13):
    y = 425 - 30*n
    svg.append(f'<path d="M56 {y}h650" stroke="#dce4ec"/>')
    text(25, y+5, n)
for n in range(1, 5):
    x = 145*n
    svg.append(f'<path d="M{x} 55v370" stroke="#dce4ec"/>')
    text(x-4, 449, n)
text(264, 477, 'Коммиты без слияний')
groups = {}
for row in rows:
    point = int(row['changes']), int(row['sum_cc'])
    groups.setdefault(point, []).append(row['file'])
for (changes, cc), names in groups.items():
    x, y = changes*145, 425-30*cc
    color = "#c2410c" if changes*cc >= 10 else "#08776d"
    svg.append(f'<circle cx="{x}" cy="{y}" r="6" fill="{color}"/>')
    text(x+12 if changes < 4 else x-132, y+5, ', '.join(names))
(folder / 'hotspots.svg').write_text('\n'.join(svg+['</g></svg>'])+'\n', encoding='utf-8')

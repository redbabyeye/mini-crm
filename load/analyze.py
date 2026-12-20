import csv
import re
import sys
from pathlib import Path
from statistics import median

folder = Path(sys.argv[1] if len(sys.argv) > 1 else 'docs/03-quality')
means, sql, p95 = [], [], []
for phase in ['before', 'after']:
    raw = (folder / f'{phase}.txt').read_text(encoding='utf-8-sig')
    times = re.findall(r'Execution Time: ([0-9.]+) ms', raw)
    sql.append(median(map(float, times[1:])))
    with (folder / f'{phase}.csv').open(encoding='utf-8-sig') as file:
        _, n, rate, avg, mid, tail, p99, errors, checks = next(csv.reader(file))
    means.append(float(avg))
    p95.append(float(tail))
    print(phase, n, rate, avg, mid, tail, p99, errors, checks, 'SQL', sql[-1])

f = sql[0] / means[0]
k = sql[0] / sql[1]
print('f, k, Amdahl, actual:', f, k, 1/(1-f+f/k), means[0]/means[1])
svg = ['<svg xmlns="http://www.w3.org/2000/svg" width="600" height="150" viewBox="0 0 600 150">',
       '<rect width="100%" height="100%" fill="white"/>',
       '<text x="12" y="24" font-family="sans-serif" font-size="16">Время ответа p95, мс · меньше лучше</text>']
for y, name, value, color in zip([44, 96], ['До', 'После'], p95, ['#475569', '#08776d']):
    w = value * 410 / max(p95)
    svg.extend([f'<rect x="76" y="{y}" width="{w}" height="30" fill="{color}"/>',
                f'<text x="12" y="{y+21}" font-family="sans-serif">{name}</text>',
                f'<text x="{84+w}" y="{y+21}" font-family="sans-serif">{value:.1f}</text>'])
(folder / 'latency.svg').write_text('\n'.join(svg+['</svg>']), encoding='utf-8')

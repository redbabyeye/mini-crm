"""Run from repo root: python scripts/quality.py coverage.xml output_prefix."""
import csv
import subprocess
import sys
import xml.etree.ElementTree as ET
from collections import Counter, defaultdict
from pathlib import Path
from statistics import mean

import lizard

xml, prefix = sys.argv[1:]
metrics = ET.parse(xml).find("project/metrics").attrib
hit, total = int(metrics["coveredstatements"]), int(metrics["statements"])
coverage = 100 * hit / total
history = subprocess.check_output(
    ["git", "log", "--no-merges", "--name-only", "--format=", "--", "src"],
    encoding="utf-8",
)
freq = Counter(history.splitlines())
blocks = defaultdict(list)
rows, complexity = [], []
for path in sorted(Path("src").rglob("*.php")):
    lines = [s.strip() for s in path.read_text(encoding="utf-8").splitlines() if s.strip()]
    for i in range(len(lines) - 5):
        blocks[tuple(lines[i:i+6])].append((path, i))
    scores = [f.cyclomatic_complexity for f in lizard.analyze_file(str(path)).function_list]
    complexity.extend(scores)
    count = freq[path.as_posix()]
    rows.append([path.stem, len(lines), count, sum(scores), max(scores, default=0), count*sum(scores)])

copies = {(path, i+j) for items in blocks.values() if len(items) > 1
          for path, i in items for j in range(6)}
size = sum(row[1] for row in rows)
dup = 100 * len(copies) / size
for suffix, header, data in [
    ("files", "file,lines,changes,sum_cc,max_cc,score", rows),
    ("summary", "lines,functions,mean_cc,max_cc,dup_pct,covered,total,coverage_pct",
     [[size, len(complexity), round(mean(complexity), 2), max(complexity),
       round(dup, 2), hit, total, round(coverage, 2)]]),
]:
    with open(f"{prefix}-{suffix}.csv", "w", newline="", encoding="utf-8") as out:
        writer = csv.writer(out, lineterminator="\n")
        writer.writerow(header.split(","))
        writer.writerows(data)
print(f"Lines {hit}/{total} ({coverage:.2f}%), max CC {max(complexity)}, duplicate {dup:.2f}%")
if coverage < 80 or max(complexity) > 10 or dup > 3:
    sys.exit("Quality threshold failed")

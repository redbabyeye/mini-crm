<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit(1);
$folder = dirname(__DIR__).'/docs/01-planning/';
$file = $folder.'board.md';
$marker = '<!-- stories -->';
$prefix = explode($marker, file_get_contents($file), 2);
if (count($prefix) !== 2) throw new RuntimeException('Не найден раздел историй в board.md.');
$input = fopen($folder.'data/board.csv', 'rb');
$header = fgetcsv($input, 0, ',', '"', '');
$report = $prefix[0].$marker."\n\n";
$report .= "| Код | История | Выпуск | Ведёт | SP | WSJF | Зависит от |\n|---|---|---|---|---:|---:|---|\n";
while (($row = fgetcsv($input, 0, ',', '"', '')) !== false) {
    $s = array_combine($header, $row);
    $id = $s['id'];
    $number = (int) substr($id, 2);
    $url = 'https://github.com/redbabyeye/mini-crm/issues/'.$number;
    $wsjf = str_replace('.', ',', $s['wsjf']);
    $dep = $s['depends_on'] ?: '—';
    $report .= "| [$id]($url) | {$s['title']} | {$s['release']} | {$s['owner']} | {$s['sp']} | $wsjf | $dep |\n";
}
fclose($input);
if (file_put_contents($file, $report) === false) throw new RuntimeException('Не удалось сохранить доску.');

<?php

declare(strict_types=1);

$source = fopen(__DIR__.'/../docs/02-pipeline/runs.csv', 'rb');
$header = fgetcsv($source, 0, ',', '"', '');
$groups = [];
$ids = [];
while ($values = fgetcsv($source, 0, ',', '"', '')) {
    $row = array_combine($header, $values);
    $id = $row['run'].'/'.$row['attempt'];
    if (isset($ids[$id])) {
        throw new RuntimeException("Повтор измерения $id");
    }
    $ids[$id] = true;
    $groups[$row['variant']][] = $row;
}

function median(array $rows, string $key): float
{
    $values = array_column($rows, $key);
    sort($values, SORT_NUMERIC);
    $middle = intdiv(count($values), 2);

    return ($values[$middle] + $values[intdiv(count($values) - 1, 2)]) / 2;
}

$names = ['База', 'Composer', 'Docker', 'Параллельно'];
foreach ($names as $i => $name) {
    $rows = $groups[$i] ?? [];
    if (count($rows) < ($i === 0 ? 5 : 3)) {
        throw new RuntimeException("Недостаточно измерений для $name");
    }
    $total = median($rows, 'total');
    $baseline ??= $total;
    printf("%s: %g с, изменение относительно базы %+.1f%%\n", $name, $total, 100 * ($total / $baseline - 1));
    foreach (array_slice($header, 5, -1) as $key) {
        printf(" %s=%g", $key, median($rows, $key));
    }
    echo PHP_EOL;
}

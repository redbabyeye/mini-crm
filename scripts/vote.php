<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit(1);
chdir(dirname(__DIR__));
const MEMBERS=['redbabyeye','KotZaglot'];
const POINTS=['1','2','3','5','8','13'];
const SOURCE='docs/01-planning/data/';
function ask(string $prompt): string
{
    echo $prompt;
    $line=fgets(STDIN);
    if ($line===false) throw new RuntimeException('Ввод прерван.');
    return trim($line);
}
function ballot(string $name,int $round): string
{
    return ".votes/$name-$round.json";
}
try {
    $stories=json_decode(file_get_contents(SOURCE.'stories.json'),true,512,JSON_THROW_ON_ERROR);
    $mode=$argv[1]??'';
    $round=(int)($argv[2]??0);
    if (!is_dir('.votes')) mkdir('.votes',0700);
    if (in_array($mode,MEMBERS,true) && in_array($round,[1,2],true)) {
        $path=ballot($mode,$round);
        if (is_file($path)) throw new RuntimeException("Файл $path уже есть. Сохраните его отдельно, если решили переголосовать.");
        $choices=[];
        echo "Карты 1, 2, 3, 5, 8, 13. Раунд $round. Для каждой истории введите одну карту.\n";
        foreach ($stories as $id=>$row) {
            echo "\n$id  {$row['story']}\n{$row['scope']}\n";
            do {
                $value=ask('SP > ');
            } while (!in_array($value,POINTS,true));
            $choices[$id]=$value;
        }
        file_put_contents($path,json_encode($choices,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR)."\n");
        echo "Сохранено в $path. Обменяйтесь файлами только после того, как оба закончили.\n";
        exit;
    }
    if (!in_array($mode,['compare','combine'],true)) {
        throw new RuntimeException('php scripts/vote.php redbabyeye|KotZaglot 1|2 либо compare, combine');
    }
    $ballots=[];
    foreach ($mode==='compare'?[1]:[1,2] as $i) {
        foreach (MEMBERS as $user) {
            $file=ballot($user,$i);
            if (!is_file($file)) throw new RuntimeException("Отсутствует $file");
            $votes=json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR);
            foreach ($stories as $id=>$_) {
                if (!in_array($votes[$id]??null,POINTS,true)) throw new RuntimeException("Проверьте $id в $file");
                $ballots[$id][]=$votes[$id];
            }
        }
    }
    $conflicts=false;
    foreach ($ballots as $id=>$v) {
        $last=count($v)-1;
        if ($v[$last]!==$v[$last-1]) {
            $conflicts=true;
            echo "$id  {$stories[$id]['title']}  A = {$v[$last-1]}, Б = {$v[$last]}\n";
        }
    }
    if ($mode==='compare') {
        echo $conflicts?"Обсудите указанные истории до повторного раунда.\n":"Расхождений нет.\n";
        exit;
    }
    if ($conflicts) throw new RuntimeException('Согласуйте указанные размеры до сохранения итогов.');
    $stream=fopen('php://temp','w+');
    fputcsv($stream,['id','A1','B1','A2','B2','comment'],',','"','');
    foreach ($ballots as $id=>$v) {
        $note='Без расхождений.';
        if ($v[0]!==$v[1] || $v[0]!==$v[2]) {
            do {
                $note=ask("$id {$stories[$id]['title']} — что уточнили? ");
            } while ($note==='');
        }
        fputcsv($stream,[$id,...$v,$note],',','"','');
    }
    rewind($stream);
    if (ask('Заменить poker-team.csv итогом голосования? Введите yes > ')==='yes') {
        file_put_contents(SOURCE.'poker-team.csv',stream_get_contents($stream));
        echo "Для пересчёта выполните php scripts/plan.php team\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}

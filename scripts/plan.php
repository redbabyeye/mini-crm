<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}
chdir(dirname(__DIR__));
const DIR = 'docs/01-planning/';
const PEOPLE = ['A'=>'redbabyeye', 'B'=>'KotZaglot'];
const POINTS = ['1','2','3','5','8','13'];

function ensure(bool $condition, string $reason): void
{
    if (!$condition) {
        throw new RuntimeException($reason);
    }
}

function readJson(string $name): array
{
    return json_decode(file_get_contents(DIR . "data/$name.json"), true, 512, JSON_THROW_ON_ERROR);
}

function csvString(array $rows): string
{
    $stream = fopen('php://temp','w+');
    foreach ($rows as $row) {
        fputcsv($stream, $row, ',', '"', '');
    }
    rewind($stream);
    return stream_get_contents($stream);
}

function f(float $n, int $digits=2): string
{
    if (abs($n)<0.00001) {
        $n=0;
    }
    return str_replace('.',',',rtrim(rtrim(number_format($n,$digits,'.',''),'0'),'.'));
}

function course(string $name, array $args): string
{
    global $python;
    $process = proc_open([...$python, '-X', 'utf8', "scripts/course/$name.py", ...$args],
        [0=>STDIN,1=>['pipe','w'],2=>STDERR],$pipes);
    ensure(is_resource($process), 'Установите Python 3.9+ для скриптов курса.');
    $out = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    ensure(proc_close($process)===0,"Сбой $name. Проверьте путь к Python и входные данные.");
    return str_replace("\r\n","\n",$out);
}

function selections(string $report): array
{
    $parts = explode('Оптимальное решение', $report, 2);
    ensure(count($parts)===2,'Неизвестный формат release_planner.py');
    return array_map(function ($s) {
        preg_match_all('/^ +(US\d+) +v=/m',$s,$matches);
        return $matches[1];
    },$parts);
}

function total(array $ids, string $key): int
{
    global $stories;
    return array_sum(array_map(fn($id)=>$stories[$id][$key],$ids));
}

function network(array $ids, bool $level): array
{
    global $stories;
    $last = $rows = [];
    // Чередование заданий выбрано по зависимостям и загрузке двух участников.
    $priority = ['US01','US02','US05','US03','US04','US08','US06','US07',...array_keys($stories)];
    foreach (array_unique($priority) as $id) {
        if (!in_array($id,$ids,true)) {
            continue;
        }
        $r = $stories[$id];
        $deps = array_filter([$r['dep']]);
        if ($level && isset($last[$r['owner']])) {
            $deps[] = $last[$r['owner']];
        }
        $last[$r['owner']]=$id;
        $rows[$id]=[$id,$r['title'],...$r['pert'],implode(';',array_unique($deps))];
    }
    return $rows;
}

function readNetwork(string $text): array
{
    $timings = [];
    foreach (explode("\n",$text) as $line) {
        if (preg_match('/^US\d+ +\d/',$line)) {
            $parts = preg_split('/\s+/',trim($line),9);
            $timings[$parts[0]]=array_map('floatval',array_slice($parts,1,7));
        }
    }
    preg_match('/Критический путь: (.+)/u',$text,$m);
    preg_match('/проекта: ([\d.]+), σ = ([\d.]+)/u',$text,$s);
    preg_match('/к сроку [^:]+: ([\d.]+)%/u',$text,$p);
    preg_match('/85%: ([\d.]+)/',$text,$q);
    ensure(isset($m[1],$s[2],$p[1],$q[1]),'Проверьте версию pert_cpm.py');
    return [$timings, explode(' -> ',$m[1]),(float)$s[1],(float)$s[2],(float)$p[1],(float)$q[1]];
}

function readPoker(string $file): array
{
    $fh=fopen($file,'r');
    $sample=(string)fgets($fh);
    $delim=substr_count($sample,';')>=5 ? ';' : ',';
    $rows=[];
    while (($vote=fgetcsv($fh,0,$delim,'"',''))!==false) {
        if ($vote===[null]) {
            continue;
        }
        ensure(count($vote)===6,'В CSV оценок нужны 6 полей. Текст с запятой заключите в кавычки.');
        [$id,$a,$b,$x,$y,$note]=array_map('trim',$vote);
        ensure(!isset($rows[$id]) && preg_match('/^US\d\d$/',$id), "Проверьте номер $id");
        foreach ([$a,$b,$x,$y] as $v) {
            ensure(in_array($v,POINTS,true),"$id — нужны четыре оценки из ряда 1, 2, 3, 5, 8, 13");
        }
        ensure($x===$y, "$id — обсудите расхождение и согласуйте итог");
        ensure($a===$b || $note!=='',"$id — укажите причину расхождения");
        $rows[$id]=[$a,$b,$x,$y,str_replace(["|","\n","\r"],' ',$note)];
    }
    return $rows;
}

try {
    $mode=$argv[1]??'model';
    ensure(in_array($mode,['model','team'],true),'php scripts/plan.php model или php scripts/plan.php team');
    $model=$mode==='model';
    $python=getenv('PYTHON') ? [getenv('PYTHON')] : (PHP_OS_FAMILY==='Windows' ? ['py','-3'] : ['python3']);
    putenv('PYTHONIOENCODING=utf-8');
    $stories=readJson('stories');
    $cfg=readJson('settings');
    $votes=readPoker(DIR."data/poker-$mode.csv");
    ensure(count($votes)===count($stories),'Число строк оценок не совпадает с бэклогом.');
    $backlog=[['id','title','value','effort','depends_on','must']];
    $wsjf=[['id','value','urgency','risk','cost_of_delay','sp','wsjf']];
    $est=[['id','o','m','p','E_hours','sigma_hours','sp']];
    foreach ($stories as $id=>&$r) {
        ensure(isset($votes[$id]),"Нет оценок для $id");
        $r['sp']=(int)$votes[$id][2];
        $r['cod']=array_sum($r['wsjf']);
        $r['ratio']=$r['cod']/$r['sp'];
        [$o,$m,$p]=$r['pert'];
        ensure(0<$o && $o<=$m && $m<=$p,"$id — проверьте три точки");
        $r['e']=($o+4*$m+$p)/6;
        $r['sigma']=($p-$o)/6;
        $backlog[]=[$id,$r['title'],$r['cod'],$r['sp'],$r['dep'],$r['must']];
        $wsjf[]=[$id,...$r['wsjf'],$r['cod'],$r['sp'],round($r['ratio'],4)];
        $est[]=[$id,$o,$m,$p,round($r['e'],4),round($r['sigma'],4),$r['sp']];
    }
    unset($r);
    $weekly=$cfg['hours_per_week_each']*$cfg['focus'];
    $deadline=$cfg['weeks']*$weekly;
    $cap=(int)floor(2*$deadline/$cfg['hours_per_sp']);
    $low=(int)floor(.8*$cap);
    $base=array_keys(array_filter($stories,fn($s)=>$s['must']));
    ensure(total($base,'sp')<=$cap,'Ядро не помещается. Пересмотрите границы работ или ёмкость.');
    $tmp=tempnam(sys_get_temp_dir(),'crm');
    try {
        $out=['data/backlog.csv'=>csvString($backlog),'data/wsjf.csv'=>csvString($wsjf),'data/estimates.csv'=>csvString($est)];
        file_put_contents($tmp,$out['data/backlog.csv']);
        foreach (['base'=>$cap,'reduced'=>$low] as $variant=>$limit) {
            $key="results/release-$variant.txt";
            if ($limit < total($base,'sp')) {
                $out[$key]="Недостаточно места для обязательных историй.\n";
                $solutions[$variant]=[[],[]];
                continue;
            }
            $out[$key]=course('release_planner',[$tmp,'--capacity',(string)$limit]);
            $solutions[$variant]=selections($out[$key]);
        }
        [$greedy,$mvp]=$solutions['base'];
        $small=$solutions['reduced'][1];
        $n=count($mvp);
        ensure($n>=6 && $n<=10,"Оптимум содержит $n историй. Пересмотрите вместимость или декомпозицию для диапазона 6–10.");
        foreach (['logical','team'] as $type) {
            $rows=network($mvp,$type==='team');
            $csv=csvString([['id','name','o','m','p','depends_on'],...array_values($rows)]);
            $out["data/tasks-$type.csv"]=$csv;
            file_put_contents($tmp,$csv);
            $out["results/pert-$type.txt"]=course('pert_cpm',[$tmp,'--deadline',(string)$deadline,'--mermaid']);
            $net[$type]=readNetwork($out["results/pert-$type.txt"]);
        }
        $mc=course('monte_carlo',['--csv',DIR.'data/throughput.csv','--backlog',(string)$n,
            '--seed',(string)$cfg['seed'],'--runs',(string)$cfg['runs']]);
        $out['results/monte-carlo.txt']=$mc;
        preg_match_all('/вероятностью (\d+)% .+? за (\d+) нед/u',$mc,$percentiles);
        $pr=array_combine($percentiles[1],$percentiles[2]);
        ensure(isset($pr[50],$pr[85]),'Ошибка чтения прогноза.');
        [$times,$path,$finish,$sigma,$prob,$p85]=$net['team'];
        require __DIR__.'/charts.php';
        require __DIR__.'/documents.php';
        require __DIR__.'/release.php';
        foreach ($out as $name=>$content) {
            ensure(file_put_contents(DIR.$name,preg_replace('/[ \t]+$/m','',rtrim($content))."\n")!==false,"Не удалось записать $name");
        }
        (static function (): void { require __DIR__."/board-index.php"; })();
        echo "$mode | $cap SP | ".implode(', ',$mvp)." | PERT $finish h | P50 {$pr[50]} / P85 {$pr[85]}\n";
    } finally {
        unlink($tmp);
    }
} catch (Throwable $e) {
    fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}

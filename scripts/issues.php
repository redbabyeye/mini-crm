<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit(1);
chdir(dirname(__DIR__));

function github(array $args): string
{
    $child=proc_open(['gh',...$args],[0=>STDIN,1=>['pipe','w'],2=>STDERR],$pipes);
    if (!is_resource($child)) throw new RuntimeException('Проверьте GitHub CLI.');
    $output=stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($child)!==0) throw new RuntimeException('GitHub CLI остановил импорт. Проверьте права и адрес репозитория.');
    return trim($output);
}
try {
    $repo=$argv[1]??'';
    $flag=$argv[2]??'--dry-run';
    if (!preg_match('~^[A-Za-z0-9][A-Za-z0-9-]*/[A-Za-z0-9_.-]+$~D',$repo)
        || !in_array($flag,['--dry-run','--apply'],true) || $argc>3) {
        throw new RuntimeException('php scripts/issues.php OWNER/REPO [--dry-run|--apply]');
    }
    $stories=json_decode(file_get_contents('docs/01-planning/data/issues.json'),true,512,JSON_THROW_ON_ERROR);
    if ($flag==='--dry-run') {
        foreach ($stories as $s) echo "{$s['title']}  {$s['phase']}  {$s['owner']}\n";
        echo count($stories)." историй. Репозиторий не изменён.\n";
        exit;
    }
    $target=github(['repo','view',$repo,'--json','nameWithOwner','--jq','.nameWithOwner']);
    if (strcasecmp($target,$repo)!==0) throw new RuntimeException("Проверьте адрес $repo.");
    $labels=json_decode(github(['label','list','-R',$repo,'--limit','1000','--json','name']),true,512,JSON_THROW_ON_ERROR);
    foreach (['story'=>'165D55','MVP'=>'1F63AB','Later'=>'7663A6','planning'=>'985129','ready'=>'D9EDB7','in-progress'=>'F5CB65','review'=>'C3BBEA'] as $name=>$color) {
        if (!in_array(strtolower($name),array_map('strtolower',array_column($labels,'name')),true)) {
            github(['label','create',$name,'-R',$repo,'--color',$color]);
        }
    }
    $list=json_decode(github(['issue','list','-R',$repo,'--state','all','--limit','1000','--json','title,url']),true,512,JSON_THROW_ON_ERROR);
    if (count($list)>=1000) throw new RuntimeException('Импорт рассчитан на новый учебный репозиторий с числом задач меньше 1000.');
    $found=[];
    foreach ($list as $issue) {
        if (preg_match('/^(US\d\d)(?:\s|$)/u',$issue['title'],$matches)) {
            $found[$matches[1]]=$issue['url'];
        }
    }
    foreach ($stories as $s) {
        $id=$s['id'];
        if (isset($found[$id])) {
            echo "$id уже есть  {$found[$id]}\n";
            continue;
        }
        $url=github(['issue','create','-R',$repo,'--title',$s['title'],'--body',$s['body'],
                     '--label','story','--label',$s['phase']]);
        echo "$id  $url\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}

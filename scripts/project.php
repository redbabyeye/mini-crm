<?php
declare(strict_types=1);
// Создание доски для приватного учебного репозитория. Доступ выдаётся отдельно.
if (PHP_SAPI !== 'cli') exit(1);
chdir(dirname(__DIR__));
const TITLE = 'Mini CRM · ЛР 1';
const REPO = 'redbabyeye/mini-crm';
function query(string $query, array $vars=[]): array {
    $in = tmpfile();
    fwrite($in, json_encode(['query'=>$query,'variables'=>(object)$vars], JSON_THROW_ON_ERROR));
    rewind($in);
    $p = proc_open(['gh','api','--hostname','github.com','graphql','--input','-'],
        [0=>$in,1=>['pipe','w'],2=>STDERR],$pipes);
    if (!is_resource($p)) throw new RuntimeException('Установите GitHub CLI.');
    $raw = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $code = proc_close($p);
    fclose($in);
    $r = json_decode($raw,true);
    if ($code || isset($r['errors']) || !isset($r['data'])) {
        throw new RuntimeException($r['errors'][0]['message'] ?? 'Проверьте gh auth status и право project.');
    }
    return $r['data'];
}
function change(string $action, array $input, string $result): array {
    $type = ucfirst($action).'Input!';
    return query('mutation($i:'.$type.'){'.$action.'(input:$i){'.$result.'}}',['i'=>$input])[$action];
}
function details(string $id): array {
    return query('query($id:ID!){node(id:$id){... on ProjectV2 {
      id url public closed fields(first:50){nodes{... on ProjectV2Field{id name}
        ... on ProjectV2SingleSelectField{id name options{id name}}}}
      views(first:30){nodes{layout number}}
      items(first:100){totalCount nodes{id content{... on Issue{id}} fieldValues(first:40){nodes{
        ... on ProjectV2ItemFieldSingleSelectValue{field{... on ProjectV2SingleSelectField{name}}}
        ... on ProjectV2ItemFieldNumberValue{field{... on ProjectV2Field{name}}}
      }}}}
    }}}',['id'=>$id])['node'];
}
try {
    $file=fopen('docs/01-planning/data/board.csv','rb');
    $header=fgetcsv($file,0,',','"','');
    $rows=[];
    while (($row=fgetcsv($file,0,',','"',''))!==false) $rows[$row[0]]=array_combine($header,$row);
    if (count($rows)!==16) throw new RuntimeException('Проверьте board.csv.');
    if ($argc!==2 || $argv[1]!=='--apply') {
        echo REPO." · 16 историй и 4 проверки. Для запуска укажите --apply.\n";
        exit;
    }
    $data=query('query{viewer{id login}
       repository(owner:"redbabyeye",name:"mini-crm"){id nameWithOwner
         projectsV2(first:50){nodes{id title owner{... on User{login}}}}
         issues(first:100,orderBy:{field:CREATED_AT,direction:ASC}){nodes{id number title closed}}
       }}');
    $repo=$data['repository'];
    if ($data['viewer']['login']!=='redbabyeye'||$repo['nameWithOwner']!==REPO)
        throw new RuntimeException('Запускать должен владелец redbabyeye.');
    $issues=[];
    foreach ($repo['issues']['nodes'] as $issue) {
        $n=$issue['number'];
        if ($n>20) continue;
        $key=$n<=16?sprintf('US%02d',$n):'ЛР1.'.($n-16);
        if (!str_starts_with($issue['title'],$key.' · ')) throw new RuntimeException("Проверьте задачу #$n.");
        $issues[$n]=$issue+['key'=>$key];
    }
    if (count($issues)!==20) throw new RuntimeException('Нужны задачи #1–20.');
    $matches=array_values(array_filter($repo['projectsV2']['nodes'],fn($p)=>$p['title']===TITLE && ($p['owner']['login']??'')==='redbabyeye'));
    if (count($matches)>1) throw new RuntimeException('Найдено несколько одноимённых проектов.');
    $id=$matches[0]['id']??change('createProjectV2',['ownerId'=>$data['viewer']['id'],'title'=>TITLE,'repositoryId'=>$repo['id']],'projectV2{id}')['projectV2']['id'];
    $d=details($id);
    echo $d['url']."\n";
    if ($d['closed']||$d['public']||$d['items']['totalCount']>100) throw new RuntimeException('Нужен небольшой открытый для работы приватный проект.');
    $fields=array_column($d['fields']['nodes'],null,'name');
    $names=['Бэклог','Готово к работе · 3','В работе · 2','Ревью · 1','Готово'];
    $options=$fields['Status']['options']??[];
    if (array_column($options,'name')!==$names) {
        if ($d['items']['totalCount'] || array_map('strtolower',array_column($options,'name'))!==['todo','in progress','done'])
            throw new RuntimeException('В этой доске уже настроены свои статусы. Проверьте их вручную.');
        $new=[];
        foreach ($names as $i=>$name) {
            $opt=['name'=>$name,'color'=>['GRAY','BLUE','YELLOW','PURPLE','GREEN'][$i],'description'=>''];
            if (isset([0=>0,2=>1,4=>2][$i])) $opt['id']=$options[intdiv($i,2)]['id'];
            $new[]=$opt;
        }
        change('updateProjectV2Field',['fieldId'=>$fields['Status']['id'],'singleSelectOptions'=>$new],'clientMutationId');
    }
    foreach (['SP','WSJF'] as $name) if (!isset($fields[$name]))
        change('createProjectV2Field',['projectId'=>$id,'name'=>$name,'dataType'=>'NUMBER'],'clientMutationId');
    $d=details($id);
    $fields=array_column($d['fields']['nodes'],null,'name');
    $options=$fields['Status']['options'];
    if (array_column($options,'name')!==$names) throw new RuntimeException('Сверьте статусы проекта.');
    $views=array_values(array_filter($d['views']['nodes'],fn($v)=>$v['layout']==='BOARD_LAYOUT'));
    $view=$views[0]??change('createProjectV2View',['projectId'=>$id,'name'=>'Канбан','layout'=>'BOARD_LAYOUT'],'projectV2View{number}')['projectV2View'];
    echo $d['url'].'/views/'.$view['number']."\n";
    $existing=[];
    foreach ($d['items']['nodes'] as $item) $existing[$item['content']['id']??'']=$item;
    foreach ($issues as $n=>$issue) {
        $content=$issue['id'];
        $item=$existing[$content]??change('addProjectV2ItemById',['projectId'=>$id,'contentId'=>$content],'item{id}')['item'];
        $filled=[];
        foreach ($item['fieldValues']['nodes']??[] as $f) $filled[]=$f['field']['name']??'';
        $pos=$issue['closed']?4:((in_array($n,[17,18],true))?1:0);
        $values=['Status'=>['singleSelectOptionId'=>$options[$pos]['id']]];
        if ($n<=16) foreach (['SP','WSJF'] as $field)
            $values[$field]=['number'=>(float)$rows[$issue['key']][strtolower($field)]];
        foreach ($values as $name=>$value) if (!in_array($name,$filled,true))
            change('updateProjectV2ItemFieldValue',['projectId'=>$id,'itemId'=>$item['id'],'fieldId'=>$fields[$name]['id'],'value'=>$value],'clientMutationId');
        echo "#$n  ".$issue['title']."\n";
    }
    $current=details($id);
    if (array_diff(array_column($issues,'id'),array_column(array_column($current['items']['nodes'],'content'),'id')))
        throw new RuntimeException('Проверьте добавленные карточки.');
    echo "Все 20 карточек на доске. Настройте доступ партнёра и лимиты через меню колонок.\n";
} catch (Throwable $e) {
    fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}

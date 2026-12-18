<?php
declare(strict_types=1);

function svg(int $height, string $title): string
{
    return '<svg xmlns="http://www.w3.org/2000/svg" width="1080" height="'.$height.'" viewBox="0 0 1080 '.$height.'">'
        .'<rect width="100%" height="100%" rx="16" fill="#f3f6f7"/>'
        .'<g font-family="DejaVu Sans, Arial, sans-serif" fill="#192d3e">'
        .label(36,51,$title,25,true);
}
function label(float $x,float $y,string $value,int $size=16,bool $bold=false,string $color='#18334c'): string
{
    return '<text x="'.$x.'" y="'.$y.'" font-size="'.$size.'" font-weight="'.($bold?700:400).'" fill="'.$color.'">'
        .htmlspecialchars($value,ENT_XML1).'</text>';
}
function box(float $x,float $y,float $w,float $h,string $fill): string
{
    return '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="6" fill="'.$fill.'"/>';
}
$height=181+46*$n;
$g=svg($height,'План разработки для двух участников');
$g.=label(36,84,'Красным выделены работы без резерва. По горизонтали — часы с начала разработки.',17);
$scale=610/max($finish,$deadline);
for ($i=0;$i<=6;$i++) {
    $time=$finish*$i/6;
    $x=380+$time*$scale;
    $g.=label($x-4,120,f($time),14).'<path d="M'.$x.' 132v'.($n*46).'" stroke="#cdd7db"/>';
}
$y=134;
foreach (PEOPLE as $owner=>$name) {
    foreach ($times as $id=>$v) {
        if ($stories[$id]['owner']!==$owner) continue;
        [$duration,,$start,$end,,,$slack]=$v;
        $g.=label(36,$y+22,($owner==='A'?'A':'Б').'  ·  '.$id,15,true).label(148,$y+22,$stories[$id]['title'],15);
        $g.=box(380+$scale*$start,$y,$scale*$duration,32,abs($slack)<0.001?'#b04226':'#10685e');
        $g.=label(389+$scale*$start,$y+22,f($duration).' ч',14,true,'#ffffff');
        $y+=46;
    }
}
$g.=label(36,$height-20,'A  /  redbabyeye  ·  Б  /  KotZaglot  ·  Расчётный срок   '.f($finish).' ч',16,true);
$out['figures/calendar.svg']=$g.'</g></svg>';
preg_match_all('/^ +(\d+) +([\d.]+)% +([\d.]+)%/m',$mc,$bars,PREG_SET_ORDER);
$g=svg(425,'Сколько недель займёт выпуск '.$n.' историй');
$g.=label(36,85,'Доли симуляций по сроку окончания. P50 — '.$pr[50].' нед., P85 — '.$pr[85].' нед.',17);
$step=960/count($bars);
$max=max(array_column($bars,2));
$mcTable="| Неделя завершения | Доля запусков | Завершено к концу недели |\n|---:|---:|---:|\n";
foreach ($bars as [, $week,$pct,$cum]) {
    $j=($week-$bars[0][1]);
    $x=45+$step*$j;
    $h=198*$pct/$max;
    $g.=box($x+10,341-$h,$step-20,$h,$week==$pr[50]?'#0c6b5b':($week==$pr[85]?'#b04226':'#a4bfce'));
    $g.=label($x+$step/2-26,328-$h,f((float)$pct).' %',16,true).label($x+$step/2-6,373,$week,18,true);
    $mcTable.="| $week | ".f((float)$pct)." % | ".f((float)$cum)." % |\n";
}
$out['figures/forecast.svg']=$g.label(36,404,'Число недель от начала разработки',14).'</g></svg>';

$diagram="\n```mermaid\nflowchart TB\n";
foreach ($rows as $id=>$row) {
    $diagram.='  '.$id.'["'.$id.' · '.$stories[$id]['title'].' · '.f($times[$id][0]).' ч"]'."\n";
}
foreach ($rows as $id=>$row) {
    foreach (array_filter(explode(';',$row[5])) as $prev) {
        $resource=$prev!==$stories[$id]['dep'];
        $diagram.="  $prev ".($resource?'-.->':'-->')." $id\n";
    }
}
$diagram.='  classDef critical fill:#ffd5b5,stroke:#9b400e,color:#232323'."\n".'  class '.implode(',',$path)." critical\n```\n";

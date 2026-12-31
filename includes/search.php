<?php
declare(strict_types=1);
require_once __DIR__.'/helpers.php';
function escapeLike(string $s): string { return str_replace(['!','%','_'],['!!','!%','!_'],$s); }
function criteria(): array {
    $sort=input('sort'); if(!in_array($sort,['nom','prenom','date_inscription'],true))$sort='nom';
    $direction=input('direction')==='desc'?'DESC':'ASC';
    $page=max(1,(int)input('page')); $page=min($page,100000);
    return ['q'=>input('val'),'ville'=>input('ville'),'pays'=>input('pays'),'statut'=>input('statut'),'role'=>input('role'),'min_age'=>input('min_age'),'max_age'=>input('max_age'),'sort'=>$sort,'direction'=>$direction,'page'=>$page];
}
function validCriteria(array $c): bool {
    foreach(['q','ville','pays','statut','role'] as $k) if(length($c[$k])>100)return false;
    foreach(['min_age','max_age'] as $k) if($c[$k]!=='' && (!ctype_digit($c[$k])||(int)$c[$k]>120))return false;
    return $c['min_age']==='' || $c['max_age']==='' || (int)$c['min_age']<=(int)$c['max_age'];
}
function searchUsers(mysqli $db,array $c): array {
    $where=['1=1'];$args=[];$types='';
    if($c['q']!==''){ $where[]="(prenom LIKE ? ESCAPE '!' OR nom LIKE ? ESCAPE '!' OR CONCAT(prenom, ' ', nom) LIKE ? ESCAPE '!')"; $p='%'.escapeLike($c['q']).'%'; array_push($args,$p,$p,$p);$types.='sss'; }
    foreach(['ville','pays','statut','role'] as $k) if($c[$k]!==''){ $where[]="$k = ?";$args[]=$c[$k];$types.='s'; }
    foreach(['min_age'=>'>=','max_age'=>'<='] as $k=>$op)if($c[$k]!==''){ $where[]="age $op ?";$args[]=(int)$c[$k];$types.='i'; }
    $where=implode(' AND ',$where);$s=$db->prepare("SELECT COUNT(*) AS n FROM utilisateurs WHERE $where"); if($args)$s->bind_param($types,...$args);$s->execute();$total=(int)$s->get_result()->fetch_assoc()['n'];
    $pages=max(1,(int)ceil($total/10));$page=min($c['page'],$pages);$offset=($page-1)*10;
    $s=$db->prepare("SELECT id,prenom,nom,age,ville,pays,email,role,statut,date_inscription,score FROM utilisateurs WHERE $where ORDER BY {$c['sort']} {$c['direction']}, id ASC LIMIT ? OFFSET ?");$args[]=10;$args[]=$offset;$types.='ii';$s->bind_param($types,...$args);$s->execute();return ['rows'=>$s->get_result()->fetch_all(MYSQLI_ASSOC),'total'=>$total,'page'=>$page,'pages'=>$pages];
}
function suggestions(mysqli $db,string $q): array { $p=escapeLike($q).'%';$s=$db->prepare("SELECT id,prenom,nom FROM utilisateurs WHERE prenom LIKE ? ESCAPE '!' OR nom LIKE ? ESCAPE '!' ORDER BY nom,prenom,id LIMIT 8");$s->bind_param('ss',$p,$p);$s->execute();return $s->get_result()->fetch_all(MYSQLI_ASSOC); }

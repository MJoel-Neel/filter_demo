<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/search.php';headers();startSession();header('Cache-Control: no-store');if(!loggedIn())jsonResponse(['error'=>'Non autorisé'],401);$q=input('val');if(length($q)<2)jsonResponse(['items'=>[]]);if(length($q)>100)jsonResponse(['error'=>'Recherche trop longue'],422);try{jsonResponse(['items'=>suggestions(db(),$q)]);}catch(Throwable $e){fail($e);jsonResponse(['error'=>'Service indisponible'],500);}

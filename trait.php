<?php
declare(strict_types=1);
// L'ancien endpoint de résultats redirige vers le point d'entrée authentifié.
header('Location: index.php?'.http_build_query($_GET),true,302);

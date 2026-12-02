<?php

/*dates*/
date_default_timezone_set('Europe/Paris');

$aujourdhui = date('d/m/Y');
$demain     = date('d/m/Y', strtotime('+1 day'));

echo "Aujourd'hui : " . $aujourdhui . "\n";
echo "Demain : " . $demain . "\n";

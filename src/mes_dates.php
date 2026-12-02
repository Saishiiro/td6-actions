<?php

/**
 * Affiche des dates
 *
 * PHP version 8
 *
 * @category TD
 * @package  MesDates
 * @author   Saishiiro <saishiiro@example.com>
 * @license  MIT https://opensourc
 e.org/licenses/MIT
 * @link     https://github.com/Saishiiro/td6-actions
 */

date_default_timezone_set('Europe/Paris');

$aujourdhui = date('d/m/Y');
$demain     = date('d/m/Y', strtotime('+1 day'));

echo "Aujourd'hui : " . $aujourdhui . "\n";
echo "Demain : " . $demain . "\n";

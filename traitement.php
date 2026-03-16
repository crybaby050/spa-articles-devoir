<?php
require_once('fonction.php');

$taches = getAllTachesForUser(1);

if(isset($_GET['filtrer'])){
    if(isset($_GET['etat']) && !empty($_GET['etat'])) {
        $etat = trim($_GET['etat']);
        $taches = filterTache($taches, $etat);
    }
}

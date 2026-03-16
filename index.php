<?php 
define("WEBROOT","http://localhost:8000/");
require_once('data.php');
require_once('head.php');
require_once('fonction.php');  // N'OUBLIEZ PAS D'INCLURE LE FICHIER DES FONCTIONS !
?>

<?php
$page = $_REQUEST['page'] ?? 'liste';
if ($page == 'liste'){
    require_once __DIR__ . '/liste.php';
}else{
    echo 'Page vide';
}
?>
</body>
</html>
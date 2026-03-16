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
}elseif ($page == 'ajout') {
    require_once __DIR__ . '/ajout.php';
}elseif($page == 'detail'){
    require_once __DIR__ . '/detail.php';
}elseif($page == 'supprimer'){
    //Traitement de suppression d'un article
    if(isset($_GET['id']) && !empty($_GET['id'])) {
        $id = (int)$_GET['id'];
        
        $resultat = supprimerArticle($id);
        if($resultat) {
            header('Location: ' . WEBROOT . '?page=liste&success=supprime');
            exit;
        } else {
            header('Location: ' . WEBROOT . '?page=liste&error=tache_non_trouvee');
            exit;
        }
    }
}else{
    echo 'Page vide';
}
?>
</body>
</html>
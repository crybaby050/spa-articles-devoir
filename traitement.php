<?php
require_once('fonction.php');
//Traitement d'affichage de tous les articles
$articles = getAllArticles();

//Traitement d'ajout de d'article
if(isset($_POST['enregistrer'])){
    $titre = trim($_POST['titre']);
    $categorie = trim($_POST['categorie']);
    $cont = trim($_POST['cont']);
    addArticles($titre,$categorie,$cont);
    header("Location:".WEBROOT."?page=liste");
}

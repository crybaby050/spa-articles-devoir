<?php
require_once('fonction.php');
//Traitement d'affichage de tous les articles
$articles = getAllArticles();

//Traitement d'ajout de d'article
$categories = findAllCategories();

if(isset($_POST['enregistrer'])){
    $titre = trim($_POST['titre']);
    $categorie = intval($_POST['categorie'] ?? 0);
    $cont = trim($_POST['contenue']);
    addArticles($titre, $categorie, $cont);
    header("Location:".WEBROOT."?page=liste");
}

//Traitement de la page detail
// Vérifier si un ID est fourni
if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $article = findOneArticle($id);
} 


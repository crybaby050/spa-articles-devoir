<?php
function getAllArticles(): array {
    return $_SESSION['articles'];
}

function findCategorieById(int $id):string{
    foreach($_SESSION['categories'] as $categorie){
        if($categorie['id'] == $id){
            return $categorie['libelle'];
        }
    }
    return null;
}

function newId() {
    $maxId = 0;
    if(isset($_SESSION['articles'])) {
        foreach ($_SESSION['articles'] as $article) {
            if ($article['id'] > $maxId) {
                $maxId = $article['id'];
            }
        }
    }
    return $maxId + 1;
}

function addArticles($title, $categorie, $cont){
    $newArticles = [
        'id' => newId(),
        'titre' => $title,
        'catergorie_id' => $categorie,
        'contenue' => $cont
    ];
    $_SESSION['articles'][] = $newArticles;
}
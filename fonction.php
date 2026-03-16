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

function findOneArticle($id):array{
    foreach($_SESSION['articles'] as $article){
        if($article['id'] == $id){
            return $article;
        }
    }
    return [];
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
        'categorie_id' => $categorie,
        'contenue' => $cont
    ];
    $_SESSION['articles'][] = $newArticles;
    return $newArticles;
}

function findAllCategories(){
    return $_SESSION['categories'];
}


function supprimerArticle(int $id): bool {
    // Parcourir les tâches pour trouver celle avec l'ID correspondant
    foreach($_SESSION['articles'] as $key => $article) {
        if(isset($article['id']) && $article['id'] == $id) {
            // Supprimer la tâche du tableau
            unset($_SESSION['articles'][$key]);
            // Réindexer le tableau pour éviter les trous
            $_SESSION['articles'] = array_values($_SESSION['articles']);
            
            error_log("supprimerTache: Tâche ID $id supprimée avec succès");
            return true;
        }
    }
    return false;
}

/*
function findCategorieIdByLibelle(string $lib):int{
    foreach($_SESSION['categories'] as $categorie){
        if(strtolower($categorie['libelle']) == strtolower($lib)){
            return $categorie['id'];
        }
    }
    return null;
}
*/
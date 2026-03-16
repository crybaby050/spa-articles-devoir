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
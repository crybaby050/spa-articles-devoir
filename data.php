<?php
session_start();
//session_unset();
//session_destroy();
if(!isset($_SESSION['articles'])){
    $_SESSION['articles'] = [
    [
        'id' => 1,
        'titre' => "Smartphone XYZ Pro",
        'categorie' => 1,
        'contenue' => 'Smartphone dernier cri avec écran 6.7 pouces, 128GB stockage, appareil photo 108MP'
    ],
    [
        'id' => 2,
        'titre' => "Laptop UltraBook 15",
        'categorie' => 1,
        'contenue' => 'Ordinateur portable fin et léger, processeur i7, 16GB RAM, SSD 512GB'
    ],
    [
        'id' => 3,
        'titre' => "T-shirt Coton Bio",
        'categorie' => 2,
        'contenue' => 'T-shirt en coton biologique, coupe classique, disponible en plusieurs couleurs'
    ],
    [
        'id' => 4,
        'titre' => "Jean Slim Noir",
        'categorie' => 2,
        'contenue' => 'Jean coupe slim, tissu stretch, noir profond, taille 28 à 42'
    ],
    [
        'id' => 5,
        'titre' => "Robot Cuiseur Multifonction",
        'categorie' => 3,
        'contenue' => 'Robot de cuisine avec 10 programmes automatiques, cuve 5L, vapeur et mijotage'
    ],
    [
        'id' => 6,
        'titre' => "Cafetière Expresso",
        'categorie' => 3,
        'contenue' => 'Machine à café expresso avec broyeur intégré, pression 15 bars, buse vapeur'
    ],
    [
        'id' => 7,
        'titre' => "Canapé d'angle 3 places",
        'categorie' => 4,
        'contenue' => 'Canapé d\'angle convertible, revêtement velours, structure bois massif'
    ],
    [
        'id' => 8,
        'titre' => "Table à manger extensible",
        'categorie' => 4,
        'contenue' => 'Table en bois massif, extensible de 160 à 220cm, 6 à 10 personnes'
    ],
    [
        'id' => 9,
        'titre' => "Casque Audio Bluetooth",
        'categorie' => 1,
        'contenue' => 'Casque sans fil avec réduction de bruit active, autonomie 30h'
    ],
    [
        'id' => 10,
        'titre' => "Chaussures de Sport Running",
        'categorie' => 2,
        'contenue' => 'Chaussures de running amorti renforcé, semelle respirante, pointures 38 à 46'
    ]
];
}
if(!isset($_SESSION['categories'])){
    $_SESSION['categories']=[
        [
            'id' => 1,
            'libelle' => "Electronique",
        ],
        [
            'id' => 2,
            'libelle' => "Vetement",
        ],
        [
            'id' => 3,
            'libelle' => "Friperie",
        ],
        [
            'id' => 4,
            'libelle' => "Meuble",
        ]
    ];
}
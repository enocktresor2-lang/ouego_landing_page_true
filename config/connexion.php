
<?php

// Paramètres de connexion à MySQL
$serveur = "localhost";
$nom_bdd = "landing_bd";
$utilisateur = "root";
$mot_de_passe = "";

try {

    // Connexion à la base de données avec PDO
    $connexion = new PDO(
        "mysql:host=$serveur;dbname=$nom_bdd;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe
    );

    // Gestion des erreurs
    $connexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $erreur) {

    die("Erreur de connexion : " . $erreur->getMessage());

}

?>

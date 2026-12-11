
<?php

// Connexion à la base de données
require_once __DIR__ . "/config/connexion.php";

// Vérifier que le formulaire a été envoyé avec POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: devis.php");
    exit;
}

// Récupération et nettoyage des données du formulaire

$nom_client = trim(isset($_POST["nom_client"]) ? $_POST["nom_client"] : "");

$telephone = trim(isset($_POST["telephone"]) ? $_POST["telephone"] : "");

$email = trim(isset($_POST["email"]) ? $_POST["email"] : "");

$entreprise = trim(isset($_POST["entreprise"]) ? $_POST["entreprise"] : "");

$adresse = trim(isset($_POST["adresse"]) ? $_POST["adresse"] : "");

$type_service = trim(isset($_POST["type_service"]) ? $_POST["type_service"] : "");

$quantite = trim(isset($_POST["quantite"]) ? $_POST["quantite"] : "");

$lieu_livraison = trim(isset($_POST["lieu_livraison"]) ? $_POST["lieu_livraison"] : "");

$description = trim(isset($_POST["description"]) ? $_POST["description"] : "");

// Vérification des champs obligatoires
if (
    $nom_client === "" ||
    $telephone === "" ||
    $email === "" ||
    $adresse === "" ||
    $type_service === "" ||
    $description === ""
) {
    die("Veuillez remplir tous les champs obligatoires.");
}

// Vérification du format de l'adresse e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("L'adresse e-mail saisie n'est pas valide.");
}

try {

    // Préparation de la requête SQL
    $requete = $connexion->prepare("
        INSERT INTO devis (
            nom_client,
            telephone,
            email,
            entreprise,
            adresse,
            type_service,
            quantite,
            lieu_livraison,
            description
        ) VALUES (
            :nom_client,
            :telephone,
            :email,
            :entreprise,
            :adresse,
            :type_service,
            :quantite,
            :lieu_livraison,
            :description
        )
    ");

    // Exécution de la requête avec les données du formulaire
    $requete->execute([
        ":nom_client" => $nom_client,
        ":telephone" => $telephone,
        ":email" => $email,
        ":entreprise" => $entreprise,
        ":adresse" => $adresse,
        ":type_service" => $type_service,
        ":quantite" => $quantite,
        ":lieu_livraison" => $lieu_livraison,
        ":description" => $description
    ]);

    // Redirection après enregistrement réussi
    header("Location: devis.php?success=1");
    exit;

} catch (PDOException $erreur) {

    // Enregistrer les détails techniques dans les journaux du serveur
    error_log($erreur->getMessage());

    // Afficher un message simple à l'utilisateur
    die("Une erreur est survenue lors de l'enregistrement. Veuillez réessayer.");
}

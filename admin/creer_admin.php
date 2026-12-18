
<?php

// Connexion à la base de données
require_once __DIR__ . "/../config/connexion.php";

$message = "";

// Vérifier l'envoi du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom_utilisateur = trim($_POST["nom_utilisateur"]);
    $mot_de_passe = $_POST["mot_de_passe"];

    if ($nom_utilisateur == "" || $mot_de_passe == "") {

        $message = "Tous les champs sont obligatoires.";

    } elseif (strlen($mot_de_passe) < 8) {

        $message = "Le mot de passe doit contenir au moins 8 caractères.";

    } else {

        try {

            // Sécuriser le mot de passe
            $mot_de_passe_hash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );

            // Préparer la requête SQL
            $requete = $connexion->prepare(
                "INSERT INTO administrateurs
                (nom_utilisateur, mot_de_passe)
                VALUES (:nom, :mot_de_passe)"
            );

            // Enregistrer l'administrateur
            $requete->execute(array(
                ":nom" => $nom_utilisateur,
                ":mot_de_passe" => $mot_de_passe_hash
            ));

            $message = "Administrateur créé avec succès !";

        } catch (PDOException $erreur) {

            error_log($erreur->getMessage());

            $message = "Erreur : cet identifiant existe peut-être déjà.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un administrateur</title>
</head>

<body>

    <h2>Créer un compte administrateur OUEGO</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Nom d'utilisateur</label><br>
        <input type="text" name="nom_utilisateur" required>

        <br><br>

        <label>Mot de passe</label><br>
        <input type="password" name="mot_de_passe" required>

        <br><br>

        <button type="submit">Créer le compte</button>

    </form>

</body>
</html>

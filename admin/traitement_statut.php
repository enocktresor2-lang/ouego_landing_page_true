
<?php

// Démarrer la session
session_start();

// Vérifier si l'administrateur est connecté
if (!isset($_SESSION['admin_id'])) {
    header("Location: connexion.php");
    exit;
}

// Vérifier si le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer l'identifiant de la demande
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    // Récupérer le nouveau statut
    $statut = isset($_POST['statut']) ? $_POST['statut'] : '';

    // Vérifier les valeurs autorisées
    if ($id > 0 && ($statut == 'Nouvelle' || $statut == 'Traitée')) {

        // Connexion à la base de données
        require_once '../config/connexion.php';

        // Préparer la requête SQL
        $requete = $connexion->prepare(
            "UPDATE devis SET statut = :statut WHERE id = :id"
        );

        // Exécuter la requête
        $requete->execute(array(
            ':statut' => $statut,
            ':id' => $id
        ));
    }
}

// Retourner au tableau de bord
header("Location: index.php");
exit;

?>

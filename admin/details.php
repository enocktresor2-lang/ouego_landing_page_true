
<?php

// ==========================================
// 1. DEMARRAGE ET VERIFICATION DE LA SESSION
// ==========================================

// Démarrer la session
session_start();

// Vérifier si l'administrateur est connecté
if (!isset($_SESSION["admin_id"])) {

    // Rediriger vers la connexion
    header("Location: connexion.php");
    exit;

}


// ==========================================
// 2. CONNEXION A LA BASE DE DONNEES
// ==========================================

// Inclure le fichier de connexion PDO
require_once __DIR__ . "/../config/connexion.php";


// ==========================================
// 3. RECUPERATION DE L'IDENTIFIANT
// ==========================================

// Vérifier si un identifiant est transmis dans l'URL
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    die("Identifiant de demande invalide.");

}

// Récupérer l'identifiant
$id = (int) $_GET["id"];


// ==========================================
// 4. RECUPERATION DES DETAILS DE LA DEMANDE
// ==========================================

// Préparer la requête SQL
$requete = $connexion->prepare(
    "SELECT * FROM devis WHERE id = :id"
);

// Exécuter la requête
$requete->execute(array(
    ":id" => $id
));

// Récupérer les informations
$demande = $requete->fetch(PDO::FETCH_ASSOC);


// Vérifier si la demande existe
if (!$demande) {

    die("Cette demande de devis n'existe pas.");

}


// ==========================================
// 5. PREPARATION DES INFORMATIONS
// ==========================================

// Fonction pour sécuriser et afficher les données
function afficherValeur($valeur) {

    if ($valeur === null || trim((string) $valeur) === "") {

        return "Non renseigné";

    }

    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        "UTF-8"
    );

}


// Récupérer le statut
$statut = strtolower(trim($demande["statut"]));

// Déterminer la couleur du badge
if ($statut == "traitee" || $statut == "traitée") {

    $classeStatut = "status-done";

} else {

    $classeStatut = "status-new";

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <!-- Encodage -->
    <meta charset="UTF-8">

    <!-- Adaptation aux écrans mobiles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Titre -->
    <title>Détails de la demande | OUEGO</title>


    <!-- ==========================================
         6. STYLES CSS DE LA PAGE
    ========================================== -->

    <style>

        /* Configuration générale */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            color: #263238;
            min-height: 100vh;
        }


        /* ==========================================
           7. BARRE SUPERIEURE
        ========================================== */

        .topbar {
            background-color: #00529F;
            color: white;
            padding: 22px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        /* Logo officiel OUEGO */
        .logo img {
            display: block;
            width: 155px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .logo p {
            font-size: 12px;
            color: #d5eaf7;
            margin-top: 5px;
        }

        .admin-info {
            font-size: 13px;
            color: white;
        }


        /* ==========================================
           8. CONTENU PRINCIPAL
        ========================================== */

        .main-content {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-header h2 {
            color: #00529F;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #89949a;
            font-size: 14px;
        }


        /* ==========================================
           9. CARTES D'INFORMATIONS
        ========================================== */

        .info-card {
            background-color: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            margin-bottom: 25px;
            border-left: 4px solid #00529F;
        }

        .info-card h3 {
            font-size: 18px;
            color: #00529F;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f2;
        }


        /* Organisation des informations */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px 35px;
        }

        .info-item {
            min-width: 0;
        }

        .info-item label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #89949a;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .info-item p {
            font-size: 14px;
            color: #263238;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }


        /* Description du client */
        .description {
            background-color: #f4faff;
            border: 1px solid #e1edf5;
            padding: 18px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.8;
            color: #45545e;
            overflow-wrap: anywhere;
        }


        /* ==========================================
           10. BADGES DES STATUTS
        ========================================== */

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-new {
            background-color: #fff3dc;
            color: #a96b0b;
        }

        .status-done {
            background-color: #e1f5eb;
            color: #08794e;
        }


        /* ==========================================
           11. BOUTONS DE NAVIGATION
        ========================================== */

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-retour {
            display: inline-block;
            background-color: #EC6610;
            color: white;
            padding: 13px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-retour:hover {
            background-color: #D95708;
        }


        /* ==========================================
           12. PIED DE PAGE
        ========================================== */

        .footer {
            text-align: center;
            padding: 30px 15px;
            color: #929da2;
            font-size: 12px;
            margin-top: 35px;
        }

        .footer strong {
            color: #00529F;
        }


        /* ==========================================
           13. RESPONSIVE DESIGN
        ========================================== */

        @media screen and (max-width: 700px) {

            .topbar {
                padding: 20px;
                align-items: flex-start;
                flex-direction: column;
            }

            .logo img {
                width: 140px;
            }

            .main-content {
                padding: 0 15px;
                margin-top: 25px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-header h2 {
                font-size: 21px;
            }

            .info-card {
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

        }

    </style>

</head>


<body>


    <!-- ==========================================
         14. BARRE SUPERIEURE
    ========================================== -->

    <header class="topbar">

        <!-- Logo officiel OUEGO -->
        <div class="logo">

            <img
                src="logo-ouego.webp"
                alt="Logo officiel OUEGO"
            >

            <p>Administration</p>

        </div>


        <!-- Administrateur connecté -->
        <div class="admin-info">

            Administrateur :

            <strong>
                <?php
                    echo afficherValeur($_SESSION["admin_nom"]);
                ?>
            </strong>

        </div>

    </header>


    <!-- ==========================================
         15. CONTENU PRINCIPAL
    ========================================== -->

    <main class="main-content">


        <!-- En-tête de la page -->
        <div class="page-header">

            <div>

                <h2>Détails de la demande</h2>

                <p>
                    Consultez toutes les informations
                    transmises par votre client.
                </p>

            </div>

        </div>


        <!-- ==========================================
             16. INFORMATIONS PERSONNELLES
        ========================================== -->

        <section class="info-card">

            <h3>Informations personnelles du client</h3>

            <div class="info-grid">


                <!-- Nom du client -->
                <div class="info-item">

                    <label>Nom du client</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["nom_client"]);
                        ?>
                    </p>

                </div>


                <!-- Téléphone -->
                <div class="info-item">

                    <label>Téléphone</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["telephone"]);
                        ?>
                    </p>

                </div>


                <!-- Email -->
                <div class="info-item">

                    <label>Adresse email</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["email"]);
                        ?>
                    </p>

                </div>


                <!-- Entreprise -->
                <div class="info-item">

                    <label>Entreprise</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["entreprise"]);
                        ?>
                    </p>

                </div>


                <!-- Adresse du client -->
                <div class="info-item">

                    <label>Adresse du client</label>

                        <p>
                            <?php
                                echo afficherValeur($demande["adresse"]);
                            ?>
                        </p>

                </div>


            </div>

        </section>


        <!-- ==========================================
             17. INFORMATIONS SUR LE SERVICE
        ========================================== -->

        <section class="info-card">

            <h3>Informations sur la demande</h3>

            <div class="info-grid">


                <!-- Type de service -->
                <div class="info-item">

                    <label>Type de service</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["type_service"]);
                        ?>
                    </p>

                </div>


                <!-- Quantité -->
                <div class="info-item">

                    <label>Quantité</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["quantite"]);
                        ?>
                    </p>

                </div>


                <!-- Lieu de livraison -->
                <div class="info-item">

                    <label>Lieu de livraison</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["lieu_livraison"]);
                        ?>
                    </p>

                </div>


            </div>


            <!-- Description -->
            <div class="info-item" style="margin-top: 25px;">

                <label>Description du besoin</label>

                <div class="description">

                    <?php

                    if (
                        $demande["description"] === null ||
                        trim((string) $demande["description"]) === ""
                    ) {

                        echo "Aucune description fournie.";

                    } else {

                        echo nl2br(
                            afficherValeur($demande["description"])
                        );

                    }

                    ?>

                </div>

            </div>

        </section>


        <!-- ==========================================
             18. SUIVI DE LA DEMANDE
        ========================================== -->

        <section class="info-card">

            <h3>Suivi administratif</h3>

            <div class="info-grid">


                <!-- Identifiant -->
                <div class="info-item">

                    <label>Numéro de demande</label>

                    <p>
                        #<?php echo (int) $demande["id"]; ?>
                    </p>

                </div>


                <!-- Date -->
                <div class="info-item">

                    <label>Date de demande</label>

                    <p>
                        <?php
                            echo afficherValeur($demande["date_demande"]);
                        ?>
                    </p>

                </div>


                <!-- Statut -->
                <div class="info-item">

                    <label>Statut actuel</label>

                    <p>

                        <span class="status <?php echo $classeStatut; ?>">

                            <?php
                                echo afficherValeur($demande["statut"]);
                            ?>

                        </span>

                    </p>

                </div>


            </div>

        </section>


        <!-- ==========================================
             19. RETOUR AU TABLEAU DE BORD
        ========================================== -->

        <div class="actions">

            <a href="index.php" class="btn-retour">

                Retour au tableau de bord

            </a>

        </div>


    </main>


    <!-- ==========================================
         20. PIED DE PAGE
    ========================================== -->

    <footer class="footer">

        <p>

            &copy; <?php echo date("Y"); ?>

            <strong>OUEGO</strong> -

            Tous droits réservés.

        </p>

    </footer>


</body>

</html>

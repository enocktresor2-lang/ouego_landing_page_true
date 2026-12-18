
<?php

// ==========================================
// 1. DEMARRAGE ET VERIFICATION DE LA SESSION
// ==========================================

session_start();

// Vérifier si l'administrateur est connecté
if (!isset($_SESSION["admin_id"])) {
    header("Location: connexion.php");
    exit;
}


// ==========================================
// 2. CONNEXION A LA BASE DE DONNEES
// ==========================================

require_once __DIR__ . "/../config/connexion.php";


// ==========================================
// 3. RECUPERATION DES DEMANDES DE DEVIS
// ==========================================

$requete = $connexion->query(
    "SELECT * FROM devis ORDER BY date_demande DESC"
);

$demandes = $requete->fetchAll(PDO::FETCH_ASSOC);


// ==========================================
// 4. CALCUL DES STATISTIQUES
// ==========================================

$total = count($demandes);
$nouvelles = 0;
$traitees = 0;

foreach ($demandes as $demande) {

    if ($demande["statut"] == "Nouvelle") {
        $nouvelles++;
    }

    if ($demande["statut"] == "Traitée") {
        $traitees++;
    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <!-- Encodage -->
    <meta charset="UTF-8">

    <!-- Adaptation aux écrans mobiles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Titre de la page -->
    <title>Administration | OUEGO</title>

    <!-- Liaison avec la feuille de style CSS -->
    <link rel="stylesheet" href="style_admin.css">


    <!-- ==========================================
         5. STYLES DU LOGO ET DU BOUTON SITE PRINCIPAL
    ========================================== -->

    <style>

        /* Logo officiel OUEGO */
        .logo img {
            display: block;
            width: 155px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
            margin: 0 auto 12px;
        }

        /* Bouton vers le site principal */
        .btn-site {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 12px 10px;
            margin-top: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 7px;
            color: white;
            background-color: transparent;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .btn-site:hover {
            background-color: #EC6610;
            border-color: #EC6610;
            color: white;
        }

        .btn-site span {
            font-size: 17px;
        }

    </style>

</head>

<body>

    <!-- ==========================================
         6. STRUCTURE PRINCIPALE DE L'ADMINISTRATION
    =========================================== -->

    <div class="dashboard">


        <!-- ==================================
             7. BARRE LATERALE DE NAVIGATION
        =================================== -->

        <aside class="sidebar">

            <!-- Identité de l'entreprise -->
            <div class="logo">

                <!-- Logo officiel OUEGO -->
                <img
                    src="logo-ouego.webp"
                    alt="Logo officiel OUEGO"
                >

                <p>Administration</p>

            </div>


            <!-- ==================================
                 BOUTON VERS LE SITE PRINCIPAL
            =================================== -->

            <a
                href="../index.php"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-site"
            >
                <span>↗</span>
                Visiter le site OUEGO
            </a>


            <!-- Menu de navigation -->
            <nav class="menu">

                <a href="index.php" class="menu-link active">
                    Tableau de bord
                </a>

                <a href="#demandes" class="menu-link">
                    Demandes de devis
                </a>

                <a href="deconnexion.php" class="menu-link logout">
                    Déconnexion
                </a>

            </nav>


            <!-- Informations de l'administrateur -->
            <div class="sidebar-footer">

                Connecté en tant que<br>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $_SESSION["admin_nom"],
                        ENT_QUOTES,
                        "UTF-8"
                    );
                    ?>
                </strong>

            </div>

        </aside>


        <!-- ==================================
             8. CONTENU PRINCIPAL
        =================================== -->

        <main class="main-content">


            <!-- En-tête -->
            <header class="topbar">

                <div>
                    <h1>Tableau de bord</h1>

                    <p>
                        Bienvenue dans votre espace d'administration.
                    </p>
                </div>

                <a href="deconnexion.php" class="btn-logout">
                    Se déconnecter
                </a>

            </header>


            <!-- ==================================
                 9. CARTES DES STATISTIQUES
            =================================== -->

            <section class="stats-container">


                <!-- Carte : Total des demandes -->
                <div class="stat-card">

                    <p>Total des demandes</p>

                    <h2>
                        <?php echo $total; ?>
                    </h2>

                    <span>Demandes enregistrées</span>

                </div>


                <!-- Carte : Nouvelles demandes -->
                <div class="stat-card new-card">

                    <p>Nouvelles demandes</p>

                    <h2>
                        <?php echo $nouvelles; ?>
                    </h2>

                    <span>En attente de traitement</span>

                </div>


                <!-- Carte : Demandes traitées -->
                <div class="stat-card done-card">

                    <p>Demandes traitées</p>

                    <h2>
                        <?php echo $traitees; ?>
                    </h2>

                    <span>Demandes prises en charge</span>

                </div>

            </section>


            <!-- ==================================
                 10. TABLEAU DES DEMANDES DE DEVIS
            =================================== -->

            <section class="table-section" id="demandes">

                <div class="section-header">

                    <div>
                        <h2>Demandes de devis</h2>

                        <p>
                            Consultez et gérez les demandes des clients.
                        </p>
                    </div>

                    <span class="total-badge">
                        <?php echo $total; ?> demande(s)
                    </span>

                </div>


                <?php if ($total > 0): ?>

                    <!-- Conteneur permettant le défilement sur mobile -->
                    <div class="table-container">

                        <table>

                            <!-- En-têtes du tableau -->
                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Téléphone</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>


                            <!-- Corps du tableau -->
                            <tbody>

                                <?php foreach ($demandes as $demande): ?>

                                    <tr>

                                        <!-- Identifiant -->
                                        <td>
                                            #<?php echo (int) $demande["id"]; ?>
                                        </td>


                                        <!-- Nom du client -->
                                        <td class="client-name">
                                            <?php
                                            echo htmlspecialchars(
                                                $demande["nom_client"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            );
                                            ?>
                                        </td>


                                        <!-- Téléphone -->
                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $demande["telephone"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            );
                                            ?>
                                        </td>


                                        <!-- Service demandé -->
                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $demande["type_service"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            );
                                            ?>
                                        </td>


                                        <!-- Date de réception -->
                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $demande["date_demande"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            );
                                            ?>
                                        </td>


                                        <!-- Affichage du statut -->
                                        <td>

                                            <?php if ($demande["statut"] == "Traitée"): ?>

                                                <span class="status status-done">
                                                    Traitée
                                                </span>

                                            <?php else: ?>

                                                <span class="status status-new">
                                                    Nouvelle
                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <!-- ==================================
                                             11. ACTIONS SUR LES DEMANDES
                                        =================================== -->

                                        <td>

                                            <div class="actions">


                                                <!-- Formulaire de modification du statut -->
                                                <form
                                                    method="POST"
                                                    action="traitement_statut.php"
                                                >

                                                    <!-- Identifiant de la demande -->
                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?php echo (int) $demande["id"]; ?>"
                                                    >


                                                    <!-- Choix du nouveau statut -->
                                                    <select name="statut">

                                                        <option
                                                            value="Nouvelle"
                                                            <?php
                                                            if ($demande["statut"] == "Nouvelle") {
                                                                echo "selected";
                                                            }
                                                            ?>
                                                        >
                                                            Nouvelle
                                                        </option>


                                                        <option
                                                            value="Traitée"
                                                            <?php
                                                            if ($demande["statut"] == "Traitée") {
                                                                echo "selected";
                                                            }
                                                            ?>
                                                        >
                                                            Traitée
                                                        </option>

                                                    </select>


                                                    <!-- Bouton de modification -->
                                                    <button
                                                        type="submit"
                                                        class="btn-modifier"
                                                    >
                                                        Modifier
                                                    </button>

                                                </form>


                                                <!-- Lien vers les détails -->
                                                <a
                                                    href="details.php?id=<?php echo (int) $demande["id"]; ?>"
                                                    class="btn-details"
                                                >
                                                    Détails
                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <!-- Message si aucune demande n'existe -->
                    <div class="empty-message">

                        <h3>Aucune demande pour le moment</h3>

                        <p>
                            Les nouvelles demandes de devis apparaîtront ici.
                        </p>

                    </div>

                <?php endif; ?>

            </section>


            <!-- ==================================
                 12. PIED DE PAGE
            =================================== -->

            <footer class="footer">

                <p>
                    OUEGO &copy; <?php echo date("Y"); ?>
                    - Espace d'administration
                </p>

            </footer>

        </main>

    </div>

</body>

</html>

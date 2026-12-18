
<?php

// ==========================================
// 1. DEMARRER LA SESSION
// ==========================================

session_start();


// ==========================================
// 2. CONNEXION A LA BASE DE DONNEES
// ==========================================

require_once __DIR__ . "/../config/connexion.php";


// ==========================================
// 3. INITIALISER LE MESSAGE D'ERREUR
// ==========================================

$message = "";


// ==========================================
// 4. TRAITEMENT DU FORMULAIRE
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les informations saisies
    $nom_utilisateur = isset($_POST["nom_utilisateur"])
        ? trim($_POST["nom_utilisateur"])
        : "";

    $mot_de_passe = isset($_POST["mot_de_passe"])
        ? $_POST["mot_de_passe"]
        : "";

    // Vérifier que les champs sont remplis
    if ($nom_utilisateur == "" || $mot_de_passe == "") {

        $message = "Veuillez remplir tous les champs.";

    } else {

        try {

            // Rechercher l'administrateur dans la base
            $requete = $connexion->prepare(
                "SELECT * FROM administrateurs
                WHERE nom_utilisateur = :nom"
            );

            $requete->execute(array(
                ":nom" => $nom_utilisateur
            ));

            $administrateur = $requete->fetch(PDO::FETCH_ASSOC);


            // ==========================================
            // 5. VERIFICATION DU MOT DE PASSE
            // ==========================================

            if (
                $administrateur &&
                password_verify(
                    $mot_de_passe,
                    $administrateur["mot_de_passe"]
                )
            ) {

                // Régénérer l'identifiant de session
                session_regenerate_id(true);

                // Enregistrer les informations de session
                $_SESSION["admin_id"] = $administrateur["id"];
                $_SESSION["admin_nom"] = $administrateur["nom_utilisateur"];

                // Rediriger vers le tableau de bord
                header("Location: index.php");
                exit;

            } else {

                $message = "Identifiant ou mot de passe incorrect.";

            }

        } catch (PDOException $erreur) {

            // Enregistrer l'erreur dans les journaux
            error_log($erreur->getMessage());

            $message = "Une erreur est survenue. Réessayez.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion Administration | OUEGO</title>


    <!-- ==========================================
         6. STYLES CSS DE LA PAGE DE CONNEXION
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #263238;
        }


        /* Conteneur principal */
        .login-container {
            width: 100%;
            max-width: 420px;
            background-color: white;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
            border-top: 5px solid #00529F;
        }


        /* Logo officiel OUEGO */
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo img {
            display: block;
            width: 170px;
            max-width: 100%;
            height: auto;
            margin: 0 auto 15px;
            object-fit: contain;
        }

        .logo span {
            display: inline-block;
            background-color: #E5F4FA;
            color: #00529F;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }


        /* Présentation */
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            font-size: 21px;
            color: #263238;
            margin-bottom: 10px;
        }

        .login-header p {
            font-size: 13px;
            color: #89949a;
            line-height: 1.6;
        }


        /* Messages d'erreur */
        .error-message {
            background-color: #fff0f0;
            border-left: 4px solid #dc3545;
            color: #c62828;
            padding: 12px;
            border-radius: 5px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.5;
        }


        /* Champs du formulaire */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #45545e;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce3e8;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            background-color: #fafcfd;
        }

        .form-group input:focus {
            border-color: #00A8DD;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(0,168,221,0.10);
        }


        /* Conteneur du champ mot de passe */
        .password-container {
            position: relative;
        }

        /* Garder de l'espace pour l'icône */
        .password-container input {
            padding-right: 45px;
        }

        /* Bouton afficher / masquer */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #00529F;
            cursor: pointer;
            font-size: 19px;
            padding: 5px;
            line-height: 1;
        }

        .toggle-password:hover {
            color: #00A8DD;
        }

        .toggle-password:focus-visible {
            outline: 2px solid #00A8DD;
            border-radius: 4px;
        }


        /* Bouton de connexion */
        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background-color: #EC6610;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background-color: #D95708;
        }


        /* Pied de page */
        .login-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #edf0f2;
            font-size: 12px;
            color: #929da2;
        }

        .login-footer strong {
            color: #00529F;
        }


        /* Responsive design */
        @media screen and (max-width: 480px) {

            .login-container {
                padding: 30px 22px;
            }

            .logo img {
                width: 145px;
            }

            .login-header h2 {
                font-size: 19px;
            }

        }

    </style>

</head>


<body>

    <!-- ==========================================
         7. CONTENEUR DE CONNEXION
    ========================================== -->

    <div class="login-container">


        <!-- Logo officiel et identité OUEGO -->
        <div class="logo">

            <img
                src="logo-ouego.png"
                alt="Logo officiel OUEGO"
            >

            <span>ESPACE ADMINISTRATION</span>

        </div>


        <!-- Présentation du formulaire -->
        <div class="login-header">

            <h2>Bienvenue !</h2>

            <p>
                Connectez-vous pour accéder à votre
                espace administrateur.
            </p>

        </div>


        <!-- ==========================================
             8. AFFICHAGE DU MESSAGE D'ERREUR
        ========================================== -->

        <?php if ($message != ""): ?>

            <div class="error-message" role="alert">

                <?php
                echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    "UTF-8"
                );
                ?>

            </div>

        <?php endif; ?>


        <!-- ==========================================
             9. FORMULAIRE DE CONNEXION
        ========================================== -->

        <form method="POST" action="">

            <!-- Nom d'utilisateur -->
            <div class="form-group">

                <label for="nom_utilisateur">
                    Nom d'utilisateur
                </label>

                <input
                    type="text"
                    id="nom_utilisateur"
                    name="nom_utilisateur"
                    placeholder="Entrez votre identifiant"
                    autocomplete="username"
                    required
                >

            </div>


            <!-- Mot de passe avec bouton afficher/masquer -->
            <div class="form-group">

                <label for="mot_de_passe">
                    Mot de passe
                </label>

                <div class="password-container">

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        required
                    >

                    <!-- Bouton pour afficher ou masquer le mot de passe -->
                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Afficher le mot de passe"
                        aria-pressed="false"
                    >
                        👁
                    </button>

                </div>

            </div>


            <!-- Bouton de connexion -->
            <button type="submit" class="btn-login">

                Se connecter

            </button>

        </form>


        <!-- ==========================================
             10. PIED DE PAGE
        ========================================== -->

        <div class="login-footer">

            <p>
                &copy; <?php echo date("Y"); ?>
                <strong>OUEGO</strong> -
                Tous droits réservés.
            </p>

        </div>

    </div>


    <!-- ==========================================
         11. JAVASCRIPT : AFFICHER / MASQUER
    ========================================== -->

    <script>

        // Récupérer les éléments HTML
        const motDePasse = document.getElementById("mot_de_passe");
        const boutonOeil = document.getElementById("togglePassword");


        // Ajouter un événement au clic sur l'œil
        boutonOeil.addEventListener("click", function () {

            if (motDePasse.type === "password") {

                // Afficher le mot de passe
                motDePasse.type = "text";

                boutonOeil.textContent = "🙈";

                boutonOeil.setAttribute(
                    "aria-label",
                    "Masquer le mot de passe"
                );

                boutonOeil.setAttribute("aria-pressed", "true");

            } else {

                // Masquer le mot de passe
                motDePasse.type = "password";

                boutonOeil.textContent = "👁";

                boutonOeil.setAttribute(
                    "aria-label",
                    "Afficher le mot de passe"
                );

                boutonOeil.setAttribute("aria-pressed", "false");

            }

        });

    </script>

</body>

</html>

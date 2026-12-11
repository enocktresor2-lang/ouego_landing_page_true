
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Demandez votre devis auprès de OUEGO, spécialiste du transport, de la logistique et des matériaux de construction.">

    <title>Demande de devis | OUEGO</title>

    <!-- Feuille de style -->
    <link rel="stylesheet" href="style_devis.css">
</head>

<body>

    <!-- Conteneur principal -->
    <main class="devis-container">
        <?php if (isset($_GET["success"]) && $_GET["success"] == "1"): ?>

            <div class="message-succes">
                Votre demande de devis a été envoyée avec succès !
                Notre équipe vous contactera prochainement.
            </div>

        <?php endif; ?>
        <!-- En-tête avec logo -->
        <header class="devis-header">

            <a href="index.php" class="logo-link">
                <img
                    src="logo-ouego.png"
                    alt="Logo OUEGO"
                    class="logo-ouego"
                >
            </a>

            <div class="header-content">

                <h1>Demandez votre devis</h1>

                <p>
                    Vous avez un besoin en transport, logistique ou
                    matériaux de construction ? Présentez-nous votre
                    projet. Notre équipe vous accompagnera dans
                    la réalisation de vos besoins.
                </p>

            </div>

        </header>


        <!-- Formulaire de demande de devis -->
        <form action="traitement_devis.php" method="POST">


            <!-- SECTION 1 : INFORMATIONS DU CLIENT -->
            <fieldset>

                <legend>Informations du client</legend>

                <!-- Nom du client -->
                <div class="form-group">

                    <label for="nom_client">
                        Nom complet *
                    </label>

                    <input
                        type="text"
                        id="nom_client"
                        name="nom_client"
                        placeholder="Votre nom et prénom"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >

                </div>


                <!-- Téléphone -->
                <div class="form-group">

                    <label for="telephone">
                        Numéro de téléphone *
                    </label>

                    <input
                        type="tel"
                        id="telephone"
                        name="telephone"
                        placeholder="Ex : 07 00 00 00 00"
                        maxlength="20"
                        autocomplete="tel"
                        required
                    >

                </div>


                <!-- Adresse e-mail -->
                <div class="form-group">

                    <label for="email">
                        Adresse e-mail *
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Ex : exemple@gmail.com"
                        maxlength="150"
                        autocomplete="email"
                        required
                    >

                </div>


                <!-- Entreprise -->
                <div class="form-group">

                    <label for="entreprise">
                        Nom de l'entreprise
                        <span>(facultatif)</span>
                    </label>

                    <input
                        type="text"
                        id="entreprise"
                        name="entreprise"
                        placeholder="Nom de votre entreprise"
                        maxlength="150"
                        autocomplete="organization"
                    >

                </div>


                <!-- Adresse du client -->
                <div class="form-group">

                    <label for="adresse">
                        Votre adresse / Localisation *
                    </label>

                    <input
                        type="text"
                        id="adresse"
                        name="adresse"
                        placeholder="Ex : Cocody, Abidjan"
                        maxlength="255"
                        required
                    >

                </div>

            </fieldset>



            <!-- SECTION 2 : DÉTAILS DE LA DEMANDE -->
            <fieldset>

                <legend>Informations sur votre besoin</legend>


                <!-- Type de service -->
                <div class="form-group">

                    <label for="type_service">
                        Service souhaité *
                    </label>

                    <select
                        id="type_service"
                        name="type_service"
                        required
                    >

                        <option value="">
                            Sélectionnez un service
                        </option>

                        <option value="Achat de sable">
                            Achat de sable
                        </option>

                        <option value="Achat de gravier">
                            Achat de gravier
                        </option>

                        <option value="Achat de ciment">
                            Achat de ciment
                        </option>

                        <option value="Transport de marchandises">
                            Transport de marchandises
                        </option>

                        <option value="Livraison de matériaux">
                            Livraison de matériaux
                        </option>

                        <option value="Services logistiques">
                            Services logistiques
                        </option>

                        <option value="Autre demande">
                            Autre demande
                        </option>

                    </select>

                </div>


                <!-- Quantité -->
                <div class="form-group">

                    <label for="quantite">
                        Quantité souhaitée
                    </label>

                    <input
                        type="text"
                        id="quantite"
                        name="quantite"
                        placeholder="Ex : 10 tonnes, 20 sacs, 2 voyages..."
                    >

                </div>


                <!-- Lieu de livraison -->
                <div class="form-group">

                    <label for="lieu_livraison">
                        Lieu de livraison ou de destination
                    </label>

                    <input
                        type="text"
                        id="lieu_livraison"
                        name="lieu_livraison"
                        placeholder="Ex : Cocody, Abidjan"
                    >

                </div>


                <!-- Description -->
                <div class="form-group">

                    <label for="description">
                        Description de votre demande *
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        placeholder="Décrivez précisément votre besoin, les caractéristiques des matériaux, les délais souhaités ou toute autre information utile..."
                        required
                    ></textarea>

                </div>

            </fieldset>



            <!-- SECTION 3 : BOUTONS -->
            <div class="form-actions">

                <button type="submit">
                    Envoyer ma demande de devis
                </button>

                <button type="reset">
                    Réinitialiser
                </button>

            </div>


            <!-- Informations complémentaires -->
            <p class="form-note">
                * Les champs marqués sont obligatoires.
            </p>

        </form>


        <!-- Pied de page -->
        <footer class="devis-footer">

            <p>
                © 2026 OUEGO - Tous droits réservés.
            </p>

            <a href="index.php">
                Retour à l'accueil
            </a>

        </footer>

    </main>

</body>

</html>

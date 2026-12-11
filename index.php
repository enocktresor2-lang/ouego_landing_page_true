<?php

// Connexion à la base de données
require_once __DIR__ . '/config/connexion.php';

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="OUEGO, votre partenaire en transport, logistique et approvisionnement en matériaux de construction en Côte d'Ivoire.">

    <title>OUEGO | Transport, Logistique et Construction</title>

    <!-- Liaison avec la feuille de style -->
    <link rel="stylesheet" href="style.css">

    <!-- Police de caractères du site -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bibliothèque d'icônes -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <!-- ==========================================
         BARRE D'INFORMATIONS
    =========================================== -->

    <div class="barre-informations">

        <div class="contenu-informations conteneur">

            <p>Votre partenaire pour vos projets de construction</p>

            <a href="mailto:contact@ouego.com">
                contact@ouego.com
            </a>

            <div class="reseaux-sociaux">
                <span>Suivez-nous :</span>
                <a href="#" aria-label="Facebook">f</a>
                <a href="#" aria-label="Instagram">◎</a>
                <a href="#" aria-label="LinkedIn">in</a>
            </div>

        </div>

    </div>


    <!-- ==========================================
         EN-TETE ET NAVIGATION PRINCIPALE
    =========================================== -->

    <header class="section-accueil" id="accueil">

        <nav class="navigation-principale conteneur">

            <!-- Logo officiel de l'entreprise -->
            <a href="#accueil" class="logo-ouego">
                <img src="logo-ouego-inverse.png" alt="Logo officiel OUEGO">
            </a>

            <!-- Menu de navigation -->
            <ul class="liens-navigation">

                <li>
                    <a href="#accueil" class="lien-actif">Accueil</a>
                </li>

                <li>
                    <a href="#produits">Nos produits</a>
                </li>

                <li>
                    <a href="#services">Nos services</a>
                </li>

                <li>
                    <a href="#commande">Commander</a>
                </li>

                <li>
                    <a href="#contact">Contact</a>
                </li>

            </ul>

            <a href="devis.php" class="bouton-demande-devis">
                Demander un devis <span>→</span>
            </a>

        </nav>


        <!-- Présentation principale de l'entreprise -->
        <div class="contenu-accueil conteneur">

            <div class="presentation-entreprise">

                <span class="surtitre-accueil">
                    TRANSPORT • LOGISTIQUE • CONSTRUCTION
                </span>

                <h1>
                    Votre partenaire de confiance,
                    du <span>transport</span> à la
                    <span>construction.</span>
                </h1>

                <p>
                    Nous vous accompagnons avec des solutions fiables
                    en transport, logistique et approvisionnement en
                    matériaux de construction pour faciliter vos activités
                    et contribuer à la réussite de vos projets.
                </p>

                <div class="actions-accueil">

                    <a href="devis.php" class="bouton-principal">
                        Demander un devis <span>→</span>
                    </a>

                    <a href="tel:+2250503261313" class="contact-telephone">

                        <span class="icone-telephone">
                            <i data-lucide="phone"></i>
                        </span>

                        <span>
                            <small>APPELEZ-NOUS</small>
                            <strong>05 03 26 13 13</strong>
                        </span>

                    </a>

                </div>

            </div>

        </div>

    </header>


    <!-- ==========================================
         SECTION PRODUITS
    =========================================== -->

    <section class="section-produits" id="produits">

        <div class="conteneur">

            <div class="entete-section">

                <div>
                    <span class="surtitre-section">NOS PRODUITS</span>

                    <h2>
                        Les matériaux essentiels
                        à vos projets de construction.
                    </h2>
                </div>

                <p>
                    Découvrez nos matériaux de construction et bénéficiez
                    de solutions d'approvisionnement adaptées aux exigences
                    de vos différents chantiers.
                </p>

            </div>


            <!-- Présentation des matériaux disponibles -->
            <div class="grille-produits">

                <!-- Sable -->
                <article class="carte-produit carte-sable">

                    <div class="icone-produit">
                        <i data-lucide="mountain"></i>
                    </div>

                    <div class="informations-produit">

                        <h3>Sable</h3>

                        <p>
                            Du sable pour vos travaux de maçonnerie,
                            la préparation du béton et les différents
                            travaux de construction.
                        </p>

                    </div>

                    <a href="#commande" class="lien-commande">
                        Commander <span>→</span>
                    </a>

                </article>


                <!-- Gravier -->
                <article class="carte-produit carte-gravier">

                    <div class="icone-produit">
                        <i data-lucide="layers"></i>
                    </div>

                    <div class="informations-produit">

                        <h3>Gravier</h3>

                        <p>
                            Du gravier destiné aux travaux de bétonnage,
                            de fondation et d'aménagement de vos chantiers.
                        </p>

                    </div>

                    <a href="#commande" class="lien-commande">
                        Commander <span>→</span>
                    </a>

                </article>


                <!-- Ciment -->
                <article class="carte-produit carte-ciment">

                    <div class="icone-produit">
                        <i data-lucide="package"></i>
                    </div>

                    <div class="informations-produit">

                        <h3>Ciment</h3>

                        <p>
                            Du ciment pour vos travaux de maçonnerie,
                            de construction et de réalisation d'ouvrages.
                        </p>

                    </div>

                    <a href="#commande" class="lien-commande">
                        Commander <span>→</span>
                    </a>

                </article>

            </div>

        </div>

    </section>


    <!-- ==========================================
         SECTION SERVICES
    =========================================== -->

    <section class="section-services" id="services">

        <div class="conteneur">

            <div class="entete-section">

                <div>
                    <span class="surtitre-section">NOS SERVICES</span>

                    <h2>
                        Des solutions adaptées
                        à vos besoins.
                    </h2>
                </div>

                <p>
                    Nous mettons notre savoir-faire et nos moyens
                    logistiques à votre disposition pour répondre
                    aux besoins de vos activités.
                </p>

            </div>


            <!-- Présentation des prestations de l'entreprise -->
            <div class="grille-services">

                <article class="carte-service">

                    <div class="icone-service">
                        <i data-lucide="truck"></i>
                    </div>

                    <h3>Transport de marchandises</h3>

                    <p>
                        Acheminement de marchandises et de matériaux
                        vers vos différents points de livraison.
                    </p>

                </article>


                <article class="carte-service">

                    <div class="icone-service">
                        <i data-lucide="package-check"></i>
                    </div>

                    <h3>Approvisionnement en matériaux</h3>

                    <p>
                        Fourniture de sable, de gravier et de ciment
                        pour répondre aux besoins de vos chantiers.
                    </p>

                </article>


                <article class="carte-service">

                    <div class="icone-service">
                        <i data-lucide="route"></i>
                    </div>

                    <h3>Logistique et livraison</h3>

                    <p>
                        Organisation du transport et acheminement
                        de vos commandes vers leur destination.
                    </p>

                </article>

            </div>

        </div>

    </section>


    <!-- ==========================================
         SECTION PROCESSUS DE COMMANDE
    =========================================== -->

    <section class="section-commande" id="commande">

        <div class="conteneur">

            <div class="entete-commande">

                <div>
                    <span class="surtitre-section">COMMENT COMMANDER ?</span>

                    <h2>Trois étapes, un seul appel.</h2>

                    <p>
                        Passez votre commande simplement et laissez
                        OUEGO vous accompagner jusqu'à la livraison.
                    </p>
                </div>

                <a href="tel:+2250503261313" class="bouton-commande">
                    <i data-lucide="phone"></i>
                    Commander maintenant
                </a>

            </div>


            <!-- Les trois étapes du processus de commande -->
            <div class="etapes-commande">

                <div class="ligne-progression"></div>


                <!-- Première étape -->
                <article class="etape-commande">

                    <div class="icone-etape etape-active">

                        <i data-lucide="phone"></i>

                        <span class="numero-etape">1</span>

                    </div>

                    <h3>Passez votre commande</h3>

                    <p>
                        Contactez notre équipe pour exprimer
                        votre besoin et présenter votre projet.
                    </p>

                    <a href="tel:+2250503261313" class="bouton-appel">
                        <i data-lucide="phone"></i>
                        05 03 26 13 13
                    </a>

                </article>


                <!-- Deuxième étape -->
                <article class="etape-commande">

                    <div class="icone-etape">

                        <i data-lucide="clipboard-list"></i>

                        <span class="numero-etape">2</span>

                    </div>

                    <h3>Précisez votre besoin</h3>

                    <p>
                        Communiquez les informations nécessaires
                        à la préparation de votre commande.
                    </p>

                    <div class="details-commande">

                        <span>
                            <i data-lucide="package"></i>
                            Produit
                        </span>

                        <span>
                            <i data-lucide="layers"></i>
                            Quantité
                        </span>

                        <span>
                            <i data-lucide="map-pin"></i>
                            Destination
                        </span>

                        <span>
                            <i data-lucide="calendar"></i>
                            Date
                        </span>

                    </div>

                </article>


                <!-- Troisième étape -->
                <article class="etape-commande">

                    <div class="icone-etape">

                        <i data-lucide="truck"></i>

                        <span class="numero-etape">3</span>

                    </div>

                    <h3>Recevez votre commande</h3>

                    <p>
                        Après confirmation, nous organisons
                        l'acheminement de vos matériaux vers
                        votre chantier.
                    </p>

                    <div class="informations-livraison">

                        <span class="statut-confirme">
                            <i data-lucide="check-circle"></i>
                            Commande confirmée
                        </span>

                        <span class="statut-livraison">
                            <span class="point-orange"></span>
                            Livraison
                        </span>

                    </div>

                </article>

            </div>

        </div>

    </section>


    <!-- ==========================================
         PIED DE PAGE ET INFORMATIONS DE CONTACT
    =========================================== -->

    <footer class="pied-page" id="contact">

        <div class="conteneur-pied-page">

            <!-- Logo et coordonnées de l'entreprise -->
            <div class="entete-pied-page">

                <a href="#accueil" class="logo-pied-page">
                    <img src="logo-ouego-inverse.png" alt="Logo OUEGO">
                </a>

                <div class="coordonnees-entreprise">

                    <a href="tel:+2250503261313">
                        <i data-lucide="phone"></i>
                        05 03 26 13 13
                    </a>

                    <a href="mailto:contact@ouego.com">
                        <i data-lucide="mail"></i>
                        contact@ouego.com
                    </a>

                    <a href="https://ouego.com">
                        <i data-lucide="globe"></i>
                        ouego.com
                    </a>

                </div>

            </div>


            <!-- Liens complémentaires et droits réservés -->
            <div class="bas-pied-page">

                <p>
                    © 2026 OUEGO. Tous droits réservés.
                    Abidjan, Côte d'Ivoire.
                </p>

                <nav class="liens-pied-page" aria-label="Liens complémentaires">

                    <a href="faq-clients.html">FAQ clients</a>

                    <a href="faq-chauffeurs.html">FAQ chauffeurs</a>

                    <a href="cgu.html">CGU</a>

                    <a href="confidentialite.html">Confidentialité</a>

                </nav>

            </div>

        </div>

    </footer>


    <!-- Activation des icônes utilisées sur le site -->
    <script>
        lucide.createIcons();
    </script>

</body>

</html>
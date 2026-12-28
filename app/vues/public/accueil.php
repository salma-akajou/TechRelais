<?php

session_start();

$pageActuelle = 'accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>TechRelais — Réparation et suivi informatique</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="tr-public-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <section class="tr-hero" aria-labelledby="titre-accueil">
      <div class="container">
        <div class="row align-items-center g-4 g-xl-5">

          <div class="col-lg-6">
            <div class="tr-hero-content">

              <p class="tr-hero-label">Réparation & suivi informatique</p>

              <h1 id="titre-accueil">
                Une <span>seconde vie</span><br>
                pour vos appareils.
              </h1>

              <p class="tr-hero-description">
                Confiez votre ordinateur à notre atelier et suivez
                chaque étape de sa réparation depuis votre espace client.
              </p>

              <div class="tr-hero-actions">
                <a href="connexion.php" class="tr-button tr-button-primary">
                  Suivre ma réparation
                  <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>

                <a href="#services" class="tr-button tr-button-outline">
                  Découvrir nos services
                </a>
              </div>

            </div>
          </div>

          <div class="col-lg-6">
            <div class="tr-hero-photo">
              <img
                src="../../assets/images/reparation-ordinateur.png"
                alt="Un professionnel répare les composants d’un ordinateur portable"
                width="900"
                height="650"
              >

              <p>Diagnostic · Devis · Réparation</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section id="services" class="tr-section tr-services" aria-labelledby="titre-services">
      <div class="container">

        <div class="tr-section-heading">
          <p class="tr-eyebrow">Services</p>
          <h2 id="titre-services">Des solutions pour votre informatique.</h2>
        </div>

        <div class="row g-3 g-lg-4">

          <div class="col-md-4">
            <article class="tr-service-card">
              <i class="bi bi-search" aria-hidden="true"></i>
              <h3>Diagnostic</h3>
              <p>Identifiez l’origine de la panne.</p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="tr-service-card">
              <i class="bi bi-tools" aria-hidden="true"></i>
              <h3>Réparation matérielle</h3>
              <p>Remplacement et remise en état des composants.</p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="tr-service-card">
              <i class="bi bi-laptop" aria-hidden="true"></i>
              <h3>Installation & système</h3>
              <p>Réinstallation et configuration de votre ordinateur.</p>
            </article>
          </div>

        </div>
      </div>
    </section>

    <section id="apropos" class="tr-section tr-about" aria-labelledby="titre-apropos">
      <div class="container">

        <p class="tr-eyebrow">À propos</p>

        <div class="row align-items-center g-4 g-xl-5">

          <div class="col-lg-6">
            <div class="tr-about-photo">
              <img
                src="../../assets/images/atelier-techrelais.png"
                alt="Un professionnel vous accueille dans l’atelier TechRelais"
                width="900"
                height="600"
                loading="lazy"
              >
            </div>
          </div>

          <div class="col-lg-6">
            <h2 id="titre-apropos" class="tr-section-title">
              Un atelier proche de vous,<br>
              un suivi clair.
            </h2>

            <p class="tr-about-description">
              TechRelais vous accompagne du dépôt à la restitution
              de votre appareil. Consultez le diagnostic, donnez votre
              accord sur le devis et retrouvez l’avancement
              de l’intervention en ligne.
            </p>

            <ul class="tr-about-benefits">
              <li><i class="bi bi-check-lg" aria-hidden="true"></i> Devis avant intervention</li>
              <li><i class="bi bi-check-lg" aria-hidden="true"></i> Suivi accessible en ligne</li>
              <li><i class="bi bi-check-lg" aria-hidden="true"></i> Accompagnement à l’atelier</li>
            </ul>
          </div>

        </div>
      </div>
    </section>

    <section class="tr-section tr-process" aria-labelledby="titre-etapes">
      <div class="container">

        <div class="tr-section-heading">
          <h2 id="titre-etapes">Votre réparation, étape par étape.</h2>
        </div>

        <div class="row g-4">

          <div class="col-sm-6 col-lg-3">
            <article class="tr-process-step">
              <span class="tr-step-number" aria-hidden="true">01</span>
              <h3>Déposez votre appareil</h3>
              <p>Confiez-nous votre ordinateur à l’atelier.</p>
            </article>
          </div>

          <div class="col-sm-6 col-lg-3">
            <article class="tr-process-step">
              <span class="tr-step-number" aria-hidden="true">02</span>
              <h3>Consultez votre devis</h3>
              <p>Découvrez le diagnostic et acceptez ou refusez le devis.</p>
            </article>
          </div>

          <div class="col-sm-6 col-lg-3">
            <article class="tr-process-step">
              <span class="tr-step-number" aria-hidden="true">03</span>
              <h3>Suivez la réparation</h3>
              <p>Consultez l’avancement de l’intervention depuis votre espace client.</p>
            </article>
          </div>

          <div class="col-sm-6 col-lg-3">
            <article class="tr-process-step">
              <span class="tr-step-number" aria-hidden="true">04</span>
              <h3>Récupérez votre appareil</h3>
              <p>Venez retirer votre appareil lorsqu’il est prêt à être récupéré.</p>
            </article>
          </div>

        </div>
      </div>
    </section>

    <section id="contact" class="tr-contact-section" aria-labelledby="titre-contact">
      <div class="container">

        <div class="tr-contact-panel">
          <h2 id="titre-contact">Passez nous voir à l’atelier.</h2>

          <div class="row g-4">

            <div class="col-lg-6">
              <ul class="tr-contact-list">
                <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> <span>Z.I. de Kaweni, 97600 Mamoudzou, Mayotte</span></li>
                <li><i class="bi bi-telephone-fill" aria-hidden="true"></i> <span>02 69 61 23 45</span></li>
                <li><i class="bi bi-envelope" aria-hidden="true"></i> <span>contact@techrelais.example</span></li>
              </ul>
            </div>

            <div class="col-lg-6">
              <div class="tr-opening-hours">
                <i class="bi bi-calendar-week" aria-hidden="true"></i>

                <div>
                  <h3>Horaires</h3>

                  <dl>
                    <div><dt>Lundi – Vendredi :</dt><dd>09h – 12h / 14h – 18h</dd></div>
                    <div><dt>Samedi :</dt><dd>09h – 12h</dd></div>
                    <div><dt>Dimanche :</dt><dd>Fermé</dd></div>
                  </dl>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

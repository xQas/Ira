<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>

    <title>Iryna Romanów - kursy</title>
</head>

<body class="page-courses">
<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>

    <section class="section courses-hero d-flex align-items-center justify-content-end" data-bg="dark" id="courses-hero">
        <div class="container courses-container">
            <h2 class="mb-3">Kursy</h2>
            <p class="courses-lead">
                Prowadzę zajęcia indywidualne gdzie zależnie od celu moi 
                podopieczni rozwijają swoją kreatywność, warsztat oraz wiedzę.
                Znajduję unikatowe, indywidualne podejście dla każdego podopiecznego.
            </p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="contact.php?subject=Kursy" class="btn btn-light">Zapytaj o kurs</a>
            </div>
        </div>
    </section>
<!--
    <section class="section-offer text-center" data-bg="light" id="courses-list">
        <h2 class="mb-4">Propozycje</h2>
        <div class="row">
            <div class="col-md-4 portfolio-item">
                <div class="card">
                    <img src="./pictures/karuzelaGOLD.JPG" class="card-img-top" alt="Kurs indywidualny">
                    <div class="overlay"></div>
                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Kurs indywidualny</h5>
                        <div class="text-center mb-2">
                            <a class="btn btn-outline-light" href="contact.php?subject=Kursy">Zapytaj</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 portfolio-item">
                <div class="card">
                    <img src="./pictures/karuzelaCHILD.JPG" class="card-img-top" alt="Przygotowanie do ASP">
                    <div class="overlay"></div>
                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Przygotowanie do ASP</h5>
                        <div class="text-center mb-2">
                            <a class="btn btn-outline-light" href="contact.php?subject=Kursy">Zapytaj</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 portfolio-item">
                <div class="card">
                    <img src="./pictures/karuzelaWOMAN.JPG" class="card-img-top" alt="Warsztaty tematyczne">
                    <div class="overlay"></div>
                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Warsztaty tematyczne</h5>
                        <div class="text-center mb-2">
                            <a class="btn btn-outline-light" href="contact.php?subject=Kursy">Zapytaj</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
-->
    <section class="container-fluid py-5 courses-gallery" data-bg="light" id="courses-gallery">
        <h2 class="text-center mb-4">Zdjęcia z zajęć</h2>
        <div id="galleryGrid" class="gallery-grid"></div>
    </section>

    <?php require_once 'elements/short_footer.php'; ?>
</div>

<script src="scripts/courses-gallery.js">></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/navbar-theme.js"></script>
<?php include_once 'elements/simple_modal.php'; ?>
</body>
</html>


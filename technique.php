<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>

    <title>Iryna Romanów - więcej o technice</title>
</head>

<body class="page-technique">
<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>
    <section class="section technique-hero d-flex align-items-center justify-content-end" data-bg="dark" id="technique-hero">
        <div class="container technique-container">
            <h2 id="techniqueTitle" class="mb-3">Technika: dry-brush</h2>
            <p id="techniqueLead" class="technique-lead">
                Opis techniki.
            </p>

            <div class="d-flex flex-wrap gap-2 mt-4 technique-actions">
                <a href="offer.php" class="btn btn-outline-light">Wróć do oferty</a>
                <a href="gallery.php" class="btn btn-light">Zobacz całą galerię</a>
                <a href="contact.php?subject=Kursy" class="btn btn-outline-light">Kontakt</a>
            </div>
        </div>
    </section>

    <section class="container-fluid py-5 technique-gallery" data-bg="light" id="technique-gallery">
        <h2 class="text-center mb-4">Przykładowe prace w tej technice</h2>
        <div id="galleryGrid" class="gallery-grid"></div>
    </section>

    <?php include_once 'elements/modal.php'; ?>
    <?php require_once 'elements/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/technique-gallery.js"></script>
<script src="scripts/navbar-theme.js"></script>
</body>
</html>
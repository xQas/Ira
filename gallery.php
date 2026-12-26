<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>

    <title>Iryna Romanów - galeria</title>
</head>

<body class="page-gallery">
<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>

    <!--<section id="noCarousel" data-bg="light"></section>-->

    <!-- Sekcja Galeria py-4-->
    <section class="container-fluid" data-bg="light" id="galeria">
        <h2 class="text-center">Galeria</h2>
        <div id="galleryGrid" class="gallery-grid"></div>
    </section>

    <?php include_once 'elements/modal.php'; ?>
    <?php require_once 'elements/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/gallery.js"></script>
<script src="scripts/navbar-theme.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>

    <title>Iryna Romanów</title>
</head>

<body>

<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>
    <?php require_once 'elements/carousel.php'; ?>


    <!-- Sekcja O mnie -->
    <section class="section d-flex row" data-bg="light" data-smallbg="dark"> 
        <!-- ZDJĘCIE -->
        <div class="img-col col-md-6 d-flex align-items-start justify-content-center justify-content-md-start">
        <img src="./pictures/ho1.jpeg" class="img-view img-fluid rounded" alt="Jan Kowalski" loading="lazy">
        </div>
        <!-- TEKST -->            
        <div class="text-col col-md-5 d-flex flex-column justify-content-center">
            <div class="mx-3">
                <h2 class="pb-5">
                    "Jestem artystką, która wierzy 
                    <br>w znaczenie tradycji, ciągłości 
                    <br>i dziedzictwa kulturowego" 

                </h2>
            </div>
            <!-- PRZYCISK "WIĘCEJ" -->
            <div class="d-flex align-items-end justify-content-center justify-content-md-end">
                <a href="aboutme.php" class="btn btn-dark">więcej o artystce &rarr;</a>
            </div>
        </div>
    </section>
    

    <!-- Sekcja Nie masz pomysłu na prezent 
    <section class="section d-flex flex-row-reverse row" data-bg="light" data-smallbg="dark">
        <div class="img-col col-md-6 d-flex align-items-start justify-content-center">
        <img src="./pictures/woman.JPG" class="img-fluid rounded img-view" alt="Jan Kowalski" loading="lazy">
        </div>

        <div class="text-col col-md-5 d-flex flex-column justify-content-between">
            <div class="mx-3">
                <h2 class="pb-1">Obraz, który ma znaczenie</h2>
                <p>
                    Tworzę obrazy na zamówienie dla osób, które szukają czegoś więcej niż dekoracji.
                    <br><br>
                    Portret, sylwetka, a może scena inspirowana wspomnieniem — każda praca powstaje w oparciu <br>o emocję, którą chcesz zatrzymać.
                    <br><br>
                    To nie jest szybka ilustracja — to dopracowane malarstwo oparte na solidnym warsztacie i uważności na detal.
                </p>
            </div>

            <div class="d-flex align-items-end justify-content-center justify-content-md-start">
                <button type="button" class="btn btn-dark">Zamów swój obraz</button>
            </div>
        </div>
    </section>
    -->

    <?php require_once 'elements/short_offer.php'; ?>   
    <?php require_once 'elements/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/sale-row.js"></script>
<script src="scripts/navbar-theme.js"></script>
</body>
</html>
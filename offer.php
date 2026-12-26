<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>

    <title>Iryna Romanów - oferta</title>
</head>
<body class="page-offer">

<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>
    
    <!-- Sekcja Oferta -->
    <section class="section-offer text-center" data-bg="light" data-smallbg="light">
        <h2>Oferta</h2>
        <div class="row">
        
            <div class="col-md-6 portfolio-item">
                <div class="card">
                    <img src="./pictures/hat.JPG" class="card-img-top" alt="Project 1">
                    <div class="overlay"></div>
                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Portret w technice dry-brush</h5>
                        <div class="text-center mb-2">
                            <a href="technique.php?tech=dry-brush" class="btn btn-outline-light mx-3">Więcej</a>
                            <button class="btn btn-light mx-3 order-btn" data-subject="Zamówienie - portret dry-brush">Zamów</button>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="col-md-6 portfolio-item">
                <div class="card">
                    <img src="./pictures/gold.JPG" class="card-img-top" alt="Project 1">
                    <div class="overlay"></div>

                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Portret olejny</h5>
                        <div class="text-center mb-2">
                            <a href="technique.php?tech=oil" class="btn btn-outline-light mx-3">Więcej</a>
                            <button class="btn btn-light mx-3 order-btn" data-subject="Zamówienie - portret olejny">Zamów</button>
                        </div>
                    </div>

                </div>
            </div>
        
        </div>
        <div class="row">
        
        <div class="col-md-6 portfolio-item">
                <div class="card">
                    <img src="./pictures/child.JPG" class="card-img-top" alt="Project 1">
                    <div class="overlay"></div>
                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Kopia obrazu</h5>
                        <div class="text-center mb-2">
                            <a href="technique.php?tech=copy" class="btn btn-outline-light mx-3">Więcej</a>
                            <button class="btn btn-light mx-3 order-btn" data-subject="Zamówienie - kopia obrazu">Zamów</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 portfolio-item">
                <div class="card">
                    <img src="./pictures/gold.JPG" class="card-img-top" alt="Project 1">
                    <div class="overlay"></div>

                    <div class="card-img-overlay d-flex flex-column justify-content-between">
                        <h5 class="card-title text-white text-center mt-auto mb-auto">Obraz ze zdjęcia</h5>
                        <div class="text-center mb-2">
                            <a href="technique.php?tech=photo" class="btn btn-outline-light mx-3">Więcej</a>
                            <button class="btn btn-light mx-3 order-btn" data-subject="Zamówienie - obraz ze zdjęcia">Zamów</button>
                        </div>
                    </div>

                </div>
            </div>

    
        </div>
    </section>

    <?php require_once 'elements/footer.php'; ?>

</div>

<script src="scripts/orderButton.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/navbar-theme.js"></script>
</body>
</html>
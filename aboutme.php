<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>

    <title>Iryna Romanów - o mnie</title>
</head>

<body>

<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>

    <!-- Sekcja O mnie -->
    <section class="section d-flex row" data-bg="light" data-smallbg="dark"> 
        <!-- ZDJĘCIE -->
        <div class="img-col add-margin-bottom col-md-6 d-flex align-items-start justify-content-center justify-content-md-start">
        <img src="./pictures/am1.jpeg" class="img-view rounded" alt="Jan Kowalski" loading="lazy">
        </div>
        <!-- TEKST -->            
        <div class="text-col col-md-5 d-flex flex-column justify-content-between">
            <div class="mx-3">
                <!-- <h2 class="pb-1">"Najpiękniejsze obrazy to te które mają dla Nas głębokie znaczenie"</h2> -->
                <p>
                   <b>IRYNA ROMANOW</b> (25.09.2000) jest malarką
                   tradycyjnego malarstwa pochodzącą z Ukrainy, której 
                   twórczość wyróżnia się precyzją, głębokim wyczuciem 
                   formy oraz wiernością klasycznym zasadom 
                   akademizmu. Swoją edukację artystyczną rozpoczęła już 
                   w wieku 8 lat w specjalistycznej szkole malarskiej dla 
                   dzieci, kontynuując naukę w szkole rysunku i malarstwa 
                   akademickiego w Krzemieńczuku, gdzie w wieku 14 lat 
                   uzyskała dyplom z wyróżnieniem. W tym samym czasie 
                   rozwijała swoje umiejętności pod okiem profesora 
                   związanego z akademickim nurtem nauczania, 
                   pobierając prywatne lekcje malarstwa olejnego oparte 
                   na klasycznych standardach europejskich.
                </p>
            </div>
            <!-- PRZYCISK "WIĘCEJ" -->
            <div class="d-flex align-items-end justify-content-center justify-content-md-end">
                <h1>&darr;</h1>    
                <!--<button type="button" class="btn btn-dark">Herbata?</button>  --> 
            </div>
        </div>
    </section>
    

    <!-- Sekcja Nie masz pomysłu na prezent -->
    <section class="section d-flex flex-row-reverse row" data-bg="light" data-smallbg="dark">
        <div class="img-col col-md-6 d-flex align-items-start justify-content-center">
        <img src="./pictures/am2.jpeg" class="rounded img-view" alt="Jan Kowalski" loading="lazy">
        </div>

        <div class="text-col col-md-5 d-flex flex-column justify-content-between">
            <div class="mx-3">
                <!-- <h2 class="pb-1">Wykształcenie / wystawy</h2> -->
                <p>Już jako nastolatka aktywnie uczestniczyła w życiu 
                    artystycznym — w wieku 16 lat uczęszczała na zajęcia z 
                    malarstwa i rysunku na Uniwersytecie Narodowym im. 
                    Mychajła Ostrogradskiego w Krzemieńczuku (wydział Design), 
                    gdzie z czasem prowadziła również zajęcia dla 
                    młodszych studentów. Swoje pierwsze zamówienie 
                    artystyczne zrealizowała w wieku 15 lat, rozpoczynając 
                    tym samym profesjonalną działalność twórczą.
                    <br><br>
                    W 2018 roku rozpoczęła studia malarskie na Wydziale 
                    Sztuki w Częstochowie, a w 2020 roku kontynuowała 
                    rozwój artystyczny na Malcie, gdzie przez rok tworzyła 
                    pejzaże i portrety inspirowane lokalnym otoczeniem. Od 
                    2020 roku jest aktywną członkinią Związku Artystów 
                    Plastyków w Opolu (sztuka użytkowa), uczestnicząc w 
                    życiu artystycznym regionu.
                </p>
            </div>

            <div class="d-flex align-items-end justify-content-center justify-content-md-start">
                <h1>&darr;</h1>       
                <!-- <button type="button" class="btn btn-dark">Najbliższa wystawa</button> -->
            </div>
        </div>
    </section>

    <!-- Sekcja O mnie -->
    <section class="section d-flex row" data-bg="light" data-smallbg="dark"> 
        <!-- ZDJĘCIE -->
        <div class="img-col col-md-6 d-flex align-items-start justify-content-center justify-content-md-start">
        <img src="./pictures/am3.jpeg" class="img-view rounded" alt="Jan Kowalski" loading="lazy">
        </div>
        <!-- TEKST -->            
        <div class="text-col col-md-5 d-flex flex-column justify-content-between">
            <div class="mx-3">
                <!-- <h2 class="pb-1">"Najpiękniejsze obrazy to te które mają dla Nas głębokie znaczenie"</h2> -->
                <p>
                    Obecnie Iryna tworzy obrazy na zamówienie, wystawia 
                    swoje prace w Galerii BONK w Opolu oraz prowadzi 
                    zajęcia z malarstwa, rysunku i rzeźby dla dzieci i 
                    dorosłych, przygotowując również kandydatów do 
                    egzaminów wstępnych na uczelnie artystyczne i licea 
                    plastyczne.
                    <br><br>
                    Fundamentem jej twórczości są tradycja, znajomość 
                    anatomii, technologii malarstwa oraz zasad kompozycji 
                    i akademizmu. Posiada bogate doświadczenie w 
                    kopiowaniu dzieł dawnych mistrzów, co stanowi istotny 
                    element jej warsztatu. W autorskich pracach eksploruje 
                    motywy kobiecości, melancholii i tajemnicy, tworząc 
                    obrazy o subtelnej, introspektywnej narracji 
                    i ponadczasowym charakterze.
                </p>
            </div>
            <!-- miejsce na PRZYCISK -->
            <div class="d-flex align-items-end justify-content-center justify-content-md-end">   
            </div>
        </div>
    </section>

    <?php require_once 'elements/short_offer.php'; ?>
    <?php require_once 'elements/footer.php'; ?>
</div>
<script src="scripts/orderButton.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/sale-row.js"></script>
<script src="scripts/navbar-theme.js"></script>
</body>
</html>
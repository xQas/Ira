<!-- navbar.php -->
<nav class="navbar navbar-expand-lg navbar-transparent fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <a class="navbar-brand d-none d-md-block" href="index.php">Iryna Romanów</a>
        </div>

        <div class="logo-container d-flex align-items-center">
            <a href="index.php">
                <img src="./logo/Logo_OG.png" alt="Logo" class="img-fluid logo">
            </a>
        </div>

        <div class="collapse navbar-collapse d-none d-lg-flex justify-content-center">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="aboutme.php">O mnie</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Galeria</a></li>
                <li class="nav-item"><a class="nav-link" href="courses.php">Kursy</a></li>
                <li class="nav-item"><a class="nav-link" href="offer.php">Oferta</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Kontakt</a></li>
            </ul>
        </div>

        <button id="hamburger" class="hamburger hamburger-white hamburger--spin d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">
            <span class="hamburger-box">
                <span class="hamburger-inner"></span>
            </span>
        </button>
    </div>
</nav>

<div class="offcanvas offcanvas-top custom-offcanvas" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTopLabel" style="height: 100vh;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasTopLabel">
            <a href="index.php" class="text-decoration-none text-dark">Iryna Romanów</a>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body justify-content-center">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="aboutme.php">O mnie</a></li>
            <li class="nav-item"><a class="nav-link" href="gallery.php">Galeria</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Kursy</a></li>
            <li class="nav-item"><a class="nav-link" href="offer.php">Oferta</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php">Kontakt</a></li>
        </ul>
    </div>
</div>

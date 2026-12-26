<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include_once 'elements/favicon.php'; ?>
    <?php require_once 'elements/head-styles.php'; ?>
    
    <title>Iryna Romanów - kontakt</title>
</head>

<body class="page-contact">

<div class="scroll-container">
    <?php require_once 'elements/navbar.php'; ?>

<!-- SEKCJA KONTAKT -->
<section class="section d-flex row" data-bg="light" id="kontakt">
  <!-- LEWA KOLUMNA: DANE KONTAKTOWE (zajmuje miejsce zdjęcia) -->
  <div class="img-col col-md-6 d-flex flex-column justify-content-start align-items-start">
      <div class="mx-3 mt-2">
          <h2 class="pb-1">Kontakt</h2>
          <p>Masz pytanie, chcesz zamówić obraz lub zapytać o współpracę? Skorzystaj z formularza lub skontaktuj się bezpośrednio:</p>

          <div class="mt-4 contact-details">
              <p class="mb-1"><a href="tel:+48787961811" class="text-dark text-decoration-none">+48 787 961 811</a></p>
              <p><a href="mailto:ir.romanow@gmail.com" class="text-dark text-decoration-none">irynaromanow.art@gmail.com</a></p>
          </div>
      </div>
  </div>

  <!-- PRAWA KOLUMNA: FORMULARZ KONTAKTOWY -->
  <div class="text-col col-md-6 d-flex flex-column justify-content-center">
      <div class="mx-3 w-100">
                    <form id="contact-form" action="#" method="post" class="contact-form h-100" data-endpoint="scripts/send_mail.php">
                            <div class="form-body">
                                <!-- message container inserted by JS: success / error alerts will appear here -->
                                <div id="form-message-container" aria-live="polite"></div>
                                <!-- honeypot (ukryte pole przeciw botom) -->
                                <div style="position:absolute; left:-10000px; top:auto; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                                    <label>Jeśli jesteś człowiekiem, pozostaw to pole puste
                                        <input type="text" name="hp" tabindex="-1" autocomplete="off">
                                    </label>
                                </div>
                                <div class="mb-3">
                    <label for="name" class="form-label">Imię i nazwisko</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adres e-mail</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Temat</label>
                    <select id="subject" name="subject" class="form-select">
                        <option value="" selected disabled>Wybierz temat</option>
                        <option value="Zapytanie o obraz">Zapytanie o obraz</option>
                        <option value="Zamówienie - portret dry-brush">Zamówienie - portret dry-brush</option>
                        <option value="Zamówienie - portret olejny">Zamówienie - portret olejny</option>
                        <option value="Zamówienie - kopia obrazu">Zamówienie - kopia obrazu</option>
                        <option value="Zamówienie - obraz ze zdjęcia">Zamówienie - obraz ze zdjęcia</option>
                        <option value="Kursy">Kursy</option>
                        <option value="Współpraca">Współpraca</option>
                        <option value="Inne">Inne</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Wiadomość</label>
                    <textarea id="message" name="message" class="form-control" required></textarea>
                </div>
              </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-dark w-100" id="contact-submit">Wyślij wiadomość</button>
                            </div>
          </form>
      </div>
  </div>
</section>

<script src="scripts/redirect.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts/contact-form.js"></script>
</div>

</body>
</html>
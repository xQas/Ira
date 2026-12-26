<div class="modal fade" id="imageModal" tabindex="-1">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content bg-dark">
      
      <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Zamknij"></button>

      <div class="modal-body d-flex flex-column justify-content-center align-items-center position-relative">

        <!-- strzałka lewo -->
        <button id="prevBtn" class="btn btn-dark position-absolute start-0 m-5">
          <h1>&larr;</h1>
        </button>

        <!-- obraz -->
        <img id="modalImage" class="img-fluid mb-3" style="max-height: 90vh;">

        <!-- opis -->
        <p id="modalDescription" class="text-white text-center px-3"></p>

        <!-- strzałka prawo -->
        <button id="nextBtn" class="btn btn-dark position-absolute end-0 m-5">
          <h1>&rarr;</h1>
        </button>

      </div>
    </div>
  </div>
</div>
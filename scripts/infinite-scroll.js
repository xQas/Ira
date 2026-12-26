document.addEventListener("DOMContentLoaded", function () {
    const row = document.querySelector(".sale-row");
    const cards = document.querySelectorAll(".sale-card");
    const nextBtn = document.querySelector(".sale-control-next");
    const prevBtn = document.querySelector(".sale-control-prev");
    
    let currentIndex = 0;
    const totalCards = cards.length;
    const intervalTime = 4000; // 4 sekundy

    function updateSlide() {
        // Pobieramy aktualną szerokość jednej karty
        const cardWidth = cards[0].offsetWidth;
        
        // Zapobiegamy wyjechaniu poza ostatnią kartę
        const isMobile = window.innerWidth <= 768;
        const visibleCards = isMobile ? 1 : 3;
        const maxIndex = totalCards - visibleCards;
    
        if (currentIndex > maxIndex) currentIndex = 0;
        if (currentIndex < 0) currentIndex = maxIndex;
    
        // Przesuwamy o dokładną liczbę pikseli szerokości karty
        const moveDistance = currentIndex * cardWidth;
        row.style.transform = `translateX(-${moveDistance}px)`;
    }

    function nextSlide() {
        currentIndex++;
        updateSlide();
    }

    function prevSlide() {
        currentIndex--;
        updateSlide();
    }

    // Auto-przesuwanie
    let autoSwap = setInterval(nextSlide, intervalTime);

    // Obsługa przycisków
    nextBtn.addEventListener("click", () => {
        clearInterval(autoSwap); // Zatrzymaj auto, gdy użytkownik klika
        nextSlide();
        autoSwap = setInterval(nextSlide, intervalTime);
    });

    prevBtn.addEventListener("click", () => {
        clearInterval(autoSwap);
        prevSlide();
        autoSwap = setInterval(nextSlide, intervalTime);
    });
});
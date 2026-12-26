document.addEventListener("DOMContentLoaded", function () {
  const containers = document.querySelectorAll(".sale-container");
  if (!containers.length) return;

  const DESKTOP_BREAKPOINT = 768;
  const SCROLL_SPEED = 0.5; // Prędkość: im mniejsza liczba, tym wolniej (np. 0.5px na klatkę)

  function isDesktop() {
    return window.innerWidth >= DESKTOP_BREAKPOINT;
  }

  containers.forEach((wrap) => {
    const row = wrap.querySelector(".sale-row");
    const prev = wrap.querySelector(".sale-control-prev");
    const next = wrap.querySelector(".sale-control-next");
    if (!row || !prev || !next) return;

    let originalWidth = 0;
    let animationId = null;
    let clonedNodes = [];
    let currentScroll = 0; // Przechowujemy precyzyjną wartość (float)

    function cloneForInfinite() {
      if (clonedNodes.length > 0 || !isDesktop()) return;
      const cards = Array.from(row.querySelectorAll(".sale-card"));
      if (!cards.length) return;
      
      originalWidth = row.scrollWidth;
      cards.forEach((card) => {
        const clone = card.cloneNode(true);
        row.appendChild(clone);
        clonedNodes.push(clone);
      });
      currentScroll = row.scrollLeft;
    }

    function unclone() {
      if (clonedNodes.length === 0) return;
      clonedNodes.forEach((node) => node.remove());
      clonedNodes = [];
      originalWidth = 0;
      row.scrollLeft = 0;
    }

    // GŁÓWNA FUNKCJA ANIMACJI
    function step() {
      if (!isDesktop() || clonedNodes.length === 0) {
        cancelAnimationFrame(animationId);
        return;
      }

      currentScroll += SCROLL_SPEED;

      // Reset zapętlenia
      if (currentScroll >= originalWidth) {
        currentScroll -= originalWidth;
      }

      row.scrollLeft = currentScroll;
      animationId = requestAnimationFrame(step);
    }

    function startAutoScroll() {
      if (!animationId && isDesktop()) {
        animationId = requestAnimationFrame(step);
      }
    }

    function stopAutoScroll() {
      cancelAnimationFrame(animationId);
      animationId = null;
    }

    // Obsługa przycisków (zachowujemy skokowe przewijanie na klik)
    const getStepSize = () => Math.min(row.clientWidth * 0.9, 420);

    prev.addEventListener("click", () => {
      stopAutoScroll();
      row.scrollBy({ left: -getStepSize(), behavior: "smooth" });
      // Po chwili wznawiamy auto-scroll, synchronizując currentScroll
      setTimeout(() => {
        currentScroll = row.scrollLeft;
        startAutoScroll();
      }, 500);
    });

    next.addEventListener("click", () => {
      stopAutoScroll();
      row.scrollBy({ left: getStepSize(), behavior: "smooth" });
      setTimeout(() => {
        currentScroll = row.scrollLeft;
        startAutoScroll();
      }, 500);
    });

    // Zatrzymaj po najechaniu myszą (opcjonalne, ale pro-user)
    row.addEventListener("mouseenter", stopAutoScroll);
    row.addEventListener("mouseleave", startAutoScroll);

    window.addEventListener("resize", () => {
      if (!isDesktop()) {
        stopAutoScroll();
        unclone();
      } else if (clonedNodes.length === 0) {
        cloneForInfinite();
        startAutoScroll();
      }
    });

    if (isDesktop()) {
      cloneForInfinite();
      startAutoScroll();
    }
  });
});
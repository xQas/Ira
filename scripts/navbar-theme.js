document.addEventListener("DOMContentLoaded", function () {
  const body = document.body;
  const navbar = document.querySelector(".navbar");
  const logo = document.querySelector(".logo");
  // Zmieniamy selektor na ID, zgodnie z Twoim HTML
  const hamburger = document.querySelector("#hamburger"); 

  const scrollContainer = document.querySelector(".scroll-container") || window;
  const sections = document.querySelectorAll("section");

  /* ======================
      Helpers
  ====================== */

  function setNavbarDark() {
    navbar.classList.remove("navbar-transparent");
    navbar.classList.add("navbar-scrolled");
    
    // Zmiana hamburgera na czarny
    if (hamburger) {
      hamburger.classList.remove("hamburger-white");
      hamburger.classList.add("hamburger-black");
    }
    
    if (logo) logo.src = "./logo/Logo_OG.png";
  }

  function setNavbarLight() {
    navbar.classList.add("navbar-transparent");
    navbar.classList.remove("navbar-scrolled");
    
    // Zmiana hamburgera na biały
    if (hamburger) {
      hamburger.classList.add("hamburger-white");
      hamburger.classList.remove("hamburger-black");
    }
    
    if (logo) logo.src = "./logo/Logo_OG_white.png";
  }

  function applyNavbarBySection(section) {
    if (!section) return;

    const isMobile = window.innerWidth <= 768;
    const bg = section.dataset.bg;
    const smallBg = section.dataset.smallbg;

    // Decyzja: czytamy smallbg na mobile, jeśli istnieje
    const activeBgMode = (isMobile && smallBg) ? smallBg : bg;

    if (activeBgMode === "light") {
      setNavbarDark();
    } else {
      setNavbarLight();
    }
  }

  /* ======================
      Logika śledzenia sekcji
  ====================== */

  function updateNavbarOnScrollPosition() {
    let currentSection = sections[0];
    const viewportHeight = window.innerHeight;

    sections.forEach((section) => {
      const rect = section.getBoundingClientRect();
      // Sprawdzamy, która sekcja jest w połowie ekranu
      if (rect.top <= viewportHeight / 2 && rect.bottom >= viewportHeight / 2) {
        currentSection = section;
      }
    });

    applyNavbarBySection(currentSection);
  }

  let rafId = null;
  function onScroll() {
    if (rafId) return;
    rafId = requestAnimationFrame(() => {
      rafId = null;
      updateNavbarOnScrollPosition();
    });
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          applyNavbarBySection(entry.target);
        }
      });
    },
    {
      root: scrollContainer === window ? null : scrollContainer,
      threshold: 0.6,
    }
  );

  sections.forEach((section) => observer.observe(section));

  /* ======================
      Zdarzenia
  ====================== */

  scrollContainer.addEventListener("scroll", onScroll, { passive: true });

  window.addEventListener("resize", () => {
    updateNavbarOnScrollPosition();
  });

  /* ======================
      Stan początkowy
  ====================== */

  if (body.classList.contains("page-gallery")) {
    setNavbarDark();
  } else {
    updateNavbarOnScrollPosition();
  }
});
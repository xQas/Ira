document.addEventListener("DOMContentLoaded", async function () {
  const container = document.getElementById("galleryGrid");
  if (!container) return;

  const params = new URLSearchParams(window.location.search);
  const techParam = (params.get("tech") || "dry-brush").toLowerCase().trim();

  const heroBG = document.getElementById("technique-hero");
  const titleEl = document.getElementById("techniqueTitle");
  const leadEl = document.getElementById("techniqueLead");

  const TECH_CONFIG = {
    "copy": {
      title: "Kopia istniejącego obrazu",
      keywords: ["copy", "kopia", "reprodukcja"],
      lead:
        "Wykonuję staranne kopie znanych dzieł, odwzorowując je tą samą techniką "+
        "którą zostały wykonane. To sposób na posiadanie ulubionego obrazu znanego "+
        "artysty w swojej przestrzeni.",
      bg: "./pictures/child.JPG"
    },
    "dry-brush": {
      title: "Dry-brush",
      keywords: ["dry-brush", "dry brush", "drybrush", "suchy pędzel", "suchy pedzel"],
      lead:
        "Technika suchego pędzla polega na nakładaniu minimalnej ilości farby, co "+
        "pozwala uzyskać wyrazistą fakturę i subtelne przejścia tonalne. Efekt jest "+
        "lekki, szkicowy, a jednocześnie bardzo charakterystyczny i pełen detalu.",
      bg: "./pictures/child.JPG"
    },
    "oil": {
      title: "Malarstwo olejne",
      keywords: ["olej", "olejny", "oil"],
      lead:
        "Malarstwo olejne daje wyjątkową głębię koloru i możliwość pracy warstwami."+
        "Pozwala uzyskać bogate, trwałe efekty – od realistycznych detali po miękkie,"+ 
        "malarskie przejścia.",
      bg: "./pictures/gold.JPG"
    },
    "photo": {
      title: "Obraz malowany ze zdjęcia",
      keywords: ["zdjęcia", "photo", "photograph", "ze zdjęcia"],
      lead:
        "Tworzę obrazy na podstawie fotografii – przenosząc ważne chwile, miejsca i "+
        "wspomnienia na płótno. Dzięki temu ulubione momenty mogą stać się "+
        "wyjątkową dekoracją wnętrza, która każdego dnia przywołuje emocje i historie.",
      bg: "./pictures/gold.JPG"
    },
  };

  const tech = TECH_CONFIG[techParam] || TECH_CONFIG["dry-brush"];
  if (titleEl) titleEl.textContent = tech.title;
  if (leadEl) leadEl.textContent = tech.lead;
  if (heroBG) heroBG.style.backgroundImage = `url('${tech.bg}')`;

  async function fetchData() {
    try {
      const res = await fetch("./data.json");
      if (!res.ok) throw new Error("Nie udało się wczytać data.json");
      return await res.json();
    } catch (e) {
      console.error("Błąd podczas wczytywania data.json:", e);
      return null;
    }
  }

  const data = await fetchData();
  if (!data || !data.paintings) return;

  const keywords = tech.keywords.map((k) => k.toLowerCase());
  const matchesTechnique = (p) => {
    const hay = `${p.technique || ""} ${p.description || ""}`.toLowerCase();
    return keywords.some((k) => hay.includes(k));
  };

  const items = data.paintings
    .filter((p) => p.category && p.category.toLowerCase() === "obrazy")
    .filter(matchesTechnique);

  if (items.length === 0) {
    container.innerHTML =
      '<p class="text-center text-muted">Brak prac dopasowanych do tej techniki — zobacz <a href="gallery.php" class="text-decoration-none">pełną galerię</a>.</p>';
    return;
  }

  items.forEach((p) => {
    const img = (p.image_url || "").replace("/workspaces/Ira/", "./");
    const title = p.title || "";
    const dimensions = p.dimensions || "";
    const description = p.description ? p.description.replace(/"/g, "&quot;") : "";

    const div = document.createElement("div");
    div.className = "gallery-item";
    div.innerHTML = `
      <img src="${img}" alt="${title}" loading="lazy"
        onclick="openModal('${img}', '${title}', '${dimensions}', '${description}')">
      <div class="overlay"><p>${""}</p></div>
    `;
    container.appendChild(div);
  });
});

function openModal(imageUrl, title, dimensions, description) {
  document.getElementById("modalImage").src = imageUrl;
  document.getElementById("modalTitle").innerText = title;
  document.getElementById("modalDimensions").innerText = dimensions;
  document.getElementById("modalDescription").innerText = description || "";

  const contactBtn = document.getElementById("contactButton");
  if (contactBtn) {
    contactBtn.onclick = function () {
      const msg = `Zapytanie dotyczące obrazu ${title} (${dimensions}),`;
      window.location.href = `contact.php?subject=${encodeURIComponent(
        "Zapytanie o obraz"
      )}&message=${encodeURIComponent(msg)}`;
    };
  }

  const modal = new bootstrap.Modal(document.getElementById("imageModal"));
  modal.show();
}


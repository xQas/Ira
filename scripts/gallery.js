document.addEventListener("DOMContentLoaded", async function() {
  const container = document.getElementById("galleryGrid");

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

  // Filtrujemy tylko obrazy z kategorii "Obrazy"
  const galleryItems = data.paintings.filter(
    (p) => p.category && p.category.toLowerCase() === "obrazy"
  );

  galleryItems.forEach((p) => {
    const img = p.image_url.replace("/workspaces/Ira/", "./");
    const title = p.title || "";
    const dimensions = p.dimensions || "";
    const description = p.description ? p.description.replace(/"/g, '&quot;') : "";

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

  // Przycisk kontaktu z przekazaniem danych
  const contactBtn = document.getElementById("contactButton");
  contactBtn.onclick = function() {
    const msg = `Zapytanie dotyczące obrazu ${title} (${dimensions}),`;
    window.location.href = `contact.php?subject=${encodeURIComponent("Zapytanie o obraz")}&message=${encodeURIComponent(msg)}`;
  };

  const modal = new bootstrap.Modal(document.getElementById("imageModal"));
  modal.show();
}


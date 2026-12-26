// ===== GLOBAL STATE =====
let currentIndex = 0;
let images = [];
let descriptions = [];
let modal;

document.addEventListener("DOMContentLoaded", () => {
  modal = new bootstrap.Modal(document.getElementById("imageModal"));
});

// ===== INIT =====
document.addEventListener("DOMContentLoaded", async function () {
  await loadGallery();
  initModalControls();
});

// ===== LOAD GALLERY =====
async function loadGallery() {
  const container = document.getElementById("galleryGrid");
  if (!container) return;

  const res = await fetch("./data.json");
  const data = await res.json();

  images = data["courses-gallery"].map(item =>
    item.image_url.replace("/workspaces/Ira/", "")
  );

  descriptions = data["courses-gallery"].map(item =>
    item.description || ""
  );

  images.forEach((img, index) => {
    const div = document.createElement("div");
    div.className = "gallery-item";

    div.innerHTML = `<img src="${img}" loading="lazy">`;

    div.querySelector("img").addEventListener("click", () => {
      openModal(index);
    });

    container.appendChild(div);
  });
}

// ===== MODAL =====
function openModal(index) {
  currentIndex = index;
  updateModal();
  modal.show();
}

function updateModal() {
  document.getElementById("modalImage").src = images[currentIndex];
  document.getElementById("modalDescription").innerText = "";//descriptions[currentIndex];
}

// ===== CONTROLS =====
function initModalControls() {
  document.getElementById("nextBtn").onclick = () => {
    currentIndex = (currentIndex + 1) % images.length;
    updateModal();
  };

  document.getElementById("prevBtn").onclick = () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateModal();
  };

  document.addEventListener("keydown", (e) => {
    if (e.key === "ArrowRight") {
      currentIndex = (currentIndex + 1) % images.length;
      updateModal();
    }
    if (e.key === "ArrowLeft") {
      currentIndex = (currentIndex - 1 + images.length) % images.length;
      updateModal();
    }
  });
}
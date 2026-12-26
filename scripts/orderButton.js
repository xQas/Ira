document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".order-btn").forEach(btn => {
    btn.addEventListener("click", function () {
      const subject = this.dataset.subject;
      window.location.href = `contact.php?subject=${encodeURIComponent(subject)}`;
    });
  });
});
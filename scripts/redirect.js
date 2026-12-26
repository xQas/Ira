document.addEventListener("DOMContentLoaded", function () {
  const url = new URL(window.location.href);
  const subject = url.searchParams.get("subject");
  const message = url.searchParams.get("message");

  if (subject) {
    const subjectSelect = document.getElementById("subject");
    subjectSelect.value = subject;
  }

  if (message) {
    const messageField = document.getElementById("message");
    messageField.value = message;
  }
});
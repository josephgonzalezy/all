const formStatus = document.getElementById("formStatus");

if (formStatus) {
  const params = new URLSearchParams(window.location.search);
  const status = params.get("status");

  if (status === "success") {
    formStatus.textContent = "Danke! Ihre Anfrage wurde gesendet. Wir melden uns bald.";
  }

  if (status === "error") {
    formStatus.textContent = "Leider gab es ein Problem. Bitte versuchen Sie es erneut.";
  }
}

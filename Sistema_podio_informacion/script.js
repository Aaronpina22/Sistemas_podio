// Ejemplo: animación simple al enviar formularios
document.addEventListener("DOMContentLoaded", () => {
  const forms = document.querySelectorAll("form");
  forms.forEach(form => {
    form.addEventListener("submit", () => {
      form.style.opacity = "0.6";
    });
  });
});



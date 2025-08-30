document.addEventListener('DOMContentLoaded', function() {
  M.AutoInit();
    var elems = document.querySelectorAll('.slider');
    var instances = M.Slider.init(elems);
  M.Carousel.init({
    fullWidth: true,
    indicators: true
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const slider = document.querySelector("#contenedor-slider");
  const mq = window.matchMedia("(max-width: 768px)");

  function actualizarClase(e) {
    if (e.matches) {
      // Móvil
      slider.classList.remove("container");
    } else {
      // Desktop
      slider.classList.add("container");
    }
  }
  // Ejecutar al cargar
  actualizarClase(mq);
  // Escuchar cambios en el media query
  mq.addEventListener("change", actualizarClase);
});
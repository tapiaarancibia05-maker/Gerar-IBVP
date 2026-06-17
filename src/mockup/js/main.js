/* Slider + dropdowns */
(function () {
  const slides = document.querySelectorAll(".hero__slide");
  if (slides.length > 1) {
    let idx = 0;
    const show = (i) => {
      slides.forEach((s, j) => s.classList.toggle("active", j === i));
    };
    document.querySelector(".hero__arrow--prev")?.addEventListener("click", () => {
      idx = (idx - 1 + slides.length) % slides.length;
      show(idx);
    });
    document.querySelector(".hero__arrow--next")?.addEventListener("click", () => {
      idx = (idx + 1) % slides.length;
      show(idx);
    });
    setInterval(() => {
      idx = (idx + 1) % slides.length;
      show(idx);
    }, 8000);
  }

  document.querySelectorAll(".has-dropdown > button").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.stopPropagation();
      const li = btn.parentElement;
      const open = li.classList.contains("open");
      document.querySelectorAll(".has-dropdown.open").forEach((el) => el.classList.remove("open"));
      if (!open) li.classList.add("open");
    });
  });

  document.addEventListener("click", () => {
    document.querySelectorAll(".has-dropdown.open").forEach((el) => el.classList.remove("open"));
  });

  document.querySelector(".contact-form")?.addEventListener("submit", (e) => {
    e.preventDefault();
    alert("Mockup local: el formulario no envía datos. En producción se conectará a email o backend.");
  });
})();

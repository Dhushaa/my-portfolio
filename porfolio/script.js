// Run when DOM is fully loaded
window.addEventListener("DOMContentLoaded", () => {
  const text = document.querySelector(".animated-text");
  if (text) {
    text.classList.add("show-text");
  }
});


// Scroll-based animations for sections
window.addEventListener("scroll", () => {
  const sections = document.querySelectorAll(".section");
  const triggerBottom = window.innerHeight * 0.85;

  sections.forEach(section => {
    const sectionTop = section.getBoundingClientRect().top;

    if (sectionTop < triggerBottom) {
      section.classList.add("visible");
    }
  });
  window.addEventListener("scroll", () => {
  const sections = document.querySelectorAll(".section");
  const triggerBottom = window.innerHeight * 0.85;

  sections.forEach(section => {
    const sectionTop = section.getBoundingClientRect().top;

    if (sectionTop < triggerBottom) {
      section.classList.add("visible");
    }
  });
});

});

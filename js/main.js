/* NAV ACTIVE ON SCROLL */
const navLinks = document.querySelectorAll(".nav-link");
const sections = document.querySelectorAll("section[id]");

window.addEventListener("scroll", () => {
  let current = "";

  sections.forEach((section) => {
    const sectionTop = section.offsetTop - 140;
    if (scrollY >= sectionTop) {
      current = section.getAttribute("id");
    }
  });

  navLinks.forEach((link) => {
    link.classList.remove("active");
    if (link.getAttribute("href") === `#${current}`) {
      link.classList.add("active");
    }
  });
});

/* FAQ TOGGLE */
document.querySelectorAll(".faq-question").forEach((item) => {
  item.addEventListener("click", () => {
    const parent = item.parentElement;
    const answer = parent.querySelector(".faq-answer");

    document.querySelectorAll(".faq-item").forEach((i) => {
      if (i !== parent) {
        i.classList.remove("active");
        i.querySelector(".faq-answer").style.maxHeight = null;
      }
    });

    parent.classList.toggle("active");
    answer.style.maxHeight = parent.classList.contains("active")
      ? answer.scrollHeight + "px"
      : null;
  });
});





document.addEventListener("DOMContentLoaded", function () {
  const links = document.querySelectorAll('a[href]');

  links.forEach(link => {
    const href = link.getAttribute("href");

    if (
      href &&
      !href.startsWith("#") &&
      !href.startsWith("mailto:") &&
      !href.startsWith("tel:") &&
      !link.hasAttribute("target")
    ) {
      link.addEventListener("click", function (e) {
        const destination = this.href;

        if (destination && destination !== window.location.href) {
          e.preventDefault();
          document.body.classList.add("fade-out");

          setTimeout(() => {
            window.location.href = destination;
          }, 400);
        }
      });
    }
  });
});
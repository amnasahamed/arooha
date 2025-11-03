document.addEventListener("DOMContentLoaded", () => {
    const toggles = document.querySelectorAll(".read-more-toggle");
  
    toggles.forEach(toggle => {
      toggle.addEventListener("click", function () {
        const container = this.closest(".testimonial-text");
        const shortText = container.querySelector(".short-text");
        const fullText = container.querySelector(".full-text");
  
        if (fullText.style.display === "none") {
          shortText.style.display = "none";
          fullText.style.display = "block";
          this.textContent = "Read Less";
        } else {
          shortText.style.display = "block";
          fullText.style.display = "none";
          this.textContent = "Read More";
        }
      });
    });
  });
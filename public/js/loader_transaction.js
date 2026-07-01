
  document.addEventListener("DOMContentLoaded", () => {
    const submitBtn = document.getElementById("transaction-button"); 
    const loader = document.querySelector(".loader");

    if (submitBtn && loader) {
      submitBtn.addEventListener("click", () => {
        // Show loader instantly
        loader.classList.remove("loader-hidden");
        loader.style.display = "flex";
      });
    }
  });

  // Hide loader when the new page is fully loaded
  window.addEventListener("load", () => {
    const loader = document.querySelector(".loader");
    if (loader) {
      loader.classList.add("loader-hidden");
      loader.addEventListener("transitionend", () => {
        loader.remove();
      });
    }
  });
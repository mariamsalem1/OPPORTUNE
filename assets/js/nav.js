(function () {
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.querySelector(".main-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  var search = document.getElementById("job-search");
  if (search) {
    search.addEventListener("input", function () {
      var q = search.value.toLowerCase().trim();
      document.querySelectorAll(".job-card").forEach(function (card) {
        var hay = (card.getAttribute("data-search") || card.textContent || "").toLowerCase();
        card.style.display = hay.indexOf(q) === -1 ? "none" : "";
      });
    });
  }
})();

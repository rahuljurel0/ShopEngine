document.getElementById("menuToggle").addEventListener("click", function () {
  document.getElementById("sidebar").classList.toggle("active");
  document.querySelector(".admin-main").classList.toggle("active");
});

// Sidebar dropdown functionality
document
  .querySelectorAll(".has-dropdown > a")
  .forEach(function (dropdownToggle) {
    dropdownToggle.addEventListener("click", function (e) {
      e.preventDefault();
      const dropdown = this.nextElementSibling;
      const icon = this.querySelector(".dropdown-icon");

      // Close other dropdowns
      document.querySelectorAll(".dropdown-menu").forEach(function (menu) {
        if (menu !== dropdown) {
          menu.classList.remove("show");
          menu.previousElementSibling
            .querySelector(".dropdown-icon")
            .classList.remove("fa-chevron-down");
          menu.previousElementSibling
            .querySelector(".dropdown-icon")
            .classList.add("fa-chevron-right");
        }
      });

      // Toggle current dropdown
      dropdown.classList.toggle("show");
      icon.classList.toggle("fa-chevron-down");
      icon.classList.toggle("fa-chevron-right");
    });
  });

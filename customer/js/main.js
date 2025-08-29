$(document).ready(function () {

  // =========================== Sticky Header ===========================
  
  $(window).scroll(function () {
    if ($(this).scrollTop() > 70) $("header").addClass("fixed-header");
    else $("header").removeClass("fixed-header");
  });

  // =========================== Dark Mode ===========================

  const darkToggle = document.getElementById('darkModeToggle');
  if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    darkToggle.classList.remove('fa-sun');
    darkToggle.classList.add('fa-moon');
  }
  darkToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    if (document.body.classList.contains('dark-mode')) {
      localStorage.setItem('theme', 'dark');
      darkToggle.classList.replace('fa-sun', 'fa-moon');
    } else {
      localStorage.setItem('theme', 'light');
      darkToggle.classList.replace('fa-moon', 'fa-sun');
    }
  });

  // =========================== Mobile Menu Toggle ===========================

  const mobileMenu = document.getElementById("mobile-menu");
  const navMenu = document.querySelector(".nav-menu");
  mobileMenu.addEventListener("click", () => {
    mobileMenu.classList.toggle("active");
    navMenu.classList.toggle("active");
  });

  // =========================== Slick Sliders ===========================
  $(".top-deal-wrapper").slick({
    dots: false, infinite: true, speed: 300,
    slidesToShow: 4, slidesToScroll: 1,
    autoplay: true, autoplaySpeed: 4000,
    arrows: true,
    responsive: [
      { breakpoint: 992, settings: { slidesToShow: 3 } },
      { breakpoint: 768, settings: { slidesToShow: 3 } },
      { breakpoint: 580, settings: { slidesToShow: 2 } },
      { breakpoint: 480, settings: { slidesToShow: 1 } },
    ],
  });
  $(".electronic-wrapper,.similar-product-wrapper").slick({
    dots: false, infinite: true, speed: 300,
    slidesToShow: 5, slidesToScroll: 1,
    autoplay: true, autoplaySpeed: 4000,
    responsive: [
      { breakpoint: 1024, settings: { slidesToShow: 4 } },
      { breakpoint: 768, settings: { slidesToShow: 3 } },
      { breakpoint: 580, settings: { slidesToShow: 2 } },
      { breakpoint: 480, settings: { slidesToShow: 1 } },
    ],
  });

  //  =========================== Filter Accordion =========================== 


  const filterMenu = document.querySelector(".filter-menu");
  const filterBox = document.querySelector(".product-filter-page .filter-box");
  filterMenu?.addEventListener("click", () => filterBox.classList.toggle("active"));

  document.querySelectorAll(".filter-header").forEach(header => {
    header.addEventListener("click", () => {
      header.classList.toggle("active");
      const options = header.nextElementSibling;
      options.style.maxHeight = header.classList.contains("active")
        ? options.scrollHeight + "px"
        : "0";
      header.querySelector("i")?.classList.toggle("fa-rotate-180");
    });
  });

  // =========================== AJAX Filtering ===========================


  document.querySelectorAll(".filter").forEach(input => {
    input.addEventListener("change", () => {
      const formData = new FormData();
      document.querySelectorAll(".filter:checked").forEach(checked => {
        formData.append(checked.name, checked.value);
      });
      document.querySelectorAll(".filter[type=radio]:checked").forEach(radio => {
        formData.append(radio.name, radio.value);
      });

      fetch("filter-ajax.php", { method: "POST", body: formData })
        .then(res => res.text())
        .then(html => document.getElementById("filter-results").innerHTML = html);
    });
  });

});

// =========================== Print Invoice ===========================

function printInvoice(invoiceId) {
  var content = document.getElementById(invoiceId).innerHTML;
  var originalContent = document.body.innerHTML;
  document.body.innerHTML = content;
  window.print();
  document.body.innerHTML = originalContent;
}

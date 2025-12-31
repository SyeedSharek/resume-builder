$(document).ready(function () {
  // Smooth scrolling for anchor links
  $('a[href*="#"]').on("click", function (event) {
    if (
      this.pathname.replace(/^\//, "") ==
        location.pathname.replace(/^\//, "") &&
      location.hostname == this.hostname
    ) {
      var target = $(this.hash);
      target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");
      if (target.length) {
        event.preventDefault();
        $("html, body").animate(
          {
            scrollTop: target.offset().top,
          },
          1000,
          function () {
            var $target = $(target);
            $target.focus();
            if ($target.is(":focus")) {
              return false;
            }
          }
        );
      }
    }
  });

  // Back to top button .back-to-top
  $(window).scroll(function () {
    if ($(this).scrollTop() > 100) {
      $(".back-to-top").fadeIn();
    } else {
      $(".back-to-top").fadeOut();
    }
  });

  $(".back-to-top").click(function () {
    $("html, body").animate({ scrollTop: 0 }, 800);
    return false;
  });
});

const swiper = new Swiper(".testimonial-swiper", {
  loop: true,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
  },
  //   navigation: {
  //     nextEl: ".custom-next",
  //     prevEl: ".custom-prev",
  //   },
  pagination: {
    el: ".custom-pagination",
    clickable: true,
    bulletClass: "swiper-pagination-bullet",
    bulletActiveClass: "swiper-pagination-bullet-active",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
      spaceBetween: 16,
    },
    640: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 24,
    },
    1024: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
  },
});

document.addEventListener("DOMContentLoaded", function () {
  // Select all elements with scroll-animate class
  const elements = document.querySelectorAll(".scroll-animate");

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          // Get the animation type from data-anim attribute
          const animClass = entry.target.dataset.anim;

          // Add both visible & the animation class
          entry.target.classList.add("visible", animClass);

          // Stop observing after animation plays once
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.2 }
  ); // Trigger when 20% visible

  // Start observing each element
  elements.forEach((el) => observer.observe(el));
});

document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".add-create-card").forEach(btn =>
            btn.addEventListener("click", e => {
                e.preventDefault();
                btn.closest(".custom-folder-item").nextElementSibling.classList.toggle("open");
                btn.querySelector(".folder-toggle-icon").classList.toggle("rotate-arrow");
            })
        );
    });


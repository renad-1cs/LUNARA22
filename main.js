const menuButton = document.getElementById('menuButton');
const mainNavigation = document.getElementById('mainNavigation');

if (menuButton && mainNavigation) {
  menuButton.addEventListener('click', function () {
    mainNavigation.classList.toggle('open');
    const isOpen = mainNavigation.classList.contains('open');
    menuButton.setAttribute('aria-expanded', isOpen);
    menuButton.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
  });
}

const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const nextButton = document.getElementById('nextSlide');
const previousButton = document.getElementById('previousSlide');
let currentSlide = 0;

function showSlide(number) {
  if (slides.length === 0) return;

  currentSlide = (number + slides.length) % slides.length;

  slides.forEach(function (slide, index) {
    slide.classList.toggle('active', index === currentSlide);
  });

  dots.forEach(function (dot, index) {
    dot.classList.toggle('active', index === currentSlide);
    if (index === currentSlide) {
      dot.setAttribute('aria-current', 'true');
    } else {
      dot.removeAttribute('aria-current');
    }
  });
}

if (slides.length > 0) {
  nextButton.addEventListener('click', function () {
    showSlide(currentSlide + 1);
  });

  previousButton.addEventListener('click', function () {
    showSlide(currentSlide - 1);
  });

  dots.forEach(function (dot) {
    dot.addEventListener('click', function () {
      showSlide(Number(dot.dataset.slide));
    });
  });

  setInterval(function () {
    showSlide(currentSlide + 1);
  }, 5000);
}

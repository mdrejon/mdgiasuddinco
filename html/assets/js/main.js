// Mobile nav toggle
const hamburger = document.querySelector('.hamburger');
const mainNav   = document.querySelector('.main-nav');

if (hamburger && mainNav) {
  hamburger.addEventListener('click', () => {
    mainNav.classList.toggle('open');
    hamburger.classList.toggle('active');
  });
}

// Testimonial slider
(function () {
  const slides  = document.querySelectorAll('.testi-slide');
  const btnPrev = document.getElementById('testiPrev');
  const btnNext = document.getElementById('testiNext');
  if (!slides.length) return;

  let current = 0;

  function show(index) {
    slides[current].classList.remove('active');
    current = (index + slides.length) % slides.length;
    slides[current].classList.add('active');
  }

  btnPrev && btnPrev.addEventListener('click', () => show(current - 1));
  btnNext && btnNext.addEventListener('click', () => show(current + 1));
})();

// Newsletter form (placeholder handler)
const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
  newsletterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const email = newsletterForm.querySelector('input[type="email"]').value.trim();
    if (email) {
      alert('Thank you for subscribing!');
      newsletterForm.reset();
    }
  });
}

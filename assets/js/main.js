// Mobile nav toggle
const hamburger = document.querySelector('.hamburger');
const mainNav   = document.querySelector('.main-nav');

if (hamburger && mainNav) {
  hamburger.addEventListener('click', () => {
    mainNav.classList.toggle('open');
    hamburger.classList.toggle('active');
  });
}

// Hero Slider
(function () {
  const slider    = document.querySelector('.hero-slider');
  if (!slider) return;

  const slides      = slider.querySelectorAll('.hero-slide');
  const dots        = slider.querySelectorAll('.hero-dot');
  const prevBtn     = slider.querySelector('.hero-prev');
  const nextBtn     = slider.querySelector('.hero-next');
  const progressBar = slider.querySelector('.hero-progress-bar');

  if (!slides.length) return;

  let current  = 0;
  let timer    = null;
  const DURATION = 5500;

  function resetAnims(slide) {
    const els = slide.querySelectorAll('.hero-badge, .hero-title, .hero-desc, .btn-hero, .hero-stat-card');
    els.forEach(el => {
      el.style.animation = 'none';
      void el.offsetWidth; // reflow
      el.style.animation  = '';
    });
  }

  function goTo(index) {
    slides[current].classList.remove('active');
    if (dots[current]) dots[current].classList.remove('active');
    current = (index + slides.length) % slides.length;
    resetAnims(slides[current]);
    slides[current].classList.add('active');
    if (dots[current]) dots[current].classList.add('active');
    startProgress();
  }

  function startProgress() {
    if (!progressBar) return;
    progressBar.style.transition = 'none';
    progressBar.style.width      = '0';
    requestAnimationFrame(() => requestAnimationFrame(() => {
      progressBar.style.transition = `width ${DURATION}ms linear`;
      progressBar.style.width      = '100%';
    }));
  }

  function startAuto() {
    stopAuto();
    timer = setInterval(() => goTo(current + 1), DURATION);
    startProgress();
  }

  function stopAuto() { clearInterval(timer); }

  prevBtn && prevBtn.addEventListener('click', () => { stopAuto(); goTo(current - 1); startAuto(); });
  nextBtn && nextBtn.addEventListener('click', () => { stopAuto(); goTo(current + 1); startAuto(); });
  dots.forEach((dot, i) => dot.addEventListener('click', () => { stopAuto(); goTo(i); startAuto(); }));

  startAuto();
})();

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

// Counter animation
function animateCounters() {
  const counters = document.querySelectorAll('.count-value');
  const duration = 1400;

  counters.forEach((counter) => {
    const target = parseInt(counter.dataset.target, 10);
    if (!target || counter.textContent.trim() !== '0') return;

    let startTime = null;

    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      counter.textContent = Math.floor(progress * target);
      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        counter.textContent = target;
      }
    }

    window.requestAnimationFrame(step);
  });
}

const counterSection = document.querySelector('.counter-section');
if (counterSection) {
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) { animateCounters(); obs.disconnect(); }
      });
    }, { threshold: 0.3 });
    observer.observe(counterSection);
  } else {
    animateCounters();
  }
}

// Scroll-reveal animations
(function () {
  const els = document.querySelectorAll('[data-anim]');
  if (!els.length) return;

  if (!('IntersectionObserver' in window)) {
    els.forEach(el => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el    = entry.target;
        const delay = parseInt(el.dataset.delay || '0', 10);
        if (delay) {
          setTimeout(() => el.classList.add('is-visible'), delay);
        } else {
          el.classList.add('is-visible');
        }
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.12 });

  els.forEach(el => observer.observe(el));
})();

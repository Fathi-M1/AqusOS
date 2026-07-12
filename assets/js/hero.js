document.addEventListener('DOMContentLoaded', () => {
  const slideshow = document.querySelector('[data-hero-slideshow]');
  if (!slideshow) return;

  const slides = Array.from(slideshow.querySelectorAll('[data-hero-slide]'));
  const dots = Array.from(slideshow.querySelectorAll('[data-hero-dot]'));
  const prevBtn = slideshow.querySelector('[data-hero-prev]');
  const nextBtn = slideshow.querySelector('[data-hero-next]');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let current = 0;
  let timer = null;
  const intervalMs = 5000;

  const showSlide = (index) => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    dots.forEach((dot, i) => {
      dot.classList.toggle('is-active', i === current);
      dot.setAttribute('aria-selected', i === current ? 'true' : 'false');
    });
  };

  const next = () => showSlide(current + 1);
  const prev = () => showSlide(current - 1);

  const startAuto = () => {
    if (prefersReducedMotion || slides.length < 2) return;
    stopAuto();
    timer = window.setInterval(next, intervalMs);
  };

  const stopAuto = () => {
    if (timer) {
      window.clearInterval(timer);
      timer = null;
    }
  };

  prevBtn?.addEventListener('click', () => {
    prev();
    startAuto();
  });

  nextBtn?.addEventListener('click', () => {
    next();
    startAuto();
  });

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      showSlide(index);
      startAuto();
    });
  });

  slideshow.addEventListener('mouseenter', stopAuto);
  slideshow.addEventListener('mouseleave', startAuto);
  slideshow.addEventListener('focusin', stopAuto);
  slideshow.addEventListener('focusout', startAuto);

  showSlide(0);
  startAuto();

  const newsletterForm = document.querySelector('[data-newsletter-form]');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const message = newsletterForm.querySelector('[data-newsletter-message]');
      if (message) {
        message.textContent = 'Thanks — we will be in touch.';
        message.classList.remove('d-none');
      }
      newsletterForm.reset();
    });
  }
});

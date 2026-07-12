document.addEventListener('DOMContentLoaded', () => {
  const section = document.querySelector('[data-impact-comparison]');
  if (!section) return;

  const savedEl = section.querySelector('[data-impact-saved]');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const savedTarget = 40000;

  const setSaved = (value) => {
    if (!savedEl) return;
    savedEl.textContent = '~' + value.toLocaleString('en-US');
  };

  const runCounter = () => {
    if (!savedEl) return;

    const duration = 1200;
    const delay = 900;
    const startAt = performance.now() + delay;

    const tick = (now) => {
      if (now < startAt) {
        requestAnimationFrame(tick);
        return;
      }

      const elapsed = now - startAt;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      setSaved(Math.round(savedTarget * eased));

      if (progress < 1) {
        requestAnimationFrame(tick);
      }
    };

    requestAnimationFrame(tick);
  };

  const play = () => {
    if (section.dataset.impactPlayed === 'true') return;
    section.dataset.impactPlayed = 'true';

    if (prefersReducedMotion) {
      section.classList.add('is-complete');
      setSaved(savedTarget);
      return;
    }

    section.classList.add('is-active');
    runCounter();
  };

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          play();
          observer.disconnect();
        }
      });
    },
    { threshold: 0.35 }
  );

  observer.observe(section);
});

document.addEventListener('DOMContentLoaded', () => {
  const splash = document.getElementById('splash');
  if (!splash) return;

  const storageKey = 'aquaos_splash_seen';
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const dismiss = () => {
    splash.classList.add('is-done');
    document.body.classList.remove('splash-active');
    sessionStorage.setItem(storageKey, '1');
    window.setTimeout(() => {
      splash.setAttribute('hidden', 'hidden');
      splash.setAttribute('aria-hidden', 'true');
    }, 450);
  };

  if (sessionStorage.getItem(storageKey)) {
    splash.setAttribute('hidden', 'hidden');
    return;
  }

  splash.removeAttribute('hidden');
  splash.setAttribute('aria-hidden', 'false');
  document.body.classList.add('splash-active');

  if (prefersReducedMotion) {
    splash.classList.add('is-reduced');
    window.setTimeout(dismiss, 600);
    return;
  }

  splash.classList.add('is-playing');
  window.setTimeout(dismiss, 2600);
});

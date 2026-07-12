document.addEventListener('DOMContentLoaded', () => {
  const mainImage = document.getElementById('galleryMain');
  const thumbs = document.querySelectorAll('[data-gallery-thumb]');

  if (!mainImage || thumbs.length === 0) {
    return;
  }

  thumbs.forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const src = thumb.getAttribute('data-src');
      const alt = thumb.getAttribute('data-alt') || '';
      if (!src) return;

      mainImage.src = src;
      mainImage.alt = alt;

      thumbs.forEach((t) => t.classList.remove('is-active'));
      thumb.classList.add('is-active');
    });
  });
});

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-qty-stepper]').forEach((stepper) => {
    const input = stepper.querySelector('input[type="number"]');
    const minus = stepper.querySelector('[data-qty-minus]');
    const plus = stepper.querySelector('[data-qty-plus]');
    if (!input) return;

    const min = parseInt(input.getAttribute('min') || '1', 10);
    const max = parseInt(input.getAttribute('max') || '999', 10);

    const clamp = () => {
      let value = parseInt(input.value || String(min), 10);
      if (Number.isNaN(value)) value = min;
      value = Math.max(min, Math.min(max, value));
      input.value = String(value);
    };

    minus?.addEventListener('click', () => {
      input.value = String(Math.max(min, parseInt(input.value || String(min), 10) - 1));
    });

    plus?.addEventListener('click', () => {
      input.value = String(Math.min(max, parseInt(input.value || String(min), 10) + 1));
    });

    input.addEventListener('change', clamp);
    input.addEventListener('blur', clamp);
  });
});

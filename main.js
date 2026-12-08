// Auto-set min return date after pickup
document.addEventListener('DOMContentLoaded', () => {
  const p = document.getElementById('pickup_date');
  const r = document.getElementById('return_date');
  if (p && r) {
    p.addEventListener('change', () => {
      r.min = p.value;
      if (r.value && r.value < p.value) r.value = p.value;
    });
  }
});
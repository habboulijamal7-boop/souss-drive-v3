const today = new Date().toLocaleDateString('en-CA', { timeZone: 'Africa/Casablanca' });
document.querySelectorAll('input[type=date]').forEach(i => i.min = today);

const trip = document.getElementById('trip');
if (trip) {
  const cars = [...document.querySelectorAll('.car')];
  const apply = () => {
    const { pickup, dropoff, from, to, cat, trans, max } = Object.fromEntries(new FormData(trip));
    let shown = 0;
    cars.forEach(c => {
      const d = c.dataset;
      c.hidden = !((!cat || d.cat === cat) && (!trans || d.trans === trans) && (!max || +d.price <= +max));
      if (!c.hidden) shown++;
      const url = new URL(c.href);
      if (from) url.searchParams.set('date_from', from);
      if (to) url.searchParams.set('date_to', to);
      if (pickup) url.searchParams.set('pickup', pickup);
      if (dropoff) url.searchParams.set('dropoff', dropoff);
      c.href = url;
    });
    document.getElementById('empty').hidden = shown > 0;
  };
  document.addEventListener('input', apply);
  trip.addEventListener('submit', e => { e.preventDefault(); document.getElementById('fleet').scrollIntoView(); });
  apply();
}

const book = document.getElementById('book');
if (book) {
  const total = () => {
    const days = (new Date(book.date_to.value) - new Date(book.date_from.value)) / 864e5;
    document.getElementById('total').textContent = days > 0
      ? `${days} day(s): ${(days * (+book.dataset.price + [...book.querySelectorAll('[data-extra]:checked')].reduce((s, x) => s + +x.dataset.extra, 0))).toLocaleString('en-US')} DH`
      : 'Choose your dates to see the total.';
  };
  book.addEventListener('input', total);
  total();
}

const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Cards appear on scroll and tilt under the mouse
const seen = new IntersectionObserver(list => list.forEach(e => {
  if (e.isIntersecting) { e.target.classList.add('seen'); seen.unobserve(e.target); }
}), { threshold: 0.1 });
document.querySelectorAll('.car').forEach(c => {
  seen.observe(c);
  if (still) return;
  c.addEventListener('pointermove', e => {
    const r = c.getBoundingClientRect();
    c.style.setProperty('--ry', `${((e.clientX - r.left) / r.width - 0.5) * 8}deg`);
    c.style.setProperty('--rx', `${(0.5 - (e.clientY - r.top) / r.height) * 8}deg`);
  });
  c.addEventListener('pointerleave', () => { c.style.setProperty('--rx', '0deg'); c.style.setProperty('--ry', '0deg'); });
});

// Hero slider
const slides = [...document.querySelectorAll('.slide')];
if (slides.length) {
  let now = 0, timer;
  const link = document.getElementById('slide-link');
  const dots = slides.map((s, i) => {
    const b = document.createElement('button');
    b.setAttribute('aria-label', s.dataset.name);
    b.onclick = () => show(i);
    document.getElementById('dots').appendChild(b);
    return b;
  });
  function show(i) {
    now = i;
    slides.forEach((s, k) => s.classList.toggle('on', k === i));
    dots.forEach((d, k) => d.classList.toggle('on', k === i));
    link.href = slides[i].dataset.url;
    link.textContent = `See the ${slides[i].dataset.name}`;
    clearTimeout(timer);
    if (!still) timer = setTimeout(() => show((i + 1) % slides.length), 5000);
  }
  show(0);
}

// Booking in 3 steps
if (book) {
  const steps = [...book.querySelectorAll('fieldset')], marks = [...document.querySelectorAll('.steps li')];
  let at = 0;
  const go = n => {
    at = n;
    steps.forEach((s, i) => s.hidden = i !== n);
    marks.forEach((m, i) => m.classList.toggle('on', i <= n));
  };
  const valid = () => [...steps[at].querySelectorAll('input,select')].every(i => i.reportValidity());
  book.querySelectorAll('[data-next]').forEach(b => b.onclick = () => valid() && go(at + 1));
  book.querySelectorAll('[data-back]').forEach(b => b.onclick = () => go(at - 1));
  book.addEventListener('keydown', e => { if (e.key === 'Enter' && at < 2) { e.preventDefault(); if (valid()) go(at + 1); } });
  go(0);
}

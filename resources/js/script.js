document.addEventListener('DOMContentLoaded', () => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // En-tête : fond au défilement
  const bar = $('#topbar');
  const onScroll = () => bar.classList.toggle('scrolled', scrollY > 40);
  onScroll(); addEventListener('scroll', onScroll, { passive: true });

  // Accueil : écran d'entrée (une fois par session), puis glitch du titre
  const boot = $('#boot'), glitch = $('.glitch');
  let seen = false;
  try { seen = sessionStorage.getItem('boot') === '1'; sessionStorage.setItem('boot', '1'); } catch (e) {}
  if (boot && !seen) {
    boot.classList.add('run');
    setTimeout(() => glitch && glitch.classList.add('run'), 1900);
    setTimeout(() => boot.remove(), 2200);
  } else {
    boot && boot.remove();
    glitch && setTimeout(() => glitch.classList.add('run'), 300);
  }

  // Accueil : le carrousel suit la souris
  const stage = $('#stage'), tilt = $('#tilt');
  if (stage && tilt) {
    stage.addEventListener('mousemove', e => {
      const r = stage.getBoundingClientRect();
      tilt.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 40 + 'deg');
      tilt.style.setProperty('--rx', -8 - ((e.clientY - r.top) / r.height - .5) * 20 + 'deg');
    });
    stage.addEventListener('mouseleave', () => { tilt.style.setProperty('--ry', '0deg'); tilt.style.setProperty('--rx', '-8deg'); });
  }

  // Galerie : filtres, lueur, agrandissement
  const cards = $$('.card');
  $$('.chip').forEach(chip => chip.addEventListener('click', () => {
    $$('.chip').forEach(c => c.classList.remove('on'));
    chip.classList.add('on');
    const f = chip.dataset.filter;
    cards.forEach(c => c.classList.toggle('hide', f !== 'all' && c.dataset.type !== f));
  }));
  cards.forEach(c => c.addEventListener('mousemove', e => {
    const r = c.getBoundingClientRect();
    c.style.setProperty('--mx', e.clientX - r.left + 'px');
    c.style.setProperty('--my', e.clientY - r.top + 'px');
  }));
  const lb = $('#lightbox');
  if (lb) {
    const open = c => {
      $('#lbImg').src = c.dataset.img;
      $('#lbImg').alt = 'Affiche de ' + c.dataset.title;
      $('#lbCaption').textContent = c.dataset.title + ' (' + c.dataset.year + ')';
      lb.showModal();
    };
    cards.forEach(c => { c.addEventListener('click', () => open(c)); c.addEventListener('keydown', e => e.key === 'Enter' && open(c)); });
    $('#lbClose').addEventListener('click', () => lb.close());
    lb.addEventListener('click', e => { if (e.target === lb) lb.close(); });
  }

  // Contact : validation simple avant envoi
  const form = $('#contactForm');
  if (form) form.addEventListener('submit', e => {
    let ok = true;
    $$('input,textarea', form).forEach(f => {
      const err = f.parentElement.querySelector('.err');
      let msg = '';
      if (!f.value.trim()) msg = 'Ce champ est obligatoire.';
      else if (f.type === 'email' && !/^\S+@\S+\.\S+$/.test(f.value)) msg = 'Adresse e-mail invalide.';
      else if (f.minLength > 0 && f.value.trim().length < f.minLength) msg = 'Minimum ' + f.minLength + ' caractères.';
      err.textContent = msg; f.classList.toggle('bad', !!msg);
      if (msg) ok = false;
    });
    if (!ok) e.preventDefault();
  });
});
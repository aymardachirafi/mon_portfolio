/* ===========================
   TYPEWRITER
=========================== */
const typewriterEl = document.getElementById('typewriter-text');
const phrases = [
  'Développeur Web Full-Stack',
  'Expert PHP & Symfony',
  'Passionné par le Web',
  'Diplômé Smart Systems & IoT',
];
let phraseIdx = 0, charIdx = 0, deleting = false;

function typewrite() {
  const current = phrases[phraseIdx];
  if (!deleting) {
    typewriterEl.textContent = current.slice(0, charIdx + 1);
    charIdx++;
    if (charIdx === current.length) {
      deleting = true;
      setTimeout(typewrite, 1800);
      return;
    }
  } else {
    typewriterEl.textContent = current.slice(0, charIdx - 1);
    charIdx--;
    if (charIdx === 0) {
      deleting = false;
      phraseIdx = (phraseIdx + 1) % phrases.length;
    }
  }
  setTimeout(typewrite, deleting ? 60 : 100);
}
typewrite();

/* ===========================
   PARTICLES
=========================== */
(function spawnParticles() {
  const container = document.getElementById('particles');
  const count = 18;
  for (let i = 0; i < count; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    const size = Math.random() * 6 + 3;
    const left = Math.random() * 100;
    const dur  = Math.random() * 15 + 12;
    const delay = Math.random() * 10;
    p.style.cssText = `
      width:${size}px; height:${size}px;
      left:${left}%;
      animation-duration:${dur}s;
      animation-delay:-${delay}s;
    `;
    container.appendChild(p);
  }
})();

/* ===========================
   CAROUSEL
=========================== */
const track = document.getElementById('carousel-track');
const cards = document.querySelectorAll('.exp-card');
const dots  = document.querySelectorAll('.dot');
let current = 0;
const total = cards.length;

function goTo(idx) {
  current = (idx + total) % total;
  track.style.transform = `translateX(-${current * 100}%)`;
  dots.forEach((d, i) => d.classList.toggle('active', i === current));
}

document.getElementById('prev-btn').addEventListener('click', () => goTo(current - 1));
document.getElementById('next-btn').addEventListener('click', () => goTo(current + 1));
dots.forEach((d, i) => d.addEventListener('click', () => goTo(i)));

// Auto-advance carousel
let autoSlide = setInterval(() => goTo(current + 1), 5500);
track.closest('.carousel-wrapper').addEventListener('mouseenter', () => clearInterval(autoSlide));
track.closest('.carousel-wrapper').addEventListener('mouseleave', () => {
  autoSlide = setInterval(() => goTo(current + 1), 5500);
});

// Touch/swipe support
let touchX = null;
track.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, { passive: true });
track.addEventListener('touchend', e => {
  if (touchX === null) return;
  const diff = touchX - e.changedTouches[0].clientX;
  if (Math.abs(diff) > 50) goTo(diff > 0 ? current + 1 : current - 1);
  touchX = null;
});

/* ===========================
   MODAL
=========================== */
const overlay = document.getElementById('modal-overlay');

function openModal(id) {
  const data = experiencesData[id];
  if (!data) return;
  document.getElementById('modal-year').textContent     = data.year;
  document.getElementById('modal-title').textContent    = data.title;
  document.getElementById('modal-company').textContent  = data.company;
  document.getElementById('modal-location').textContent = '📍 ' + data.location;
  document.getElementById('modal-desc').textContent     = data.description;

  const tasksList = document.getElementById('modal-tasks');
  tasksList.innerHTML = data.tasks.map(t => `<li>${t}</li>`).join('');

  const techsEl = document.getElementById('modal-techs');
  techsEl.innerHTML = data.techs.map(t => `<span class="modal-tech">${t}</span>`).join('');

  overlay.classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  overlay.classList.remove('active');
  document.body.style.overflow = '';
}

overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
document.getElementById('modal-close').addEventListener('click', closeModal);
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

/* ===========================
   SCROLL REVEAL
=========================== */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('visible');
  });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal, .timeline-item').forEach(el => revealObserver.observe(el));

/* ===========================
   SKILL BARS ANIMATION
=========================== */
const skillObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.querySelectorAll('.skill-bar-fill').forEach(bar => {
        bar.style.width = bar.dataset.pct + '%';
      });
      skillObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.3 });

document.querySelectorAll('.skill-category').forEach(cat => skillObserver.observe(cat));

/* ===========================
   SKILL TAGS STAGGER
=========================== */
document.querySelectorAll('.skill-tag').forEach((tag, i) => {
  tag.style.animationDelay = (i * 0.06) + 's';
});

/* ===========================
   ACTIVE NAV LINK
=========================== */
const sections = document.querySelectorAll('section[id]');
const navLinks  = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll', () => {
  let scrollY = window.scrollY + 100;
  sections.forEach(sec => {
    if (scrollY >= sec.offsetTop && scrollY < sec.offsetTop + sec.offsetHeight) {
      navLinks.forEach(a => a.classList.remove('active'));
      const link = document.querySelector(`.nav-links a[href="#${sec.id}"]`);
      if (link) link.classList.add('active');
    }
  });
}, { passive: true });

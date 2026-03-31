// ============================================================
//  main.js  —  Jaya Cab Lanka  |  All Pages Combined
// ============================================================


/* ── Progress Bar + Nav Scroll + Scroll-Top Button ── */
(function initScroll() {
  const pb        = document.getElementById('pb') || document.getElementById('progress-bar');
  const navEl     = document.getElementById('nav');
  const scrollBtn = document.getElementById('scrollTop');

  window.addEventListener('scroll', () => {
    const s = document.documentElement.scrollTop;
    const h = document.documentElement.scrollHeight - window.innerHeight;
    if (pb)        pb.style.width = (s / h * 100) + '%';
    if (navEl)     navEl.classList.toggle('scrolled', s > 60);
    if (scrollBtn) scrollBtn.classList.toggle('show', s > 400);
  });
})();


/* ── Custom Cursor ── */
// ✅ FIX 1 — Merged both duplicate IIFEs into one
// ✅ FIX 2 — Touch device skip added at top
(function initCursor() {
  if (window.matchMedia('(hover: none)').matches) return;

  const cur  = document.getElementById('cur');
  const curR = document.getElementById('curR');
  if (!cur || !curR) return;

  let mx = 0, my = 0, rx = 0, ry = 0;

  document.addEventListener('mousemove', e => {
    mx = e.clientX;
    my = e.clientY;
    cur.style.transform = `translate(${mx - 5}px, ${my - 5}px)`;
  });

  (function animCursor() {
    rx += (mx - rx) * 0.1;
    ry += (my - ry) * 0.1;
    curR.style.transform = `translate(${rx - 19}px, ${ry - 19}px)`;
    requestAnimationFrame(animCursor);
  })();

  const extra    = document.body.dataset.cursorTargets || '';
  const selector = extra ? `a, button, ${extra}` : 'a, button';

  document.querySelectorAll(selector).forEach(el => {
    // ✅ FIX 3 — Use CSS class instead of appending transform (prevents scale accumulation)
    el.addEventListener('mouseenter', () => {
      cur.classList.add('hovered');
      curR.style.width  = '56px';
      curR.style.height = '56px';
    });
    el.addEventListener('mouseleave', () => {
      cur.classList.remove('hovered');
      curR.style.width  = '38px';
      curR.style.height = '38px';
    });
  });
})();
// Add this to your CSS:
// #cur.hovered { transform: scale(2.5) !important; }


/* ── Reveal on Scroll ── */
(function initReveal() {
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('v');
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.r').forEach(el => obs.observe(el));
})();


/* ── Mobile Menu ── */
// ✅ FIX 4 — Removed duplicate openMenu/closeMenu declarations
function openMenu() {
  document.getElementById('mob-menu').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeMenu() {
  document.getElementById('mob-menu').classList.remove('open');
  document.body.style.overflow = '';
}

// ✅ FIX 5 — Null check added so pages without #mob-menu don't crash
const mobMenu = document.getElementById('mob-menu');
if (mobMenu) {
  mobMenu.addEventListener('click', function (e) {
    if (e.target === this) closeMenu();
  });
}


// ============================================================
//  HOME PAGE
// ============================================================

/* Testimonials Slider */
(function initTesti() {
  const slides = document.querySelectorAll('.tc');
  const dotsC  = document.getElementById('testiDots');
  if (!slides.length || !dotsC) return;

  let curSlide = 0;
  const total  = slides.length;

  function getPerView() {
    return window.innerWidth < 640 ? 1 : window.innerWidth < 900 ? 2 : 3;
  }

  let perView  = getPerView();
  let maxSlide = Math.ceil(total / perView);

  function buildDots() {
    dotsC.innerHTML = '';
    for (let i = 0; i < maxSlide; i++) {
      const d = document.createElement('button');
      d.className = 'tdot' + (i === 0 ? ' active' : '');
      d.onclick = () => goSlide(i);
      dotsC.appendChild(d);
    }
  }

  buildDots();

  function goSlide(i) {
    curSlide = Math.max(0, Math.min(i, maxSlide - 1));
    document.getElementById('testiSlider').style.transform =
      `translateX(-${curSlide * (100 / perView)}%)`;
    document.querySelectorAll('.tdot').forEach((d, idx) =>
      d.classList.toggle('active', idx === curSlide));
  }

  window.slideTesti = dir => goSlide(curSlide + dir);
  setInterval(() => goSlide((curSlide + 1) % maxSlide), 5000);

  // ✅ FIX 6 — Rebuild slider on resize so perView stays correct
  window.addEventListener('resize', () => {
    const newPerView = getPerView();
    if (newPerView !== perView) {
      perView  = newPerView;
      maxSlide = Math.ceil(total / perView);
      buildDots();
      goSlide(0);
    }
  });
})();


/* Horizontal Drag Scroll — Routes */
(function initDragScroll() {
  const scroll = document.getElementById('routesScroll');
  if (!scroll) return;

  let isDragging = false, startX, scrollL;

  scroll.addEventListener('mousedown', e => {
    isDragging = true;
    startX     = e.pageX - scroll.offsetLeft;
    scrollL    = scroll.scrollLeft;
    scroll.style.cursor = 'grabbing';
  });
  window.addEventListener('mouseup', () => {
    isDragging = false;
    scroll.style.cursor = 'grab';
  });
  window.addEventListener('mousemove', e => {
    if (!isDragging) return;
    e.preventDefault();
    scroll.scrollLeft = scrollL - (e.pageX - scroll.offsetLeft - startX) * 1.5;
  });
})();


/* Booking Form → WhatsApp */
// ✅ FIX 7 — Full encodeURIComponent on entire message (no mixed encoding)
function submitBooking() {
  const p  = document.getElementById('pickup').value.trim();
  const d  = document.getElementById('dropoff').value.trim();
  const n  = document.getElementById('bName').value.trim();
  const ph = document.getElementById('bPhone').value.trim();
  if (!p || !d || !n || !ph) { alert('Please fill in all required fields.'); return; }

  const date = document.getElementById('bDate').value;
  const time = document.getElementById('bTime').value;
  const v    = document.getElementById('vType').value;

  const msg =
    `🚖 *New Booking — Jaya Cab Lanka*\n\n` +
    `👤 *Name:* ${n}\n` +
    `📞 *Phone:* ${ph}\n\n` +
    `📍 *From:* ${p}\n` +
    `📌 *To:* ${d}\n` +
    `📅 *Date:* ${date || 'Not specified'}\n` +
    `⏰ *Time:* ${time || 'Not specified'}\n` +
    `🚗 *Vehicle:* ${v || 'Not specified'}\n\n` +
    `Please confirm availability. Thank you!`;

  window.open(`https://wa.me/94741869224?text=${encodeURIComponent(msg)}`, '_blank');
}


// ============================================================
//  FLEET PAGE
// ============================================================

function filterVeh(cat, btn) {
  document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.veh-card').forEach(c => {
    c.style.display = (cat === 'all' || c.dataset.cat === cat) ? '' : 'none';
  });
}


// ============================================================
//  SERVICES PAGE
// ============================================================

function toggleFaq(el) {
  const item   = el.closest('.faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}


// ============================================================
//  CONTACT PAGE
// ============================================================

function handleSubmit(e) {
  e.preventDefault();
  const btn     = e.target.querySelector('button[type="submit"]');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  btn.disabled  = true;
  setTimeout(() => {
    document.getElementById('contactForm').style.display = 'none';
    document.getElementById('formSuccess').style.display = 'block';
  }, 1500);
}
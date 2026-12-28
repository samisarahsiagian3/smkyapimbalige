(() => {
  const $ = s => document.querySelectorAll(s);
  const tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hdr = document.getElementById('hdr'), naik = document.getElementById('naik'), bar = document.getElementById('progres'), hero = document.querySelector('.hero');
  const gulir = () => {
    const y = scrollY, maks = document.documentElement.scrollHeight - innerHeight;
    // histeresis supaya header tidak berkedip
    if (y > 80) hdr.classList.add('mengecil'); else if (y < 20) hdr.classList.remove('mengecil');
    naik.classList.toggle('tampak', y > 400);
    bar.style.transform = `scaleX(${maks > 0 ? y / maks : 0})`;
    if (hero && !tenang && y < 900) hero.style.setProperty('--y', y + 'px');
  };
  addEventListener('scroll', gulir, { passive: true }); gulir();
  naik.onclick = () => scrollTo({ top: 0, behavior: tenang ? 'auto' : 'smooth' });

  if (!tenang && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('tampak'); io.unobserve(e.target);
        setTimeout(() => e.target.classList.remove('muncul', 'tampak'), 700); }
    }), { threshold: .08 });
    $('main .grid > *, main .space-y-3 > *').forEach(el => {
      if (el.getBoundingClientRect().top > innerHeight) { el.classList.add('muncul'); io.observe(el); }
    });
  }

  $('main img').forEach(img => {
    if (img.complete) return;
    img.classList.add('sk');
    const selesai = () => img.classList.remove('sk');
    img.addEventListener('load', selesai); img.addEventListener('error', selesai);
  });

  addEventListener('pointerdown', e => {
    const t = e.target.closest('main a[class*="rounded"], main button, .tombol');
    if (!t || tenang) return;
    const r = t.getBoundingClientRect(), d = Math.max(r.width, r.height) * 2, s = document.createElement('span');
    s.className = 'riak';
    s.style.cssText = `width:${d}px;height:${d}px;left:${e.clientX - r.left - d / 2}px;top:${e.clientY - r.top - d / 2}px`;
    t.appendChild(s); setTimeout(() => s.remove(), 600);
  });

  addEventListener('submit', e => {
    const b = e.target.querySelector('button:not([type=button])');
    if (!b || e.defaultPrevented) return;
    b.disabled = true; b.insertAdjacentHTML('afterbegin', '<i class="fa-solid fa-spinner fa-spin mr-2"></i>');
    addEventListener('pageshow', () => { b.disabled = false; b.querySelector('.fa-spin')?.remove(); }, { once: true });
  });

  $('.drop > button').forEach(b => b.onclick = () => b.setAttribute('aria-expanded', b.parentNode.classList.toggle('buka')));
  addEventListener('keydown', e => { if (e.key === 'Escape') { $('.drop.buka').forEach(d => d.classList.remove('buka')); document.activeElement.blur(); } });
})();

// Skeleton screen saat berpindah halaman
(() => {
  const k = document.createElement('div');
  k.id = 'kerangka'; k.setAttribute('aria-hidden', 'true');
  k.innerHTML = '<div><i></i><i></i><i></i><i></i></div>';
  document.body.appendChild(k);
  addEventListener('click', e => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    if (a.target === '_blank' || a.hasAttribute('download') || a.origin !== location.origin || a.pathname.startsWith('/storage') || (a.pathname === location.pathname && a.hash)) return;
    k.classList.add('tampak');
  });
  addEventListener('pageshow', () => k.classList.remove('tampak'));
})();

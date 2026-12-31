<!doctype html>
<html
  lang="en"
  x-data="{
    dark: localStorage.theme !== 'light'
  }"
  x-init="
    document.documentElement.classList.toggle('dark', dark);
    $watch('dark', v => { document.documentElement.classList.toggle('dark', v); localStorage.theme = v ? 'dark' : 'light'; });
  "
  class="scroll-smooth dark"
>
<head>
  <meta charset="utf-8">
  <script>if (localStorage.theme === 'light') document.documentElement.classList.remove('dark');
    if (localStorage.motion === 'off') document.documentElement.classList.add('calm')</script>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $page->siteName }} — Portfolio</title>
  <meta name="description" content="Forex trader & operator. One-pager sites, hosting & deployments, CRM/ERP automations, and training.">
  <link rel="icon" href="assets/img/favicon.png" sizes="48x48" type="image/png">
  <link rel="icon" href="assets/img/favicon.svg" sizes="any" type="image/svg+xml">
  <link rel="apple-touch-icon" href="assets/img/touch-icon.png">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script defer src="assets/js/alpine-3.17.6.min.js"></script>

  <!-- IMPORTANT: relative path so it works under /portfolio/ -->
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body class="bg-neutral-50 text-neutral-900 selection:bg-brand-600/20 dark:bg-neutral-950 dark:text-neutral-100">
  @include('_partials.header')

  <main id="main">
    @yield('body')
  </main>

  @include('_partials.footer')

  <!-- Dock highlight + theme change that spreads out from the button -->
  <script>
    // Same as Don Lotto Study: runs on every click, even with the system's Reduce Motion on (it is a soft fade the visitor asks for).
    let spreading = null;
    function themeSpread(e, change) {
      if (!document.startViewTransition) return change();
      if (spreading) spreading.skipTransition();
      const r = e.currentTarget.getBoundingClientRect(), root = document.documentElement;
      const x = r.left + r.width / 2, y = r.top + r.height / 2;
      root.style.setProperty('--ts-x', x + 'px');
      root.style.setProperty('--ts-y', y + 'px');
      root.style.setProperty('--ts-max', Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y)) + 160 + 'px');
      root.classList.add('theme-spread');
      const v = spreading = document.startViewTransition(() => { change(); return new Promise(ok => setTimeout(ok, 0)); });
      v.ready.catch(() => {});
      v.finished.catch(() => {}).then(() => { if (spreading === v) { spreading = null; root.classList.remove('theme-spread'); } });
    }
    document.addEventListener('DOMContentLoaded', () => {
      const dock = document.querySelector('[data-dock]'), pill = dock.querySelector('i');
      const items = [...dock.querySelectorAll('a')].map(a => [a, document.querySelector(a.hash)]);
      let queued = false;
      const mark = () => {
        queued = false;
        let now = null;
        items.forEach(([a, sec]) => { if (sec && sec.getBoundingClientRect().top <= innerHeight * .4) now = a; });
        items.forEach(([a]) => a === now ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current'));
        pill.style.opacity = now ? 1 : 0;
        // Is the page behind the menu bright here? (hero, blackout and the last section are always dark)
        const root = document.documentElement, bar = document.querySelector('.topbar'), fin = document.querySelector('.sunrise');
        const t = fin.getBoundingClientRect(), hero = document.getElementById('top').getBoundingClientRect().bottom > 32;
        const sky = t.top < 32 && t.bottom > 32, past = t.bottom <= 32, night = document.querySelector('.fin').getBoundingClientRect().top <= 0;
        bar.classList.toggle('on-light', !root.classList.contains('dark') && !hero && !past && !(sky && night));
        bar.classList.toggle('on-sky', sky);
        if (now) { pill.style.width = now.offsetWidth + 'px'; pill.style.transform = `translateX(${now.offsetLeft}px)`; }
      };
      const queue = () => { if (!queued) { queued = true; requestAnimationFrame(mark); } };
      addEventListener('scroll', queue, { passive: true });
      addEventListener('resize', queue);
      mark();
      new MutationObserver(queue).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    });
  </script>

  <!-- Cinematic hero: rotating word, pinned portrait, words that light up on scroll -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const calm = () => document.documentElement.classList.contains('calm'); // footer switch: no sliding
      const sw = document.getElementById('motion'), label = () => { sw.textContent = 'Animations: ' + (calm() ? 'off' : 'on'); };
      sw.addEventListener('click', () => { localStorage.motion = document.documentElement.classList.toggle('calm') ? 'off' : 'on'; label(); });
      label();

      const rot = document.querySelector('[data-rotate]');
      if (rot) {
        const words = rot.dataset.rotate.split('|');
        let n = 0;
        setInterval(() => {
          if (document.hidden) return;
          rot.className = 'is-out';
          setTimeout(() => {
            n = (n + 1) % words.length;
            rot.textContent = words[n];
            rot.className = 'is-in';
          }, calm() ? 0 : 350);
        }, 2600);
      }

      const cine = document.querySelector('[data-cine]');
      const boxes = [...document.querySelectorAll('[data-lightup]')].map(box => ({ box, lit: [] }));
      boxes.forEach(({ box, lit }) => box.querySelectorAll('p').forEach(p => {
        const parts = p.textContent.trim().split(/\s+/);
        p.textContent = '';
        parts.forEach((w, i) => {
          const el = document.createElement('span');
          el.className = 'lit-word';
          el.textContent = w;
          p.append(i ? ' ' : '', el);
          lit.push(el);
        });
      }));
      const sun = document.querySelector('.sunrise'), fin = document.querySelector('.fin');
      const part = (q, from, to) => Math.min(1, Math.max(0, (q - from) / (to - from)));

      let queued = false;
      const update = () => {
        queued = false;
        const vh = window.innerHeight;
        if (cine) cine.style.setProperty('--p', Math.min(1, Math.max(0, -cine.getBoundingClientRect().top / vh)).toFixed(3));
        const rise = fin.getBoundingClientRect().top;
        boxes.forEach(({ box, lit }) => {
          const r = box.getBoundingClientRect();
          const on = box.dataset.lightup === 'rise'
            ? Math.round(lit.length * (1 - rise / (vh * .45)))
            : Math.round(lit.length * (vh * .72 - r.top) / (r.height + vh * .12));
          lit.forEach((el, i) => el.classList.toggle('on', i < on));
        });
        // Last scene: how far the pinned stage has been scrolled, split into its four beats
        const s = sun.getBoundingClientRect(), pad = parseFloat(getComputedStyle(sun).paddingTop);
        const q = Math.min(1, Math.max(0, -(s.top + pad) / (s.height - pad - vh)));
        const beat = { a: part(q, .12, .4), k: part(q, .36, .56), b: part(q, .36, .84), c: part(q, .5, .76), d: part(q, .78, .92) };
        for (const k in beat) sun.style.setProperty('--' + k, beat[k].toFixed(3));
        fin.classList.toggle('set', q > 0);
        document.querySelector('.fin-copy').classList.toggle('fin-off', beat.a > .7);
        document.querySelector('.fin-end').classList.toggle('fin-off', beat.d === 0);
      };
      const queue = () => { if (!queued) { queued = true; requestAnimationFrame(update); } };
      window.addEventListener('scroll', queue, { passive: true });
      window.addEventListener('resize', queue);
      update();
    });
  </script>

  <!-- Neural mesh from About me to the Discovery form: points drift, link up now and then, cling to the cursor, and dim behind text -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const from = document.getElementById('forex'), sun = document.querySelector('.sunrise'), fin = document.querySelector('.fin'), to = document.getElementById('intake');
      if (!from || !sun || !to) return;
      const root = document.documentElement, calm = () => root.classList.contains('calm');
      const canvas = (name, put) => { const c = document.createElement('canvas'); c.className = name; c.setAttribute('aria-hidden', 'true'); put(c); return c; };
      const cv = canvas('mesh', c => document.body.prepend(c)), g = cv.getContext('2d');
      const cv2 = canvas('mesh-fin', c => fin.querySelector('.fin-black').after(c)), g2 = cv2.getContext('2d'); // the same picture, inside the closing scene
      const LINK = 175, REACH = 210, EDGE = 80, FADE = 170;
      const words = [...document.querySelectorAll('#main :is(h2,h3,h4,p,li,summary,small,strong,dt,dd,.case span,.app-names span)')];
      let w, h, d, pts = [], shots = [], next = 0, mouse = null, raf = 0, frame = 0, lastY = scrollY, text = [], textY = 0;
      const size = () => {
        const same = innerWidth === w && Math.abs(innerHeight - h) < 160; // a phone's address bar sliding away: keep the points
        w = innerWidth; h = innerHeight; d = Math.min(devicePixelRatio || 1, 2);
        for (const c of [cv, cv2]) { c.width = w * d; c.height = h * d; }
        g.setTransform(d, 0, 0, d, 0, 0); frame = 0;
        if (same) return;
        shots = [];
        pts = Array.from({ length: Math.min(130, Math.round(w * h / 10500)) }, () => ({ x: Math.random() * (w + 2 * EDGE) - EDGE, y: Math.random() * (h + 2 * EDGE) - EDGE,
          vx: (Math.random() - .5) * .42, vy: (Math.random() - .5) * .42, ox: 0, oy: 0, px: 0, py: 0, hit: 0, r: 1 + Math.random() * 1.3 }));
      };
      const wrap = (v, max) => v < -EDGE ? v + max + 2 * EDGE : v > max + EDGE ? v - max - 2 * EDGE : v;
      const line = (a, b, c, o) => { g.strokeStyle = `rgba(${c},${o})`; g.beginPath(); g.moveTo(a.px, a.py); g.lineTo(b.px, b.py); g.stroke(); };
      const dot = (x, y, r, c, o) => { g.fillStyle = `rgba(${c},${o})`; g.beginPath(); g.arc(x, y, r, 0, 7); g.fill(); };
      const seen = p => p.px > 0 && p.px < w && p.py > 0 && p.py < h;

      // A new connection: reach out to a point further away, hold for a moment, then fade
      const connect = (now, colour) => {
        if (now > next && shots.length < 7) {
          next = now + 450 + Math.random() * 900;
          const a = pts[Math.random() * pts.length | 0], far = seen(a) ? pts.filter(b => { const q = Math.hypot(a.px - b.px, a.py - b.py); return seen(b) && q > LINK && q < 380; }) : [];
          if (far.length) shots.push({ a, b: far[Math.random() * far.length | 0], t: now, hold: 2200 + Math.random() * 2600 }); else next = now + 60;
        }
        shots = shots.filter(s => {
          const t = now - s.t, grow = Math.min(1, t / 750), e = 1 - (1 - grow) ** 3, out = Math.max(0, (t - 750 - s.hold) / 1100), { a, b } = s;
          if (out >= 1 || Math.hypot(a.px - b.px, a.py - b.py) > 520) return false;
          const tip = { px: a.px + (b.px - a.px) * e, py: a.py + (b.py - a.py) * e }, c = colour(tip.py);
          line(a, tip, c, .5 * (1 - out));
          if (grow < 1) { dot(tip.px, tip.py, 5, c, .18); dot(tip.px, tip.py, 2.2, c, .95); }
          else if (!s.done) { s.done = 1; b.hit = 1; }
          return true;
        });
      };
      const readText = () => {
        textY = scrollY; text = [];
        for (const e of words) {
          const q = e.getBoundingClientRect();
          if (!q.width || q.bottom < -60 || q.top > h + 60 || e.checkVisibility?.({ visibilityProperty: true }) === false) continue;
          const range = document.createRange(); range.selectNodeContents(e); text.push(range.getBoundingClientRect());
        }
      };
      const erase = (y0, y1, a0, a1) => { const f = g.createLinearGradient(0, y0, 0, y1); f.addColorStop(0, `rgba(0,0,0,${a0})`); f.addColorStop(1, `rgba(0,0,0,${a1})`); g.fillStyle = f; g.fillRect(0, y0, w, y1 - y0); };

      const draw = now => {
        const top = from.getBoundingClientRect().top, sky = sun.getBoundingClientRect().top, end = to.getBoundingClientRect().bottom, dark = root.classList.contains('dark');
        const colour = y => dark || y > sky ? '255,122,82' : '150,58,24', dy = scrollY - lastY; // the closing scene and the form are always dark
        lastY = scrollY; g.clearRect(0, 0, w, h); g.lineWidth = 1;
        for (const p of pts) {
          p.x = wrap(p.x + p.vx, w); p.y = wrap(p.y + p.vy - dy * .18, h);
          let tx = 0, ty = 0; p.near = 0; p.hit *= .95;
          if (mouse) {
            const mx = mouse.px - p.x, my = mouse.py - p.y, near = 1 - Math.hypot(mx, my) / REACH;
            if (near > 0) { p.near = near; tx = mx * near * .75; ty = my * near * .75; }
          }
          const ease = p.near ? .14 : .035; // quick to grab, slow to let go
          p.ox += (tx - p.ox) * ease; p.oy += (ty - p.oy) * ease;
          p.px = p.x + p.ox; p.py = p.y + p.oy;
        }
        for (let i = 0; i < pts.length; i++) {
          const a = pts[i], c = colour(a.py);
          for (let j = i + 1; j < pts.length; j++) {
            const b = pts[j], x = a.px - b.px, y = a.py - b.py;
            if (x * x + y * y < LINK * LINK) line(a, b, c, (1 - Math.hypot(x, y) / LINK) * (.32 + .4 * Math.max(a.near, b.near)));
          }
          if (a.near) line(a, mouse, c, a.near * .5);
          if (a.hit > .05) dot(a.px, a.py, a.r + 7 * a.hit, c, .22 * a.hit);
          dot(a.px, a.py, a.r + a.near * 1.2 + a.hit * 1.5, c, Math.min(1, .5 + a.near * .4 + a.hit * .5));
        }
        if (!calm()) connect(now, colour);

        g.globalCompositeOperation = 'destination-out';
        if (frame++ % 6 === 0) readText();
        const off = scrollY - textY;
        g.fillStyle = 'rgba(0,0,0,.33)'; // four soft layers: about a fifth of the mesh is left behind words
        for (const pad of [26, 18, 11, 5]) { g.beginPath(); for (const q of text) g.rect(q.left - pad, q.top - off - pad * .7, q.width + pad * 2, q.height + pad * 1.4); g.fill(); }
        if (top > -FADE) { g.clearRect(0, 0, w, Math.max(0, top)); erase(top, top + FADE, 1, 0); }
        if (sky > 0 && sky < h + FADE) erase(sky - FADE, sky, 0, 1);
        if (end < h + FADE) { erase(end - FADE, end, 0, 1); g.clearRect(0, end, w, h); }
        g.globalCompositeOperation = 'source-over';

        const scene = fin.getBoundingClientRect(), on = scene.top <= 0 && scene.bottom > 0;
        if (on) { g2.clearRect(0, 0, cv2.width, cv2.height); g2.drawImage(cv, 0, -scene.top * d); }
      };
      const loop = now => {
        raf = 0; const on = from.getBoundingClientRect().top < innerHeight && to.getBoundingClientRect().bottom > 0; cv.hidden = !on;
        if (!on) return;
        draw(now);
        if (!calm()) raf = requestAnimationFrame(loop); // "Animations: off" keeps one still picture
      };
      const wake = () => { if (!raf) raf = requestAnimationFrame(loop); };
      addEventListener('scroll', wake, { passive: true });
      addEventListener('resize', () => { size(); wake(); });
      addEventListener('pointermove', e => { if (e.pointerType === 'mouse' && !calm()) mouse = { px: e.clientX, py: e.clientY }; }, { passive: true });
      root.addEventListener('pointerleave', () => { mouse = null; });
      to.querySelector('iframe').addEventListener('pointerenter', () => { mouse = null; }); // the form keeps the cursor to itself
      new MutationObserver(() => { if (calm()) { mouse = null; shots = []; } wake(); }).observe(root, { attributes: true, attributeFilter: ['class'] });
      size(); wake();
    });
  </script>

  <!-- Google Calendar booking button (popup) -->
  <link href="https://calendar.google.com/calendar/scheduling-button-script.css" rel="stylesheet">
  <script src="https://calendar.google.com/calendar/scheduling-button-script.js" async></script>
  <script>
    window.addEventListener('load', function(){
      const target = document.getElementById('cal-button-mount');
      if(target && window.calendar?.schedulingButton){ // blocked by an ad blocker? the plain link stays
        target.replaceChildren();
        calendar.schedulingButton.load({
          url: '{{ $page->calendarBookingUrl }}',
          color: '#D9300C',
          label: 'Book a call',
          target
        });
      }
    });
  </script>
</body>
</html>
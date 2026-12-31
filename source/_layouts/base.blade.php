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
  <link rel="icon" href='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text y=".9em" font-size="80">🚀</text></svg>'>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- IMPORTANT: relative path so it works under /portfolio/ -->
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body class="bg-neutral-50 text-neutral-900 selection:bg-brand-600/20 dark:bg-neutral-950 dark:text-neutral-100">
  @include('_partials.header')

  <main id="main">
    @yield('body')
  </main>

  @include('_partials.footer')

  <script>
    // Reveal-on-scroll (adds .inview when element enters viewport)
    document.addEventListener('DOMContentLoaded', () => {
      const els = document.querySelectorAll('[data-reveal]');
      els.forEach(el => el.classList.add('reveal'));
      const io = new IntersectionObserver((entries)=>{
        entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('inview'); });
      }, {threshold:.1, rootMargin:'0px 0px -10% 0px'});
      els.forEach(el => io.observe(el));
    });
  </script>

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

  <!-- Google Calendar booking button (popup) -->
  <link href="https://calendar.google.com/calendar/scheduling-button-script.css" rel="stylesheet">
  <script src="https://calendar.google.com/calendar/scheduling-button-script.js" async></script>
  <script>
    window.addEventListener('load', function(){
      const target = document.getElementById('cal-button-mount');
      if(target){
        calendar.schedulingButton.load({
          url: '{{ $page->calendarBookingUrl }}',
          color: '#D9300C',
          label: 'Book a call',
          target
        });
      }
    });
  </script>

  <!-- Smooth GPU slider (no flicker) -->
  <script>
    function slider({ count, interval = 5000 }) {
      return {
        i: 0, count, t: null, startX: null, track: null,
        init(){ this.track = this.$refs.track; this.play(); },
        play(){ this.stop(); this.t = setInterval(()=>this.next(), interval); },
        stop(){ if (this.t) clearInterval(this.t); },
        go(n){ this.i = (n + this.count) % this.count; this._translate(); this.play(); },
        next(){ this.go(this.i + 1); },
        prev(){ this.go(this.i - 1); },
        _translate(){ this.track.style.transform = `translate3d(-${this.i * 100}%,0,0)`; },
        onDown(e){ this.startX = (e.touches?.[0] || e).clientX; this.stop(); },
        onUp(e){
          const endX = (e.changedTouches?.[0] || e).clientX;
          const dx = endX - (this.startX ?? endX);
          if (dx > 40) this.prev(); else if (dx < -40) this.next();
          this.play(); this.startX = null;
        }
      }
    }
  </script>
</body>
</html>
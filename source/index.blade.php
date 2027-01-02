@extends('_layouts.base')

@section('body')
<!-- HERO + INTRO (portrait stays pinned while the text scrolls over it) -->
<section id="top" class="cine dark" data-cine>
  <div class="cine-stage" aria-hidden="true">
    <div class="cine-portrait"><img src="assets/img/hero-boss.webp" alt="" width="1152" height="864" fetchpriority="high"></div>
    <div class="cine-scrim"></div>
  </div>

  <div class="cine-flow">
    <div class="cine-hero wide">
      <div class="cine-copy">
        <p class="text-xs text-neutral-400">Hi there! This is</p>
        <p class="cine-name">Venancio <span class="text-neutral-400">Castillo</span></p>
        <h1 class="cine-title">
          <span class="sr-only">I build reliable systems for trading, web, and operations, so you get outcomes, not chaos.</span>
          <span aria-hidden="true">
            <span class="cine-line"><span>Reliable</span></span>
            <span class="cine-line"><span>systems for</span></span>
            <span class="cine-line cine-accent"><span data-rotate="Trading|Web|Operations">Trading</span></span>
          </span>
        </h1>
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="#contact" class="rounded-2xl bg-brand-600 px-5 py-3 text-sm font-medium text-white hover:bg-brand-500">Start a project</a>
          <a href="assets/docs/resume.pdf"
             download="Venancio_Castillo_Resume.pdf"
             target="_blank" rel="noopener"
             class="rounded-2xl border border-white/20 px-5 py-3 text-sm font-medium text-white hover:bg-white/10">Download résumé (PDF)</a>
        </div>
      </div>
      <div class="cine-side">
        <div>
          <ul>
            <li>Forex Trader</li>
            <li>Operator</li>
            <li>Trainer — Cebu, PH</li>
          </ul>
          <a href="#services">How can I help? <span aria-hidden="true">↓</span></a>
        </div>
        <p>
          So you get outcomes, not chaos. Full-stack operator (former COO) and profitable forex trader. I ship one-pagers,
          wire up automations, and coach teams—while running a disciplined, risk-first FX process.
        </p>
      </div>
    </div>

    <div class="cine-intro wide">
      <div>
        <p class="text-lg leading-snug">Numbers and tools<br>behind my work</p>
        @php
          // Checkerboard: '' = gap, [big, small] = number, 'slug' => logo
          $board = [
            ['8+', 'Years in ops & sales'], '', '', '',
            '', ['notion', 'Notion', 1], '', '',
            ['120+', 'Projects shipped'], '', ['zapier', 'Zapier', 1], '',
            '', ['MT4/5', 'EA & systems'], '', ['stripe', 'Stripe', 1],
            ['laravel', 'Laravel', 1], '', ['COO', 'Ops leadership & training'], '',
            '', ['github', 'GitHub', 1], '', ['asana', 'Asana', 1],
          ];
        @endphp
        <div class="cine-tiles">
          @foreach ($board as $t)
            @if (!$t)
              <div></div>
            @elseif (isset($t[2]))
              <div><img src="https://cdn.simpleicons.org/{{ $t[0] }}/a5a5aa" alt="" width="22" height="22" loading="lazy" onerror="this.remove()"><span>{{ $t[1] }}</span></div>
            @else
              <div><strong>{{ $t[0] }}</strong><span>{{ $t[1] }}</span></div>
            @endif
          @endforeach
        </div>
      </div>
      <div class="cine-text" data-lightup>
        <small>(Intro)</small>
        <p>Clients describe me as positive, driven, and curious. My focus is to keep you clear and creative while I turn goals into outcomes—delivering the right tools and better processes so work gets done more effectively and efficiently.</p>
        <p>As an entrepreneur and former Chief Operations Officer (three years), I understand what it takes to scale and why reliable day-to-day support matters. I’m currently applying the same systems mindset to forex, helping investors make their money work through disciplined processes.</p>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT ME: portrait stays while the four chapters pass and light up -->
<section id="forex" class="about wide">
  <div class="about-photo"><img src="assets/img/about-ven.webp" alt="Venancio Castillo Jr in a black dinner jacket and bow tie" width="960" height="1281" loading="lazy"></div>
  <div class="about-text">
    <h2 class="text-2xl md:text-3xl font-semibold">About me</h2>
    <p class="about-lead">I'm Ven. I've taught the class, worked the sales floor and run the company. Now I put all three to work for you.</p>
    <ol class="chapters">
      @foreach ([
        ['2015', 'Teacher', 'Head Instructor at Raintree English School. I taught English to groups of every level, designed the lessons, and became a Licensed Professional Teacher in 2016.'],
        ['2017', 'Salesman', 'Marketing Specialist for Nissan Gateway, Toyota and Honda Cebu. I handled a high volume of inquiries, kept deliveries on schedule, and earned repeat and referral business.'],
        ['2020', 'Operations chief', 'Three years as COO at Better Bound Advertising. I kept sales, production and IT on one timeline, set the quality checks, and wrote the SOPs and playbooks.'],
        ['2023', 'Owner', 'I ran my own school and office supply store from supplier to shelf, traded forex by the rules, and automated the routine checks.'],
        ['Now', 'Virtual assistant', 'I run calendars, inboxes and urgent requests for US-based clients across four time zones, and set up their ERP systems and Notion workspaces. I also coach forex traders, and build my own web apps with Claude Code.'],
      ] as $c)
        <li><span>{{ $c[0] }}</span><div><h3>{{ $c[1] }}</h3><p>{{ $c[2] }}</p></div></li>
      @endforeach
    </ol>
    <div class="about-end">
      <a href="assets/docs/resume.pdf" download="Venancio_Castillo_Resume.pdf" class="pill">Download résumé (PDF)</a>
      <details class="creed-more">
      <summary>Read my full story</summary>
      <div class="about-story">
        <p>Today I work with US-based clients as a freelance virtual assistant and operations systems consultant. I schedule appointments, sort the daily queue, solve urgent items fast and know when to escalate. I also build the systems behind the work: ERP, CRMs, SOP libraries, trackers and dashboards.</p>
        <p>I'm Venancio a.k.a Ven — a skilled and experienced course creator, social media manager, and operations-focused virtual assistant/chief of staff. With 8+ years of experience, I’ve partnered with online coaches, therapists, doctors, podcasters, public speakers, real-estate investors, fitness trainers, energy brokers, photographers, Airbnb hosts, authors, and entrepreneurs across many industries.</p>
        <p>My expertise spans online course creation, marketing &amp; SMM, website design &amp; deployment, digital launches, project management, podcast management, email campaigns, market research, graphic design, public relations, and a wide range of administrative tasks.</p>
        <p>On the operations side, I’ve led day-to-day execution across IT, Production, HR, and Sales—owning hiring and recruitment, service development (from design through production), tool selection and implementation, data security/compliance, and building the backbone of an organization: office setup and workflows, brand assets, KPIs, SOPs, and codes of conduct.</p>
        <p>On the sales side, I’ve directly overseen sales operations and worked closely with a Site Director/Center leadership to hit monthly, weekly, and daily KPIs. That includes pipeline hygiene, forecasting, lead routing, enablement (scripts, objection handling, cadences), incentive design, team coaching, and live dashboards—plus the operational follow-through that turns activity into revenue. Sales has been a core part of my career from the start, and I bring that builder’s mindset to every team I support.</p>
        <p>If you’re looking for an Executive Assistant/Chief of Staff who can run administration and operations—while keeping Sales on pace with its KPIs—I’d love to connect.</p>
      </div>
      </details>
    </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const io = new IntersectionObserver(es => es.forEach(e => e.target.classList.toggle('on', e.isIntersecting || e.boundingClientRect.top < 0)), { rootMargin: '0px 0px -38% 0px' });
      document.querySelectorAll('.chapters li').forEach(li => io.observe(li));
    });
  </script>
</section>

<!-- MISSION / VISION / HOW I CAN HELP -->
<section id="experience" class="mx-auto max-w-6xl px-4 py-20">
  <h2 class="text-2xl md:text-3xl font-semibold">Mission, Vision, Goals & Values</h2>
  <p class="mt-2 text-neutral-600 dark:text-neutral-300">
    A clear purpose, a calm process, and support that feels personal.
  </p>

  <!-- The Sit-Down: 75-second film. Wide file on computers, tall file on phones, chosen when Play is pressed -->
  <div class="film" data-film>
    <video playsinline preload="none" aria-label="The Sit-Down: a 75-second film of my mission, vision, goals and values"
           data-wide="assets/video/sit-down.mp4" data-tall="assets/video/sit-down-tall.mp4"></video>
    <button type="button" class="film-cover" aria-label="Play the film with sound, 75 seconds">
      <picture>
        <source media="(max-width: 767px)" srcset="assets/video/sit-down-tall.webp">
        <img src="assets/video/sit-down.webp" alt="" loading="lazy">
      </picture>
      <span class="film-title">Have<br>a seat.</span>
      <span class="film-play"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l13-7.5z" fill="currentColor"/></svg>Play with sound</span>
    </button>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const box = document.querySelector('[data-film]'), v = box.querySelector('video'), cover = box.querySelector('.film-cover');
      cover.addEventListener('click', () => {
        v.src = matchMedia('(max-width: 767px)').matches ? v.dataset.tall : v.dataset.wide;
        v.controls = true; box.classList.add('on'); v.play().catch(() => {}); v.focus({ preventScroll: true });
      });
      v.addEventListener('ended', () => { if (document.fullscreenElement) document.exitFullscreen(); v.controls = false; box.classList.remove('on'); });
      new IntersectionObserver(([e]) => { if (!e.isIntersecting && !document.fullscreenElement && !document.pictureInPictureElement) v.pause(); }).observe(box);
    });
  </script>

  <!-- The short version; the film tells the story, the full wording is under "Read more" -->
  <dl class="creed">
    <div><dt>Mission</dt><dd>Streamline operations, automate the routine, scale with confidence.</dd></div>
    <div><dt>Vision</dt><dd>A business that runs quietly, guided by metrics, not guesswork.</dd></div>
    <div><dt>Goals</dt><dd>Listen. Plan. Build. Measure.</dd></div>
  </dl>
  <ul class="suits" aria-label="Values">
    <li><svg class="red" viewBox="0 0 100 100" aria-hidden="true"><path d="M50 88 C18 62 6 44 6 28 C6 12 18 4 29 4 C39 4 47 10 50 19 C53 10 61 4 71 4 C82 4 94 12 94 28 C94 44 82 62 50 88Z" fill="currentColor"/></svg><b>Respect</b><span>I listen before I advise.</span></li>
    <li><svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 4 C70 26 94 40 94 60 C94 74 83 80 74 80 C65 80 58 76 54 69 C55 80 59 89 66 95 H34 C41 89 45 80 46 69 C42 76 35 80 26 80 C17 80 6 74 6 60 C6 40 30 26 50 4Z" fill="currentColor"/></svg><b>Discipline</b><span>The system beats the impulse.</span></li>
    <li><svg class="red" viewBox="0 0 100 100" aria-hidden="true"><path d="M50 2 C60 22 72 37 88 50 C72 63 60 78 50 98 C40 78 28 63 12 50 C28 37 40 22 50 2Z" fill="currentColor"/></svg><b>Proof</b><span>Numbers, not guesswork.</span></li>
    <li><svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 4 C63 4 72 13 72 25 C72 31 70 36 66 40 C71 37 75 36 79 36 C90 36 98 45 98 56 C98 68 89 76 78 76 C68 76 60 71 54 63 C55 77 59 88 67 95 H33 C41 88 45 77 46 63 C40 71 32 76 22 76 C11 76 2 68 2 56 C2 45 10 36 21 36 C25 36 29 37 34 40 C30 36 28 31 28 25 C28 13 37 4 50 4Z" fill="currentColor"/></svg><b>Discretion</b><span>What you share stays private.</span></li>
  </ul>

  <details class="creed-more">
  <summary>Read more</summary>
  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Mission -->
    <article class="rounded-2xl border border-black/10 dark:border-white/10 p-6 bg-white/70 dark:bg-neutral-900/70">
      <h3 class="font-semibold">Mission</h3>
      <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">
        Help entrepreneurs and small to large teams streamline operations, automate routine work, and scale with confidence. As an EA/Chief of Staff with COO experience, I manage calendars, projects, and cross-functional teams, implement the right tools and SOPs, and turn goals into measurable outcomes. I also coach new traders toward disciplined, system-first approaches to protect capital and avoid costly mistakes.
      </p>
    </article>

    <!-- Vision -->
    <article class="rounded-2xl border border-black/10 dark:border-white/10 p-6 bg-white/70 dark:bg-neutral-900/70">
      <h3 class="font-semibold">Vision</h3>
      <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">
        A resilient, data-driven business that grows from the ground up—clear workflows, smooth handoffs, and KPIs that Sales, IT, Production, and HR actually use. Clients feel cared for because operations run quietly and decisions are guided by metrics—not guesswork. For trading, a community of traders who stop system-hopping and commit to evidence-based strategies. Everyone has the space to do their best work.
      </p>
    </article>

    <!-- How I can help -->
    <article class="rounded-2xl border border-black/10 dark:border-white/10 p-6 bg-white/70 dark:bg-neutral-900/70">
      <h3 class="font-semibold">Goals & How I Help</h3>
      <ul class="mt-3 list-disc list-inside text-sm text-neutral-700 dark:text-neutral-300 space-y-1">
        <li>Listen & assess: Understand where you are today—processes, tools, KPIs, and constraints.</li>
        <li>Plan & prioritize: Co-design improvements with clear success metrics and timelines.</li>
        <li>Tools & automation: Recommend and implement CRMs/ERPs, dashboards, and automations; build and host an internal automation stack (from localhost to production).</li>
        <li>Web & launch assets: Deliver one-pager sites and microsites; handle deployment, SOPs, training, and handoff docs.</li>
        <li>Sales enablement: Set daily/weekly/monthly KPIs, coach the team, improve pipeline hygiene, forecasting, cadences, and live dashboards—partnering closely with the Site/Center Director.</li>
        <li>Executive support: Calendar/inbox, meeting prep, vendor and contract coordination, and cross-team follow-through.</li>
        <li>Security & governance: Define access roles, protect data, and document workflows.</li>
        <li>Measure & iterate: Track results, review dashboards, and adjust based on what the numbers show.</li>
        <li>Outcome: You focus on growth and your strengths; I take care of the rest—efficiently, reliably, and data-driven.</li>
      </ul>
    </article>
  </div>
  </details>
</section>

{{-- ===== PROJECTS (client-side JSON + Alpine slider) ===== --}}
<section id="projects" class="cases">
  @php
    // One line per project: [picture number, title, what it is, group]. The first six show before "Open all files".
    $cases = [
      [7,  'Business Proposal',                 'Tapping opportunities: the Better Bound Printing pitch deck', 'Design'],
      [2,  'Performance Evaluation',            'Thorough data-driven analysis: business study and report', 'Operations'],
      [5,  'Digital Marketing',                 'Creation and training: a digital consulting deck', 'Design'],
      [13, 'Code of Conduct',                   'Company rulebook for Better Bound', 'Operations'],
      [17, 'MT4 Custom EAs',                    'Expert advisors for MetaTrader 4', 'Trading'],
      [4,  'Author Guidelines',                 'Simple guide for authors', 'Design'],
      [10, 'Seasonal Project',                  'Seizing every opportunity: serenade event campaign', 'Design'],
      [8,  'Event Flyering',                    'Digital ads', 'Design'],
      [14, 'Sales Training',                    'Training deck and playbook', 'Operations'],
      [1,  'Hubstaff Documentation',            'Simple guide for staff', 'Operations'],
      [6,  'Business Outlook',                  'Thorough data-driven analysis', 'Operations'],
      [15, 'MT4 Currency Strength Indicator',   'Scores each currency pair in MetaTrader 4', 'Trading'],
      [16, 'MT4 Chart Indicator',               'Projected levels drawn on the chart in MetaTrader 4', 'Trading'],
      [11, 'Character Dossier: Unleashed',      'Creative pack', 'Design'],
      [12, 'Character Dossier: Sheperds of Destiny', 'Creative pack', 'Design'],
      [3,  'Author Pitch Deck',                 'Branding and design', 'Design'],
      [9,  'Graphic Design Options',            'Character design and creation', 'Design'],
    ];
    $groups = array_count_values(array_column($cases, 3));
  @endphp

  <div class="wide apps" data-apps>
    <h2 class="text-2xl md:text-3xl font-semibold">Apps I built with Claude</h2>

    <div class="app-screen">
      <div class="app-view app-film on">
        <video playsinline preload="none" poster="assets/video/academy.webp" src="assets/video/academy.mp4" aria-label="Don Fx Academy: a tour of a minute and 40 seconds"></video>
        <button type="button" class="film-play" aria-label="Watch the tour"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l13-7.5z" fill="currentColor"/></svg></button>
      </div>
      <div class="app-view"><img src="assets/img/apps/aliv.webp" alt="AliV: a video editor with ready-made styles, a preview and a timeline" loading="lazy"></div>
      <div class="app-view"><img src="assets/img/apps/performance.webp" alt="Don Fx Performance: balance curve, daily results and results by currency pair" loading="lazy"><small>Made-up trades</small></div>
      <div class="app-view"><img src="assets/img/apps/lotto.webp" alt="Don Lotto Study: real lotto draws compared with 10,000 simulated fair lotteries" loading="lazy"></div>
    </div>

    <div class="app-names" role="group" aria-label="Choose an app">
      @foreach ([
        ['Don Fx Academy', 'academy', 'A forex school that plays like a game.'],
        ['AliV', 'aliv', 'Drop in clips, pick a style, get a video.'],
        ['Don Fx Performance', 'performance', 'Every MetaTrader trade, live on one screen.'],
        ['Don Lotto Study', 'lotto', 'Is the lotto fair? 10,000 simulations answer.'],
      ] as $n => $a)
        <button type="button" aria-pressed="{{ $n ? 'false' : 'true' }}"><img src="assets/img/apps/logos/{{ $a[1] }}.svg" alt="" width="48" height="48"><strong>{{ $a[0] }}</strong><span>{{ $a[2] }}</span></button>
      @endforeach
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const box = document.querySelector('[data-apps]'), views = box.querySelectorAll('.app-view'), names = box.querySelectorAll('.app-names button');
        const v = box.querySelector('video'), play = box.querySelector('.film-play');
        names.forEach((b, n) => b.addEventListener('click', () => {
          names.forEach((x, i) => x.setAttribute('aria-pressed', i === n));
          views.forEach((x, i) => x.classList.toggle('on', i === n));
          if (n) v.pause();
        }));
        play.addEventListener('click', () => { play.hidden = true; v.controls = true; v.play(); v.focus(); });
        v.addEventListener('ended', () => { v.controls = false; v.load(); play.hidden = false; });
        new IntersectionObserver(([e]) => { if (!e.isIntersecting && !document.fullscreenElement && !document.pictureInPictureElement) v.pause(); }).observe(v);
        // Only one video talks at a time
        document.addEventListener('play', e => document.querySelectorAll('video').forEach(x => { if (x !== e.target) x.pause(); }), true);
      });
    </script>
  </div>

  <div class="wide">
    <div class="cases-head">
      <h2 class="text-2xl md:text-3xl font-semibold">Projects & Certificates</h2>
      <div class="show-tabs" role="group" aria-label="Filter projects">
        <button type="button" data-group="" aria-pressed="true">All <sup>{{ count($cases) }}</sup></button>
        @foreach ($groups as $g => $n)
          <button type="button" data-group="{{ $g }}" aria-pressed="false">{{ $g }} <sup>{{ $n }}</sup></button>
        @endforeach
      </div>
    </div>

    <ol class="case-list">
      @foreach ($cases as $n => $c)
        <li data-group="{{ $c[3] }}" @if ($n > 5) hidden @endif>
          <button type="button" class="case" data-case="{{ $n }}">
            <span class="case-no">{{ sprintf('%02d', $n + 1) }}.</span>
            <img src="assets/img/projects/case-{{ $c[0] }}.webp" alt="" loading="lazy">
            <strong>{{ $c[1] }}</strong>
            <span class="case-what">{{ $c[2] }}</span>
            <span class="case-kind">{{ $c[3] }}</span>
            <span class="case-go" aria-hidden="true">↗</span>
          </button>
        </li>
      @endforeach
    </ol>
    <button type="button" class="case-more" data-more>Open all {{ count($cases) }} files</button>

    <div class="cert">
      <button type="button" data-cert aria-label="Enlarge the EF SET English Certificate"><img src="assets/img/projects/case-18.webp" alt="EF SET English Certificate, Venancio Castillo, 63/100, C1 Advanced" width="900" height="766" loading="lazy"></button>
      <div>
        <p class="case-kind">Certificate</p>
        <h3>EF SET English Certificate</h3>
        <p>C1 Advanced, 63/100. Reading, listening, writing and speaking.</p>
      </div>
    </div>
  </div>

  <div class="case-peek" aria-hidden="true"><img src="assets/img/projects/case-7.webp" alt="" loading="lazy"></div>

  <dialog class="file" aria-labelledby="file-title">
    <div class="file-tab"><span data-f="no"></span></div>
    <div class="file-body">
      <div class="file-photo"><img alt=""></div>
      <div class="file-notes">
        <p class="case-kind" data-f="kind"></p>
        <h3 id="file-title" data-f="title"></h3>
        <p data-f="what"></p>
        <a href="#contact" data-close>Start a project like this</a>
        <div class="file-nav">
          <button type="button" data-step="-1" aria-label="Previous file">‹</button>
          <button type="button" data-step="1" aria-label="Next file">›</button>
          <button type="button" data-close>Close file</button>
        </div>
      </div>
    </div>
  </dialog>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const box = document.getElementById('projects'), rows = [...box.querySelectorAll('.case')], items = rows.map(r => r.parentNode);
      const tabs = [...box.querySelectorAll('.show-tabs button')], more = box.querySelector('[data-more]');
      const peek = box.querySelector('.case-peek'), peekImg = peek.firstElementChild, file = box.querySelector('.file');
      const f = k => file.querySelector(`[data-f="${k}"]`), calm = () => document.documentElement.classList.contains('calm');
      let group = '', open = false, at = 0;

      const list = () => {
        items.forEach((li, i) => { li.hidden = group ? li.dataset.group !== group : !open && i > 5; });
        more.hidden = !!group || open;
        tabs.forEach(t => t.setAttribute('aria-pressed', t.dataset.group === group));
      };
      tabs.forEach(t => t.addEventListener('click', () => { group = t.dataset.group; list(); }));
      more.addEventListener('click', () => { open = true; list(); rows[6].focus({ preventScroll: true }); });

      // Fetch the pictures as the section comes near, so hovering is instant
      new IntersectionObserver(([e], io) => {
        if (!e.isIntersecting) return;
        io.disconnect(); rows.forEach(r => { r.querySelector('img').loading = 'eager'; new Image().src = r.querySelector('img').src; });
      }, { rootMargin: '600px' }).observe(box);

      // Picture that follows the mouse
      let x = 0, y = 0, tx = 0, ty = 0, raf = 0;
      const glide = () => {
        const k = calm() ? 1 : .16; x += (tx - x) * k; y += (ty - y) * k;
        peek.style.transform = `translate(${x}px,${y}px) translate(-50%,-50%) rotate(${Math.max(-7, Math.min(7, (tx - x) * .05))}deg)`;
        raf = peek.classList.contains('on') || Math.abs(tx - x) > .5 ? requestAnimationFrame(glide) : 0;
      };
      const aim = (r, e) => { // just under the row, or above it near the bottom of the screen, so the row stays readable
        const w = peek.offsetWidth / 2 + 12, h = peek.offsetHeight / 2 + 10, b = r.getBoundingClientRect();
        tx = Math.min(innerWidth - w, Math.max(w, e.clientX + w * .6));
        ty = b.bottom + h * 2 < innerHeight ? b.bottom + h : b.top - h;
      };
      rows.forEach(r => {
        r.addEventListener('pointerenter', e => {
          if (e.pointerType !== 'mouse') return;
          peekImg.src = r.querySelector('img').src;
          aim(r, e);
          if (!peek.classList.contains('on')) { x = tx; y = ty + 30; }
          peek.classList.add('on'); if (!raf) raf = requestAnimationFrame(glide);
        });
        r.addEventListener('pointermove', e => {
          aim(r, e);
        });
        r.addEventListener('pointerleave', () => peek.classList.remove('on'));
      });
      addEventListener('scroll', () => peek.classList.remove('on'), { passive: true });

      // Opened file
      const fill = i => {
        at = i; const r = rows[i], img = file.querySelector('.file-photo img');
        img.src = r.querySelector('img').src; img.alt = r.querySelector('strong').textContent;
        f('no').textContent = 'Case file ' + String(i + 1).padStart(2, '0');
        f('kind').textContent = r.querySelector('.case-kind').textContent;
        f('title').textContent = r.querySelector('strong').textContent;
        f('what').textContent = r.querySelector('.case-what').textContent;
        file.classList.remove('cert-view', 'in'); void file.offsetWidth; file.classList.add('in');
      };
      const step = d => {
        if (file.classList.contains('cert-view')) return;
        const pool = rows.map((_, i) => i).filter(i => !group || items[i].dataset.group === group);
        fill(pool[(pool.indexOf(at) + d + pool.length) % pool.length]);
      };
      rows.forEach((r, i) => r.addEventListener('click', () => { peek.classList.remove('on'); fill(i); file.showModal(); }));
      box.querySelector('[data-cert]').addEventListener('click', () => {
        const c = box.querySelector('.cert'), img = file.querySelector('.file-photo img');
        img.src = c.querySelector('img').src; img.alt = c.querySelector('img').alt;
        f('no').textContent = 'Certificate'; f('kind').textContent = 'EF SET';
        f('title').textContent = c.querySelector('h3').textContent; f('what').textContent = c.querySelector('div p:last-child').textContent;
        file.classList.remove('in'); file.classList.add('cert-view'); void file.offsetWidth; file.classList.add('in'); file.showModal();
      });
      file.querySelectorAll('[data-step]').forEach(b => b.addEventListener('click', () => step(+b.dataset.step)));
      file.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', () => file.close()));
      file.addEventListener('click', e => { if (e.target === file) file.close(); });
      file.addEventListener('keydown', e => { if (e.key === 'ArrowRight') step(1); if (e.key === 'ArrowLeft') step(-1); });
    });
  </script>
</section>
{{-- ===== /PROJECTS ===== --}}

<!-- TOOLS / SKILLS (logos) -->
<section id="skills" class="show">
  <div class="show-head wide">
    <h2 class="text-2xl md:text-3xl font-semibold">Tools I use</h2>
    <p class="mt-2 text-neutral-600 dark:text-neutral-300">
      My stack for planning, trading, dev, ops, integration, automation and content.
    </p>
  </div>

  @php
    // Order roughly by day-to-day usability / frequency
    $tools = [
     // Planning / AI
    ['Claude',              'claude',            '#D97757'],
    ['Claude Code',         'claude',            '#D97757'],
    ['Claude connectors (MCP)', 'anthropic',     '#D97757'],
    ['HyperFrames (video from code)', null,      '#E6340F', 'HF'],
    ['Kokoro (AI voice)',   null,                '#8B5CF6', 'Ko'],
    ['Notion',              'notion',            '#000000'],
    ['ClickUp',             'clickup',           '#7C3AED'],
    ['ChatGPT / OpenAI',    null,                '#10A37F', 'AI'],
    ['Gamma (AI)',          null,                '#7C3AED', 'GM'],
    ['Whisper (transcription)', null,            '#10A37F', 'Wh'],

    // Project & task management
    ['Trello',              'trello',            '#0079BF'],
    ['Asana',               'asana',             '#F06A6A'],

    // Automation
    ['Zapier',              'zapier',            '#FF4A00'],
    ['Google Apps Script',  null,                '#34A853', 'GAS'],
    ['Make (Integromat)',   'make',              '#FF4A00'],
    ['n8n',                 'n8n',               '#00BFA5'],
    ['Pipedream',           null,                '#00C4CC', 'Pd'],

    // Platforms
    ['Google Workspace',    'google',            '#4285F4'],
    ['Microsoft 365',       null,                '#F25022', 'MS'],

    // Trading / payments
    ['MetaTrader 4/5',      null,                '#10B981', 'MT'],
    ['Stripe',              'stripe',            '#635BFF'],
    ['Wise',                'wise',              '#22C55E'],
    ['Payoneer',            'payoneer',          '#FF4800'],
    ['PayPal',              'paypal',            '#00457C'],

    // Dev
    ['Visual Studio Code',  null,                '#007ACC', 'VS'],
    ['Python',              'python',            '#3776AB'],
    ['JavaScript',          'javascript',        '#B59B00'],
    ['MQL4 / MQL5',         null,                '#10B981', 'MQL'],
    ['Laravel',             'laravel',           '#FF2D20'],
    ['Laravel Herd',        null,                '#FF2D20', 'LH'],
    ['Tailwind',            'tailwindcss',       '#06B6D4'],
    ['Alpine.js',           'alpinedotjs',       '#77C1D2'],
    ['Node.js',             'nodedotjs',         '#339933'],
    ['MySQL',               'mysql',             '#4479A1'],
    ['phpMyAdmin',          'phpmyadmin',        '#6C78AF'], 
    ['Git',                 'git',               '#F05032'],
    ['GitHub',              'github',            '#181717'],
    ['Docker',              'docker',            '#2496ED'],
    ['Vercel',              'vercel',            '#000000'],
    ['Netlify',             'netlify',           '#00C7B7'],
    ['DigitalOcean',        'digitalocean',      '#0080FF'],
    ['AWS (Amazon Web Services)', null,          '#FF9900', 'AWS'],
    ['Google Cloud Platform', 'googlecloud',     '#4285F4'],
    ['Firebase',            'firebase',          '#FFCA28'],
    ['Postman',             'postman',           '#FF6C37'],
    ['GitHub Actions',      'githubactions',     '#2088FF'],

    // Remote & support / comms
    ['RingCentral',         null,                '#FF7A00', 'RC'],
    ['Slack',               null,                '#E01E5A', 'Sl'],
    ['Discord',             'discord',           '#5865F2'],
    ['Zoom',                'zoom',              '#2D8CFF'],
    ['Google Meet',         'googlemeet',        '#34A853'],
    ['Microsoft Teams',     null,                '#6264A7', 'T'],
    ['WhatsApp',            'whatsapp',          '#25D366'],
    ['Telegram',            'telegram',          '#0088CC'],
    ['Viber',               'viber',             '#59267C'],
    ['Facebook Messenger',  'messenger',         '#0084FF'],
    ['Google Chat',         'googlechat',        '#34A853'],
    ['Microsoft Outlook',   null,                '#0078D4', 'Ms'],
    ['MS Remote Desktop',   null,                '#0078D4', 'RD'],
    ['TeamViewer',          'teamviewer',        '#0E8EE9'],
    ['AnyDesk',             'anydesk',           '#EF233C'],

    // Design / content & site builders
    ['Figma',               'figma',             '#F24E1E'],
    ['Webflow',             'webflow',           '#4353FF'],
    ['TailGrids',           null,                '#06B6D4', 'TG'],
    ['SVGs',                null,                '#FFB13B', 'SVG'],
    ['LottieFiles',         'lottiefiles',       '#FF6F61'],
    ['Adobe Illustrator',   null,                '#FF9A00', 'Ai'],
    ['Adobe After Effects', null,                '#9999FF', 'Ae'],
    ['Adobe InDesign',      null,                '#FF3366', 'Id'],
    ['SVGator',             null,                '#FFB13B', 'SG'],
    ['Shapr3D',             null,                '#08A0F7', 's3D'],
    ['Adobe Photoshop',     null,                '#31A8FF', 'Ps'],
    ['Premiere Pro',        null,                '#9999FF', 'Pr'],
    ['CapCut',              null,                '#c3ccddff', 'CC'],
    ['Canva',               null,                '#00C4CC', 'Ca'],
    ['Prezi',               'prezi',             '#3181FF'],

    // Learning
    ['Udemy',               'udemy',             '#A435F0'],

    // Ops / CRM / time
    ['HighLevel (CRM)',     null,                '#2563EB', 'HL'],
    ['HubSpot',             'hubspot',           '#FF7A59'],
    ['Hubstaff',            null,                '#00AEF0', 'Hs'],
    ['Time Doctor',         null,                '#F25A2B', 'TD'],
    ['Lead gen workflows',  null,                '#A78BFA', 'LG'],
    ['CRM/ERP config',      null,                '#F59E0B', 'CE'],
    ];
  @endphp

  @php
    // Each act starts at the tool named here and runs until the next one
    $starts = ['Claude' => 'Planning & AI', 'Zapier' => 'Automation', 'MetaTrader 4/5' => 'Trading & payments', 'Visual Studio Code' => 'Development',
               'RingCentral' => 'Communication', 'Figma' => 'Design & content', 'Udemy' => 'Learning & operations'];
    $acts = [];
    foreach ($tools as $t) { if (isset($starts[$t[0]])) $act = $starts[$t[0]]; $acts[$act][] = $t; }
  @endphp

  <div class="show-tabs wide" role="group" aria-label="Tool groups">
    @foreach (array_keys($acts) as $n => $act)
      <button type="button" data-act="{{ $n }}" aria-pressed="{{ $n ? 'false' : 'true' }}">{{ $act }}</button>
    @endforeach
  </div>

  <div class="stage" data-stage>
    <div class="beam b1" aria-hidden="true"></div>
    <div class="beam b2" aria-hidden="true"></div>
    <div class="beam b3" aria-hidden="true"></div>
    <div class="plinth" aria-hidden="true"><i></i><b></b><u></u></div>
    <div class="star" aria-hidden="true"></div>
    @foreach (array_values($acts) as $n => $list)
      @foreach ($list as $t)
        <button type="button" class="tok" data-act="{{ $n }}" data-name="{{ $t[0] }}" aria-label="{{ $t[0] }}" style="--c:{{ $t[2] }}" hidden>
          @if ($t[1])<img src="https://cdn.simpleicons.org/{{ $t[1] }}/ffffff" alt="" width="30" height="30" draggable="false">@else<span>{{ $t[3] ?? '•' }}</span>@endif
        </button>
      @endforeach
    @endforeach
  </div>

  <div class="show-name wide">
    <button type="button" data-turn="-1" aria-label="Previous tool">‹</button>
    <p><strong data-star-name></strong><span data-star-pos></span></p>
    <button type="button" data-turn="1" aria-label="Next tool">›</button>
  </div>

  <details class="show-all wide">
  <summary>See all {{ count($tools) }} tools</summary>
  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @foreach ($tools as $t)
      @php
        [$name, $slug, $hex, $fallback] = [$t[0], $t[1] ?? null, $t[2] ?? '#e5e7eb', $t[3] ?? null];
      @endphp
      <div
        class="group flex items-center gap-3 rounded-xl border px-3 py-2
               bg-white/70 dark:bg-neutral-900/70 border-black/10 dark:border-white/10
               hover:-translate-y-0.5 transition shadow-sm hover:shadow"
        style="box-shadow: 0 0 0 1px {{ $hex }}22 inset;"
      >
        @if ($slug)
          <img
            src="https://cdn.simpleicons.org/{{ $slug }}/ffffff"
            alt="{{ $name }} logo"
            class="h-5 w-5 rounded"
            style="background-color: {{ $hex }}"
            loading="lazy"
          />
        @else
          <div class="h-5 w-5 grid place-items-center rounded text-[10px] font-semibold"
               style="background-color: {{ $hex }}; color: #0b1220">
            {{ $fallback ?? '•' }}
          </div>
        @endif
        <span class="text-sm text-neutral-800 dark:text-neutral-200">{{ $name }}</span>
      </div>
    @endforeach
  </div>
  </details>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const stage = document.querySelector('[data-stage]'), star = stage.querySelector('.star');
      const tabs = [...document.querySelectorAll('#skills .show-tabs button')], all = [...stage.querySelectorAll('.tok')];
      const nameEl = document.querySelector('[data-star-name]'), posEl = document.querySelector('[data-star-pos]');
      const calm = () => document.documentElement.classList.contains('calm');
      let set = [], turn = 0, goal = 0, front = -1, raf = 0, seen = false, held = false, rest = 0, drag = null, moved = false;

      const draw = () => {
        const w = stage.clientWidth, n = set.length;
        const rx = Math.min(w * .4, 430, Math.max(260, innerHeight * .47)), ry = rx * .3, size = w < 640 ? 46 : 66;
        stage.style.setProperty('--rx', rx + 'px');
        set.forEach((el, i) => {
          const a = (i - turn) / n * Math.PI * 2, depth = (Math.cos(a) + 1) / 2; // 1 = front
          el.style.transform = `translate(-50%,-100%) translate(${Math.sin(a) * rx}px,${Math.cos(a) * ry}px) scale(${.55 + depth * .6})`;
          el.style.zIndex = Math.round(depth * 20) + (depth > .5 ? 10 : 0);
          el.style.setProperty('--d', depth.toFixed(3));
          el.style.width = el.style.height = size + 'px';
        });
        const f = ((Math.round(goal) % n) + n) % n; // where it will stop, so tools passing by don't flash
        if (f !== front) {
          front = f;
          set.forEach((el, i) => el.classList.toggle('lit', i === f));
          const el = set[f];
          star.style.setProperty('--c', el.style.getPropertyValue('--c'));
          star.replaceChildren(el.firstElementChild.cloneNode(true));
          star.classList.remove('in'); void star.offsetWidth; star.classList.add('in');
          nameEl.textContent = el.dataset.name;
          posEl.textContent = `${tabs[+el.dataset.act].textContent} · ${f + 1} of ${n}`;
        }
      };
      const loop = () => {
        turn += (goal - turn) * (calm() ? 1 : .09);
        if (Math.abs(goal - turn) < .002) turn = goal;
        draw();
        raf = turn === goal ? 0 : requestAnimationFrame(loop);
      };
      const go = to => { goal = to; rest = Date.now(); if (!raf) raf = requestAnimationFrame(loop); };
      const show = act => {
        tabs.forEach((t, i) => t.setAttribute('aria-pressed', i === act));
        all.forEach(el => { el.hidden = +el.dataset.act !== act; });
        set = all.filter(el => !el.hidden); front = -1; goal = 0; turn = calm() ? 0 : -1.5; go(0);
      };

      tabs.forEach((t, i) => t.addEventListener('click', () => { show(i); t.parentNode.scrollTo({ left: t.offsetLeft - 60, behavior: 'smooth' }); }));
      document.querySelectorAll('[data-turn]').forEach(b => b.addEventListener('click', () => go(Math.round(goal) + +b.dataset.turn)));
      all.forEach(el => el.addEventListener('click', e => {
        if (moved && e.detail) return; // end of a drag; keyboard presses have detail 0
        const n = set.length; let step = (set.indexOf(el) - Math.round(goal)) % n;
        if (step > n / 2) step -= n; if (step < -n / 2) step += n;
        go(Math.round(goal) + step);
      }));
      stage.addEventListener('pointerdown', e => { drag = { x: e.clientX, at: goal }; moved = false; });
      addEventListener('pointermove', e => {
        if (!drag) return;
        const dx = e.clientX - drag.x;
        if (Math.abs(dx) > 6) moved = true;
        if (moved) go(drag.at - dx / (stage.clientWidth * .8) * set.length * .5);
      });
      const drop = () => { if (drag && moved) go(Math.round(goal)); drag = null; };
      addEventListener('pointerup', drop); addEventListener('pointercancel', drop);
      stage.addEventListener('pointerenter', e => { held = e.pointerType === 'mouse'; });
      stage.addEventListener('pointerleave', () => { held = false; });
      new IntersectionObserver(([e]) => { seen = e.isIntersecting; }, { threshold: .3 }).observe(stage);
      setInterval(() => { if (seen && !held && !drag && !document.hidden && !calm() && Date.now() - rest > 2600) go(Math.round(goal) + 1); }, 400);
      addEventListener('resize', draw);
      show(0);
    });
  </script>
</section>

<!-- SERVICES: native <details>, one open at a time. Computers show the open one as a sheet beside the list, phones open it in place -->
<section id="services" class="deals wide">
  @php
    // One entry per service: [name, short line, what I do, what you get]
    $deals = [
      ['Websites & one-pagers', 'Fast, responsive, SEO-ready pages with clean copy and analytics.',
        ['Tailwind / Alpine / React builds', 'Accessibility & performance passes', 'Custom domains, DNS & HTTPS'],
        ['1–3 page responsive site', 'Analytics + Search Console wired', 'Deployment guide & hand-off', '30-day post-launch support']],
      ['Custom web apps with AI', 'Your idea turned into a working app, built with Claude Code and checked by a person.',
        ['Plan the screens and the rules', 'Build and test with Claude Code', 'Connect your data and tools'],
        ['A working app, not a mock-up', 'A plain-words user guide', 'A walkthrough for your team', 'Fixes after launch']],
      ['Forex coaching', 'Beginner to advanced. A rules-based system: plan, execute, record, review.',
        ['Risk management & psychology', 'Setups, journaling & reviews', 'Accountability & trade feedback'],
        ['Weekly 60-min sessions', 'Personal trading plan (PDF)', 'Notion/Sheets journal templates', 'Progress summary every 2 weeks']],
      ['Forex EAs & automation', 'For MetaTrader 4 and 5. Automate entries and exits, alerts, break-even, trailing stops and risk.',
        ['Strategy inputs & logic design', 'Backtests & optimization', 'Install + VPS recommendations'],
        ['Inputs doc & risk presets', 'Backtest/optimization report', 'Install & usage guide', '2-week support window']],
      ['Operations & training', 'Playbooks, SOPs and team training for delivery, from a former COO.',
        ['Sales & service workflows', 'KPI dashboards & cadences', 'Team enablement & onboarding'],
        ['SOP pack + checklists', 'Dashboard starter (Sheets/Notion)', 'Training deck & recordings', '90-day rollout roadmap']],
      ['Lead gen & social', 'Inbound + outbound workflows and content engines.',
        ['Funnels, CRMs & auto-DMs', 'Campaign planning & copy', 'Reporting & QA loops'],
        ['4-week content calendar', 'Funnel map + CRM stages', '10 DM/email scripts', 'Weekly metrics snapshot']],
      ['Design, photo & video', 'Clean brand pieces and edits for web & social.',
        ['Photoshop, Premiere Pro, CapCut & Canva', 'Thumbnails, reels & promos', 'Brand kits & templates'],
        ['Mini brand kit (fonts/colors)', '10 social templates', '5 edited assets (reels/thumbs)', 'Web-ready export pack']],
      ['Business coaching', 'For the Philippines. From permits to operations and go-to-market basics.',
        ['Entity setup guidance', 'Vendor & budget planning', 'Go-to-market plan: offers, channels, operations'],
        ['Setup checklist', 'Budget & vendor sheet', 'Go-to-market outline', 'Reusable doc templates']],
      ['Executive assistant', 'Inbox, calendar, travel, research, and follow-ups.',
        ['Email triage & scheduling', 'Notes, docs & slides', 'Client comms & follow-ups'],
        ['Inbox rules & labels', 'Meeting notes template', 'Travel booking checklist', 'Weekly status report']],
    ];
  @endphp
  <h2 class="text-2xl md:text-3xl font-semibold">What I can achieve for you</h2>
  <p class="mt-2 text-neutral-600 dark:text-neutral-300">Pick what you need. The terms are on the table.</p>

  <div class="deal-list">
    @foreach ($deals as $n => $d)
      <details name="deal" @if (!$n) open @endif>
        <summary>{{ $d[0] }}</summary>
        <div class="deal">
          <svg class="seal" viewBox="0 0 100 100" aria-hidden="true"><path d="M50 3c7 0 9 5 15 7s12 0 17 5 3 11 6 17 9 9 9 17-6 10-8 16-1 13-7 18-11 3-17 6-9 8-16 8-10-6-16-8-13-1-18-7-3-11-6-17-6-9-6-16 6-10 8-16 1-13 6-18 11-3 17-6 9-6 16-6z"/><circle cx="50" cy="50" r="33"/><text x="50" y="61" text-anchor="middle">VC</text></svg>
          <h3>{{ $d[0] }}</h3>
          <p>{{ $d[1] }}</p>
          <div class="deal-terms">
            <div><h4>What I do</h4><ul>@foreach ($d[2] as $x)<li>{{ $x }}</li>@endforeach</ul></div>
            <div><h4>What you get</h4><ul>@foreach ($d[3] as $x)<li>{{ $x }}</li>@endforeach</ul></div>
          </div>
          <a href="#contact" class="pill">Let's make a deal</a>
        </div>
      </details>
    @endforeach
  </div>
  <script>
    // Older browsers don't know "one open at a time" yet
    document.querySelectorAll('.deal-list details').forEach(d => d.addEventListener('toggle', () => { if (d.open) document.querySelectorAll('.deal-list details[open]').forEach(x => { if (x !== d) x.open = false; }); }));
    // On computers the sheet beside the list is never empty: clicking the open service keeps it open
    document.querySelectorAll('.deal-list summary').forEach(s => s.addEventListener('click', e => { if (s.parentNode.open && matchMedia('(min-width:900px)').matches) e.preventDefault(); }));
  </script>
</section>

<!-- CONTACT -->
<section class="sunrise">
  <span id="contact" class="sunrise-at"></span>
  <div class="fin">
    <div class="fin-sky"></div>
    <div class="fin-mail marquee" aria-hidden="true">
      <div>@for ($n = 0; $n < 6; $n++)<span>{!! str_replace('@', '<b>&#64;</b>', $page->email) !!}</span>@endfor</div>
    </div>
    <div class="fin-black"></div>
    <div class="fin-chair"><img src="assets/img/hero-boss.webp" alt="" width="1152" height="864" loading="lazy"></div>
    <img src="assets/img/contact-boss.webp" alt="Venancio Castillo Jr" width="500" height="830" class="fin-man" loading="lazy">
    <div class="fin-copy wide">
      <div class="fin-links">
        <b>Work</b>
        <a href="https://github.com/my-resume-site">GitHub</a>
        <a href="assets/docs/resume.pdf" download="Venancio_Castillo_Resume.pdf">Résumé</a>
        <b>Contact me</b>
        <a href="mailto:{{ $page->email }}">Email</a>
        <a href="{{ $page->whatsAppUrl }}">WhatsApp</a>
        <a href="{{ $page->calendarBookingUrl }}" target="_blank" rel="noopener">Book a call</a>
        <p>Got a project in mind?</p>
        <h2>Let's take your business to the next level.</h2>
      </div>
      <div class="fin-say">
        <div data-lightup="rise">
          <p>Having me means you can focus on your strengths while I take care of the weaknesses holding you back.</p>
          <p>I can run administration and operations—while keeping Sales on pace with its KPIs.</p>
        </div>
        <div class="fin-cta">
          <a href="mailto:{{ $page->email }}?subject=Project%20inquiry&body=Hi%20Venancio,%0A%0AWhat%20do%20you%20need:">Email me</a>
          <a href="{{ $page->whatsAppUrl }}">WhatsApp</a>
        </div>
      </div>
    </div>
    <div class="fin-end wide fin-off">
      <p>Got a project in mind?</p>
      <p class="cine-title">Let's <span class="cine-accent">talk</span></p>
    </div>
  </div>
</section>

<section id="intake" class="intake">
  <div class="mx-auto max-w-6xl px-4 pt-16 pb-20">
    <h2 class="text-2xl font-semibold">Discovery Form</h2>
    <p class="mt-2 text-neutral-400">Short intake (≈3–5 min)</p>
    <div class="mt-8">
      <iframe src="{{ $page->formEmbedSrc }}" title="Discovery form" width="100%" height="1600" frameborder="0" marginheight="0" marginwidth="0">
        Loading…
      </iframe>
    </div>
  </div>
</section>
@endsection
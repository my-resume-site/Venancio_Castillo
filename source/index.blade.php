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
        <p>As an entrepreneur and former Chief Operations Officer (four years), I understand what it takes to scale and why reliable day-to-day support matters. I’m currently applying the same systems mindset to forex, helping investors make their money work through disciplined processes.</p>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT ME -->
<section id="forex" class="mx-auto max-w-6xl px-4 py-20">
  <div class="relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-white/70 dark:bg-neutral-900/70 p-6 md:p-10">
    <!-- soft glow decoration -->
    <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-brand-600/15 blur-3xl"></div>

    <div class="grid md:grid-cols-2 items-center gap-8 md:gap-12">
      <!-- copy -->
      <div data-reveal>
        <h2 class="text-2xl md:text-3xl font-semibold">About me</h2>

        <!-- justified paragraphs with comfy spacing -->
        <div class="mt-3 text-neutral-600 dark:text-neutral-300 text-justify leading-relaxed space-y-6 [hyphens:auto]">
          <p>I'm Venancio a.k.a Ven — a skilled and experienced course creator, social media manager, and operations-focused virtual assistant/chief of staff. With 8+ years of experience, I’ve partnered with online coaches, therapists, doctors, podcasters, public speakers, real-estate investors, fitness trainers, energy brokers, photographers, Airbnb hosts, authors, and entrepreneurs across many industries.</p>

          <p>My expertise spans online course creation, marketing &amp; SMM, website design &amp; deployment, digital launches, project management, podcast management, email campaigns, market research, graphic design, public relations, and a wide range of administrative tasks.</p>

          <p>On the operations side, I’ve led day-to-day execution across IT, Production, HR, and Sales—owning hiring and recruitment, service development (from design through production), tool selection and implementation, data security/compliance, and building the backbone of an organization: office setup and workflows, brand assets, KPIs, SOPs, and codes of conduct.</p>

          <p>On the sales side, I’ve directly overseen sales operations and worked closely with a Site Director/Center leadership to hit monthly, weekly, and daily KPIs. That includes pipeline hygiene, forecasting, lead routing, enablement (scripts, objection handling, cadences), incentive design, team coaching, and live dashboards—plus the operational follow-through that turns activity into revenue. Sales has been a core part of my career from the start, and I bring that builder’s mindset to every team I support.</p>

          <p>If you’re looking for an Executive Assistant/Chief of Staff who can run administration and operations—while keeping Sales on pace with its KPIs—I’d love to connect.</p>
        </div>

        <!-- <ul class="mt-5 space-y-2 text-sm text-neutral-700 dark:text-neutral-300">
          <li>• <span class="font-medium">Sales &amp; communication:</span> English-first client work, training, and playbooks.</li>
          <li>• <span class="font-medium">Ops &amp; systems:</span> CRM/ERP workflows, automations, SOPs.</li>
          <li>• <span class="font-medium">Forex:</span> rules-based process, journaling, MT4/5 EAs.</li>
          <li>• <span class="font-medium">Design &amp; content:</span> Canva/Adobe, decks, brand refreshes.</li>
        </ul> -->

        <div class="mt-6 flex flex-wrap gap-3">
          <a
            href="assets/docs/resume.pdf"
            download
            class="rounded-2xl border border-black/10 dark:border-white/10 px-5 py-3 text-sm font-medium hover:bg-black/5 dark:hover:bg-white/10"
          >Download résumé (PDF)</a>
        </div>
      </div>

      <!-- sticky portrait (follows on scroll) -->
      <div class="md:sticky md:top-24 self-start md:justify-self-end" data-reveal>
        <img
          src="assets/img/about-portrait.jpg"
          alt="Venancio Castillo Jr"
          width="960" height="1280"
          class="w-full max-w-sm md:max-w-md aspect-[3/4] object-cover rounded-2xl border border-black/10 dark:border-white/10 shadow-xl ring-1 ring-black/5 dark:ring-white/10"
        />
      </div>
    </div>
  </div>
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

  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Mission -->
    <article data-reveal class="rounded-2xl border border-black/10 dark:border-white/10 p-6 bg-white/70 dark:bg-neutral-900/70">
      <h3 class="font-semibold">Mission</h3>
      <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">
        Help entrepreneurs and small to large teams streamline operations, automate routine work, and scale with confidence. As an EA/Chief of Staff with COO experience, I manage calendars, projects, and cross-functional teams, implement the right tools and SOPs, and turn goals into measurable outcomes. I also coach new traders toward disciplined, system-first approaches to protect capital and avoid costly mistakes.
      </p>
    </article>

    <!-- Vision -->
    <article data-reveal class="rounded-2xl border border-black/10 dark:border-white/10 p-6 bg-white/70 dark:bg-neutral-900/70">
      <h3 class="font-semibold">Vision</h3>
      <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">
        A resilient, data-driven business that grows from the ground up—clear workflows, smooth handoffs, and KPIs that Sales, IT, Production, and HR actually use. Clients feel cared for because operations run quietly and decisions are guided by metrics—not guesswork. For trading, a community of traders who stop system-hopping and commit to evidence-based strategies. Everyone has the space to do their best work.
      </p>
    </article>

    <!-- How I can help -->
    <article data-reveal class="rounded-2xl border border-black/10 dark:border-white/10 p-6 bg-white/70 dark:bg-neutral-900/70">
      <h3 class="font-semibold">Goals & How I Help</h3>
      <!-- <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300">
        I have sat as (COO), trained sales and support teams, and built
        practical tools—webpages, CRM/ERP flows, and MT4/5 EAs. I will listen first, design
        a simple plan, and ship improvements you can feel: faster pages, clearer workflows,
        and a repeatable trading/process rhythm you can trust.
      </p> -->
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
      <!-- <div class="mt-5 flex flex-wrap gap-3">
        <a href="#contact" class="rounded-2xl bg-brand-600 px-5 py-3 text-sm font-medium text-white hover:bg-brand-500">Let us work together</a>
        <a href="mailto:{{ $page->email }}" class="rounded-2xl border border-black/10 dark:border-white/10 px-5 py-3 text-sm font-medium hover:bg-black/5 dark:hover:bg-white/10">Email me</a>
      </div> -->
    </article>
  </div>

  <h3 class="aces-head">The values I play by</h3>
  <ul class="aces">
    <li class="ace ace-red">
      <svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 88 C18 62 6 44 6 28 C6 12 18 4 29 4 C39 4 47 10 50 19 C53 10 61 4 71 4 C82 4 94 12 94 28 C94 44 82 62 50 88Z" fill="currentColor"/></svg>
      <h4>Respect</h4>
      <p>I listen before I advise.</p>
    </li>
    <li class="ace">
      <svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 4 C70 26 94 40 94 60 C94 74 83 80 74 80 C65 80 58 76 54 69 C55 80 59 89 66 95 H34 C41 89 45 80 46 69 C42 76 35 80 26 80 C17 80 6 74 6 60 C6 40 30 26 50 4Z" fill="currentColor"/></svg>
      <h4>Discipline</h4>
      <p>The system beats the impulse.</p>
    </li>
    <li class="ace ace-red">
      <svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 2 C60 22 72 37 88 50 C72 63 60 78 50 98 C40 78 28 63 12 50 C28 37 40 22 50 2Z" fill="currentColor"/></svg>
      <h4>Proof</h4>
      <p>Numbers, not guesswork.</p>
    </li>
    <li class="ace">
      <svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 4 C63 4 72 13 72 25 C72 31 70 36 66 40 C71 37 75 36 79 36 C90 36 98 45 98 56 C98 68 89 76 78 76 C68 76 60 71 54 63 C55 77 59 88 67 95 H33 C41 88 45 77 46 63 C40 71 32 76 22 76 C11 76 2 68 2 56 C2 45 10 36 21 36 C25 36 29 37 34 40 C30 36 28 31 28 25 C28 13 37 4 50 4Z" fill="currentColor"/></svg>
      <h4>Discretion</h4>
      <p>What you share stays private.</p>
    </li>
  </ul>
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
    $starts = ['Notion' => 'Planning & AI', 'Zapier' => 'Automation', 'MetaTrader 4/5' => 'Trading & payments', 'Visual Studio Code' => 'Development',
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

<!-- SERVICES — responsive card slider (Alpine + scroll-snap) -->
<section id="services" class="mx-auto max-w-6xl px-4 py-20">
  <h2 class="text-2xl md:text-3xl font-semibold">What I can achieve for you</h2>
  <p class="mt-2 text-neutral-600 dark:text-neutral-300">
    I ship one-pagers, wire up automations, and handle ops—end to end.
  </p>

  <div x-data="svcCarousel()" class="relative mt-8">
    <!-- track -->
    <div
      x-ref="tray"
      class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2
             [scrollbar-color:transparent_transparent]"
      aria-roledescription="carousel"
    >
      <template x-for="(s,i) in items" :key="i">
        <article
          class="snap-start shrink-0 w-[88%] sm:w-[48%] lg:w-[32%]
                 rounded-2xl border border-black/10 dark:border-white/10
                 bg-white/70 dark:bg-neutral-900/70 p-6
                 hover:-translate-y-0.5 transition shadow-sm hover:shadow"
          role="group"
          :aria-label="`Slide ${i+1} of ${items.length}`"
        >
          <h3 class="font-semibold" x-text="s.title"></h3>
          <p class="mt-2 text-sm text-neutral-700 dark:text-neutral-300" x-text="s.desc"></p>
          <ul class="mt-4 space-y-2 text-sm text-neutral-700 dark:text-neutral-300 list-disc list-inside">
            <template x-for="(pt,pi) in s.points" :key="pi">
              <li x-text="pt"></li>
            </template>
          </ul>
        </article>
      </template>
    </div>

    <!-- controls -->
    <button
      @click="prev()" aria-label="Previous"
      class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full border
             border-black/10 dark:border-white/10 bg-white/80 dark:bg-neutral-900/80
             px-3 py-2 text-sm hover:bg-black/5 dark:hover:bg-white/10"
    >‹</button>
    <button
      @click="next()" aria-label="Next"
      class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full border
             border-black/10 dark:border-white/10 bg-white/80 dark:bg-neutral-900/80
             px-3 py-2 text-sm hover:bg-black/5 dark:hover:bg-white/10"
    >›</button>

    <!-- dots -->
    <div class="mt-5 flex items-center justify-center gap-2">
      <template x-for="(_, idx) in pages" :key="idx">
        <button
          class="h-2.5 w-2.5 rounded-full border border-black/20 dark:border-white/20"
          :class="page===idx ? 'bg-brand-600' : 'bg-white/70 dark:bg-neutral-800'"
          @click="go(idx)"
          :aria-label="`Go to slide ${idx+1}`"></button>
      </template>
    </div>
  </div>

  <!-- Inline JSON you can edit anytime -->
  <script id="services-data" type="application/json">
  [
  {
    "title": "Websites & One-Pagers",
    "desc": "Fast, responsive, SEO-ready pages with clean copy and analytics.",
    "points": [
      "Services included — Tailwind / Alpine / React builds",
      "Services included — Accessibility & performance passes",
      "Services included — Custom domains, DNS & HTTPS",
      "Deliverables — 1–3 page responsive site",
      "Deliverables — Analytics + Search Console wired",
      "Deliverables — Deployment guide & hand-off",
      "Deliverables — 30-day post-launch support"
    ]
  },
  {
    "title": "Forex Coaching (Beg → Adv)",
    "desc": "Rules-based system: plan → execute → record → review.",
    "points": [
      "Services included — Risk management & psychology",
      "Services included — Setups, journaling & reviews",
      "Services included — Accountability & trade feedback",
      "Deliverables — Weekly 60-min sessions",
      "Deliverables — Personal trading plan (PDF)",
      "Deliverables — Notion/Sheets journal templates",
      "Deliverables — Progress summary every 2 weeks"
    ]
  },
  {
    "title": "Forex EA / Automation (MT4/5)",
    "desc": "Automate entries/exits, alerts, BE/TSL and risk.",
    "points": [
      "Services included — Strategy inputs & logic design",
      "Services included — Backtests & optimization",
      "Services included — Install + VPS recommendations",
      "Deliverables — Inputs doc & risk presets",
      "Deliverables — Backtest/optimization report",
      "Deliverables — Install & usage guide",
      "Deliverables — 2-week support window"
    ]
  },
  {
    "title": "Ops & Training (COO)",
    "desc": "Playbooks, SOPs, and team training for delivery.",
    "points": [
      "Services included — Sales & service workflows",
      "Services included — KPI dashboards & cadences",
      "Services included — Team enablement & onboarding",
      "Deliverables — SOP pack + checklists",
      "Deliverables — Dashboard starter (Sheets/Notion)",
      "Deliverables — Training deck & recordings",
      "Deliverables — 90-day rollout roadmap"
    ]
  },
  {
    "title": "Lead Gen / Social",
    "desc": "Inbound + outbound workflows and content engines.",
    "points": [
      "Services included — Funnels, CRMs & auto-DMs",
      "Services included — Campaign planning & copy",
      "Services included — Reporting & QA loops",
      "Deliverables — 4-week content calendar",
      "Deliverables — Funnel map + CRM stages",
      "Deliverables — 10 DM/email scripts",
      "Deliverables — Weekly metrics snapshot"
    ]
  },
  {
    "title": "Design / Photo / Video",
    "desc": "Clean brand pieces and edits for web & social.",
    "points": [
      "Services included — PS / PR / CapCut / Canva",
      "Services included — Thumbnails, reels & promos",
      "Services included — Brand kits & templates",
      "Deliverables — Mini brand kit (fonts/colors)",
      "Deliverables — 10 social templates",
      "Deliverables — 5 edited assets (reels/thumbs)",
      "Deliverables — Web-ready export pack"
    ]
  },
  {
    "title": "Business Coaching (PH)",
    "desc": "From permits to ops and go-to-market basics.",
    "points": [
      "Services included — Entity setup guidance",
      "Services included — Vendor & budget planning",
      "Services included — GTMP: offers → channels → ops",
      "Deliverables — Setup checklist",
      "Deliverables — Budget & vendor sheet",
      "Deliverables — Go-to-market outline",
      "Deliverables — Reusable doc templates"
    ]
  },
  {
    "title": "Executive Assistant",
    "desc": "Inbox, calendar, travel, research, and follow-ups.",
    "points": [
      "Services included — Email triage & scheduling",
      "Services included — Notes, docs & slides",
      "Services included — Client comms & follow-ups",
      "Deliverables — Inbox rules & labels",
      "Deliverables — Meeting notes template",
      "Deliverables — Travel booking checklist",
      "Deliverables — Weekly status report"
    ]
  }
  ]
  </script>

  <!-- Alpine logic -->
  <script>
    function svcCarousel(){
      return {
        items: [], page: 0, pages: 1, tray: null,
        init(){
          try { this.items = JSON.parse(document.getElementById('services-data').textContent) || []; }
          catch(e){ this.items = []; }
          this.tray = this.$refs.tray;
          this.onResize();
          window.addEventListener('resize', () => this.onResize());
          this.tray.addEventListener('scroll', () => this._updatePage(), {passive:true});
        },
        perView(){
          const w = window.innerWidth; // same breakpoints as the card widths
          if (w >= 1024) return 3;   // lg
          if (w >= 640)  return 2;   // sm+
          return 1;                   // mobile
        },
        cards(){ return this.tray.querySelectorAll('article'); }, // skips Alpine's <template>
        onResize(){
          const pv = this.perView();
          this.pages = Math.max(1, Math.ceil(this.items.length / pv));
          this._updatePage();
        },
        go(n){
          const pv = this.perView();
          n = Math.max(0, Math.min(n, this.pages - 1));
          const startIdx = Math.min(n * pv, Math.max(0, this.items.length - pv));
          const cardEl = this.cards()[startIdx];
          if (!cardEl) return;
          const left = cardEl.offsetLeft - this.tray.offsetLeft;
          this.tray.scrollTo({ left, behavior: 'smooth' });
        },
        next(){ this.go(this.page + 1); },
        prev(){ this.go(this.page - 1); },
        _updatePage(){
          const pv = this.perView();
          // find nearest page by looking at the first visible card
          const cards = this.cards();
          let firstIdx = 0;
          for (let i=0;i<cards.length;i++){
            const c = cards[i];
            if (c.offsetLeft + c.offsetWidth > this.tray.scrollLeft + 4) { firstIdx = i; break; }
          }
          const end = this.tray.scrollLeft > 0 && this.tray.scrollLeft + this.tray.clientWidth >= this.tray.scrollWidth - 4;
          this.page = end ? this.pages - 1 : Math.round(firstIdx / pv);
        }
      }
    }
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
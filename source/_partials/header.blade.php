<a href="#main" class="skip">Skip to content</a>

<header class="topbar">
  <div class="wide">
  <a href="#top" class="brand">Venancio<span>Castillo</span></a>
  <div class="flex items-center gap-2 md:gap-3">
    <div class="max-[340px]:hidden"><span id="cal-button-mount"><a href="{{ $page->calendarBookingUrl }}" target="_blank" rel="noopener" class="topbar-book">Book a call</a></span></div>
    <button
      type="button"
      @click="themeSpread($event, () => dark = !dark)"
      :aria-pressed="dark.toString()"
      class="topbar-btn"
      aria-label="Toggle dark mode"
      title="Toggle dark mode"
    >
      <span x-text="dark ? '🌙' : '☀️'"></span>
      <span class="hidden md:inline" x-text="dark ? 'Dark' : 'Light'"></span>
    </button>
  </div>
  </div>
</header>

<!-- Floating dock: text pills on desktop, icon bar on phones -->
<nav class="dock" aria-label="Sections" data-dock>
  <i aria-hidden="true"></i>
  <a href="#forex"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg><span>About me</span></a>
  <a href="#experience"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r=".6"/></svg><span>Mission</span></a>
  <a href="#projects"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 16 5-5 5 5 3-3 5 5"/></svg><span>Projects</span></a>
  <a href="#skills"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 6.5a4 4 0 0 0-5.3 5.2L3.5 17.4a2.2 2.2 0 0 0 3.1 3.1l5.7-5.7a4 4 0 0 0 5.2-5.3l-2.6 2.6-2.6-.4-.4-2.6z"/></svg><span>Tools</span></a>
  <a href="#services"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="3"/><path d="M8.5 7V5.5A2.5 2.5 0 0 1 11 3h2a2.5 2.5 0 0 1 2.5 2.5V7M3 12.5h18"/></svg><span>Services</span></a>
  <a href="#contact"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16a1.5 1.5 0 0 1 1.5 1.5v9A1.5 1.5 0 0 1 20 17h-8l-5 4v-4H4a1.5 1.5 0 0 1-1.5-1.5v-9A1.5 1.5 0 0 1 4 5z"/></svg><span>Contact</span></a>
</nav>

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-50 backdrop-blur supports-[backdrop-filter]:bg-white/70 dark:supports-[backdrop-filter]:bg-neutral-950/70 border-b border-black/5 dark:border-white/10">
  <div class="mx-auto max-w-6xl px-4 py-3 flex items-center justify-between">
    <a href="#top" class="font-semibold tracking-tight">
      Venancio<span class="text-brand-600">Castillo</span>
    </a>

    <nav class="hidden md:flex gap-6 text-sm">
      <a href="#forex"      class="hover:text-brand-600">About me</a>
      <a href="#experience" class="hover:text-brand-600">Mission</a>
      <a href="#projects"   class="hover:text-brand-600">Projects</a>
      <a href="#skills"     class="hover:text-brand-600">Tools</a>  
      <a href="#services"   class="hover:text-brand-600">Services</a> 
      <a href="#contact"    class="hover:text-brand-600">Contact</a>
      <!-- Résumé (opens/downloads PDF from /assets/docs/resume.pdf) -->
      <!-- <a href="assets/docs/resume.pdf"
         download="Venancio_Castillo_Resume.pdf"
         target="_blank" rel="noopener"
         class="hover:text-brand-600">Résumé</a> -->
    </nav>

    <div class="flex items-center gap-2 md:gap-3">
      <div class="max-[359px]:hidden"><span id="cal-button-mount"></span></div>
      <button
        @click="dark = !dark"
        :aria-pressed="dark.toString()"
        class="rounded-xl border border-black/10 dark:border-white/15 px-3 py-2 text-xs
               hover:bg-black/5 dark:hover:bg-white/10"
        title="Toggle dark mode"
      >
        <span x-text="dark ? '🌙' : '☀️'"></span>
        <span class="hidden md:inline" x-text="dark ? 'Dark' : 'Light'"></span>
      </button>
      <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="mobile-menu"
        aria-label="Menu"
        class="md:hidden rounded-xl border border-black/10 dark:border-white/15 px-3 py-2 text-xs
               hover:bg-black/5 dark:hover:bg-white/10"
      >
        <span x-text="open ? '✕' : '☰'">☰</span>
      </button>
    </div>
  </div>

  <!-- Mobile menu -->
  <nav id="mobile-menu" x-show="open" style="display:none" @click="open = false"
       class="md:hidden border-t border-black/5 dark:border-white/10 bg-white dark:bg-neutral-950 px-4 py-2 text-sm">
    <a href="#forex"      class="block py-3 hover:text-brand-600">About me</a>
    <a href="#experience" class="block py-3 hover:text-brand-600">Mission</a>
    <a href="#projects"   class="block py-3 hover:text-brand-600">Projects</a>
    <a href="#skills"     class="block py-3 hover:text-brand-600">Tools</a>
    <a href="#services"   class="block py-3 hover:text-brand-600">Services</a>
    <a href="#contact"    class="block py-3 hover:text-brand-600">Contact</a>
  </nav>
</header>
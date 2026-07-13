  <section class="home-cta bg-neutral-900 px-6 py-24 border-y border-neutral-800 flex flex-col items-start gap-8 lg:px-12 lg:flex-row lg:items-center lg:justify-between lg:gap-12">
    <div class="home-cta__content">
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Work With Us</div>
      <h2 class="font-display max-w-xl">WANT TO BOOK<br><span class="text-[var(--accent)]">OUR ARTISTS?</span></h2>
    </div>
    <div class="home-cta__actions flex flex-wrap gap-4">
      <a class="home-cta__primary btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase no-underline font-mono" href="<?= page_url('booking'); ?>">
        Make a Booking
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      </a>
      <a class="home-cta__secondary btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest uppercase no-underline font-mono" href="<?= page_url('about'); ?>">About Us</a>
    </div>
  </section>

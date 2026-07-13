  <section class="home-hero relative flex h-screen flex-col justify-end overflow-hidden px-5 pb-12 md:px-6 lg:px-12 lg:pb-16">
    <div class="home-hero__visual absolute inset-0"></div>
    <div class="home-hero__bg absolute inset-0 z-10"></div>
    <!-- Decorative circles -->
    <svg class="home-hero__decor absolute right-[12%] top-[18%] z-10 opacity-15" width="320" height="320" viewBox="0 0 320 320">
      <circle cx="160" cy="160" r="158" stroke="#FF3A1E" stroke-width="0.5" fill="none"/>
      <circle cx="160" cy="160" r="120" stroke="#FF3A1E" stroke-width="0.5" fill="none" stroke-dasharray="4 8"/>
      <circle cx="160" cy="160" r="60" stroke="#FF3A1E" stroke-width="0.5" fill="none"/>
      <line x1="0" y1="160" x2="320" y2="160" stroke="#FF3A1E" stroke-width="0.3" opacity="0.5"/>
      <line x1="160" y1="0" x2="160" y2="320" stroke="#FF3A1E" stroke-width="0.3" opacity="0.5"/>
    </svg>
    <div class="home-hero__content relative z-20 max-w-[720px]">
      <div class="home-hero__badge text-xs tracking-widest mb-6 inline-flex items-center gap-2 border border-[rgba(255,58,30,0.3)] px-3.5 py-1.5 uppercase font-mono">Now Available — New Music</div>
      <h1 class="home-hero__title uppercase font-display">NEW<em>SOUND</em></h1>
      <p class="home-hero__sub text-neutral-500 text-base font-light my-5 mb-9 max-w-[460px] leading-[1.65]">A music label built for new artists. We bring Malaysian voices to the world stage.</p>
      <div class="home-hero__actions flex flex-wrap gap-4">
        <a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase no-underline font-mono" href="<?= page_url('artists'); ?>">
          Explore Artists
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </a>
        <a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest uppercase no-underline font-mono" href="<?= page_url('releases'); ?>">Listen Now</a>
      </div>
    </div>
    <div class="home-hero__scroll text-neutral-500 text-xs absolute bottom-16 right-12 z-20 hidden flex-col items-center gap-2 uppercase font-mono lg:flex">
      Scroll
      <div class="home-hero__scroll-line bg-gradient-to-b from-neutral-500 to-transparent"></div>
    </div>
  </section>

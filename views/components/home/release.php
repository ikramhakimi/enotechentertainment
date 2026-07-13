  <section class="home-release bg-neutral-900 px-5 py-16 grid grid-cols-1 gap-10 items-center md:px-6 md:py-20 lg:px-12 lg:grid-cols-2 lg:gap-20">
    <div class="home-release__cover release-cover relative mx-auto aspect-square w-[min(100%,480px)] overflow-hidden">
      <div class="home-release__cover-img release-cover-img relative grid h-full w-[clamp(280px,100%,480px)] place-items-center">
        <img class="block h-full w-full object-cover" src="<?= asset('images/home/fajar-cover.webp'); ?>" alt="FAJAR album artwork">
      </div>
      <div class="home-release__cover-label release-cover-label bg-[var(--accent)] text-black text-xs tracking-widest font-bold absolute z-20 uppercase font-mono">Latest</div>
      <button class="home-release__play-btn play-btn border-0 bg-[var(--accent)] hover:bg-[var(--accent2)] text-xs tracking-widest absolute bottom-6 right-6 z-20 flex h-14 w-14 items-center justify-center rounded-full uppercase font-mono" aria-label="Play">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="#000"><path d="M5 4l12 6-12 6V4z"/></svg>
      </button>
    </div>
    <div class="home-release__info release-info">
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono mb-4">Latest Release</div>
      <div class="home-release__title release-title mb-4 leading-[0.9]">FAJAR</div>
      <div class="home-release__artist release-artist-name text-neutral-500 text-xs tracking-wider mb-6 uppercase font-mono">HAZE — Full Album · 2025</div>
      <div class="home-release__meta release-meta mb-9 flex gap-7">
        <div class="home-release__meta-item release-meta-item flex flex-col gap-1">
          <span class="text-xs text-neutral-500 font-mono uppercase">Genre</span>
          <span class="text-sm font-medium">R&B / Alt-Soul</span>
        </div>
        <div class="home-release__meta-item release-meta-item flex flex-col gap-1">
          <span class="text-xs text-neutral-500 font-mono uppercase">Tracks</span>
          <span class="text-sm font-medium">12 Songs</span>
        </div>
        <div class="home-release__meta-item release-meta-item flex flex-col gap-1">
          <span class="text-xs text-neutral-500 font-mono uppercase">Duration</span>
          <span class="text-sm font-medium">44:32</span>
        </div>
      </div>
      <div class="home-release__platform-links platform-links mb-8 flex flex-wrap gap-3">
        <a class="home-release__platform-pill platform-pill text-neutral-500 hover:border-[var(--accent)] hover:text-[var(--accent)] text-xs tracking-wider flex items-center gap-1.5 border border-neutral-800 px-4 py-2 uppercase no-underline font-mono" href="#" target="_blank">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
          Spotify
        </a>
        <a class="home-release__platform-pill platform-pill text-neutral-500 hover:border-[var(--accent)] hover:text-[var(--accent)] text-xs tracking-wider flex items-center gap-1.5 border border-neutral-800 px-4 py-2 uppercase no-underline font-mono" href="#" target="_blank">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
          YouTube
        </a>
        <a class="home-release__platform-pill platform-pill text-neutral-500 hover:border-[var(--accent)] hover:text-[var(--accent)] text-xs tracking-wider flex items-center gap-1.5 border border-neutral-800 px-4 py-2 uppercase no-underline font-mono" href="#" target="_blank">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.7 9.05 7.4c1.39.07 2.35.75 3.19.82 1.2-.25 2.37-.96 3.67-.84 1.56.13 2.73.72 3.49 1.9-3.19 1.94-2.46 5.98.5 7.14-.57 1.49-1.29 2.96-2.85 3.86zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/></svg>
          Apple Music
        </a>
      </div>
      <a class="home-release__all-btn btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase no-underline font-mono" href="<?= page_url('releases'); ?>">
        All Releases
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      </a>
    </div>
  </section>

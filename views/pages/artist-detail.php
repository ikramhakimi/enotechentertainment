<?php
$page_title   = 'Artist Detail — ' . brand('company_name_upper');
$page_current = 'artists';

?>
  <section class="artist-detail-hero relative flex h-[90vh] items-end overflow-hidden px-5 pb-18 md:px-6 lg:px-12">
    <div class="adh-bg adh-bg--haze absolute inset-0">
      <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1200 900" preserveAspectRatio="xMidYMid slice">
        <defs><radialGradient id="ag1" cx="65%" cy="35%"><stop offset="0%" stop-color="rgba(200,80,255,0.25)"/><stop offset="100%" stop-color="transparent"/></radialGradient></defs>
        <rect width="1200" height="900" fill="url(#ag1)"/>
        <!-- Stylized artist shape -->
        <ellipse cx="820" cy="180" rx="110" ry="125" fill="rgba(200,80,255,0.12)"/>
        <rect x="700" y="305" width="240" height="340" rx="10" fill="rgba(200,80,255,0.08)"/>
        <rect x="660" y="340" width="56" height="240" rx="10" fill="rgba(200,80,255,0.06)"/>
        <rect x="924" y="340" width="56" height="240" rx="10" fill="rgba(200,80,255,0.06)"/>
        <rect x="715" y="645" width="80" height="180" rx="10" fill="rgba(200,80,255,0.1)"/>
        <rect x="845" y="645" width="80" height="180" rx="10" fill="rgba(200,80,255,0.1)"/>
        <!-- Decorative rings -->
        <circle cx="820" cy="430" r="260" fill="none" stroke="rgba(200,80,255,0.08)" stroke-width="1"/>
        <circle cx="820" cy="430" r="360" fill="none" stroke="rgba(255,58,30,0.04)" stroke-width="1"/>
      </svg>
    </div>
    <div class="adh-overlay absolute inset-0"></div>
    <div class="adh-content relative z-20 max-w-[600px]">
      <a class="mb-6 flex cursor-pointer items-center gap-2 bg-transparent p-0 text-[0.62rem] tracking-widest text-neutral-500 no-underline font-mono uppercase" href="<?= page_url('artists'); ?>">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M11 7H3M6 4l-3 3 3 3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
        Back to Artists
      </a>
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono"><?= htmlspecialchars(brand('brand_short'), ENT_QUOTES, 'UTF-8'); ?> Artist</div>
      <h1 class="font-display uppercase">HAZE<span class="text-[var(--accent)]">.</span></h1>
      <p class="artist-detail-bio text-neutral-500 text-sm font-light my-5 mb-8 max-w-[500px] leading-[1.7]">Born in Johor Bahru, HAZE is a singer-songwriter who blends contemporary R&B with Malaysian soul. His album "FAJAR" is one of the most anticipated releases of 2025.</p>
      <div class="flex flex-wrap gap-4">
        <a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase no-underline font-mono" href="<?= page_url('releases'); ?>">
          Listen to Music
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </a>
        <a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest uppercase no-underline font-mono" href="<?= page_url('booking'); ?>">Book HAZE</a>
      </div>
      <div class="social-links mt-5 flex gap-3">
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="Instagram">IG</a>
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="TikTok">TK</a>
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="YouTube">YT</a>
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="Spotify">SP</a>
      </div>
    </div>
  </section>

  <section class="artist-detail-section bg-neutral-950 px-5 py-20 md:px-6 lg:px-12">
    <div class="grid grid-cols-1 items-start gap-[60px] lg:grid-cols-2">
      <div>
        <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Listen On</div>
        <div class="embed-block mb-8 border border-neutral-800 bg-neutral-900 p-7">
          <div class="embed-label text-neutral-500 text-xs tracking-widest mb-3 uppercase font-mono">Spotify</div>
          <div class="embed-placeholder text-neutral-500 text-xs tracking-wider flex h-[200px] w-full flex-col items-center justify-center gap-3 border border-neutral-800 bg-neutral-800 uppercase font-mono">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="rgba(30,215,96,0.5)"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
            Spotify embed will appear here
          </div>
        </div>
        <div class="embed-block mb-8 border border-neutral-800 bg-neutral-900 p-7">
          <div class="embed-label text-neutral-500 text-xs tracking-widest mb-3 uppercase font-mono">YouTube</div>
          <div class="embed-placeholder text-neutral-500 text-xs tracking-wider flex h-[200px] w-full flex-col items-center justify-center gap-3 border border-neutral-800 bg-neutral-800 uppercase font-mono">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="rgba(255,0,0,0.5)"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
            YouTube embed will appear here
          </div>
        </div>
      </div>
      <div>
        <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Latest Releases</div>
        <div class="releases-row mt-8 grid grid-cols-2 gap-4">
          <div class="release-thumb rt-1 relative cursor-pointer overflow-hidden">
            <div class="release-thumb-img aspect-square w-full">
              <svg class="h-full w-full p-6" viewBox="0 0 100 100"><text x="50" y="60" font-family="Bebas Neue" font-size="20" fill="rgba(255,58,30,0.5)" text-anchor="middle">FAJAR</text></svg>
            </div>
            <div class="release-thumb-info py-3"><div class="release-thumb-title text-base font-display">FAJAR</div><div class="release-thumb-year text-neutral-500 text-xs tracking-wider mt-1 font-mono">2025 · Album</div></div>
          </div>
          <div class="release-thumb rt-2 relative cursor-pointer overflow-hidden">
            <div class="release-thumb-img aspect-square w-full">
              <svg class="h-full w-full p-6" viewBox="0 0 100 100"><text x="50" y="60" font-family="Bebas Neue" font-size="16" fill="rgba(255,58,30,0.5)" text-anchor="middle">GELAP</text></svg>
            </div>
            <div class="release-thumb-info py-3"><div class="release-thumb-title text-base font-display">GELAP</div><div class="release-thumb-year text-neutral-500 text-xs tracking-wider mt-1 font-mono">2024 · Single</div></div>
          </div>
          <div class="release-thumb rt-3 relative cursor-pointer overflow-hidden">
            <div class="release-thumb-img aspect-square w-full">
              <svg class="h-full w-full p-6" viewBox="0 0 100 100"><text x="50" y="60" font-family="Bebas Neue" font-size="14" fill="rgba(0,207,255,0.5)" text-anchor="middle">EMBUN</text></svg>
            </div>
            <div class="release-thumb-info py-3"><div class="release-thumb-title text-base font-display">EMBUN</div><div class="release-thumb-year text-neutral-500 text-xs tracking-wider mt-1 font-mono">2024 · EP</div></div>
          </div>
          <div class="release-thumb rt-4 relative cursor-pointer overflow-hidden">
            <div class="release-thumb-img aspect-square w-full">
              <svg class="h-full w-full p-6" viewBox="0 0 100 100"><text x="50" y="60" font-family="Bebas Neue" font-size="16" fill="rgba(180,80,255,0.5)" text-anchor="middle">SUNYI</text></svg>
            </div>
            <div class="release-thumb-info py-3"><div class="release-thumb-title text-base font-display">SUNYI</div><div class="release-thumb-year text-neutral-500 text-xs tracking-wider mt-1 font-mono">2023 · Single</div></div>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-16">
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Gallery</div>
      <div class="gallery-grid mt-8 grid grid-cols-2 gap-0.5 lg:grid-cols-4">
        <div class="gallery-item gi-1 aspect-square cursor-pointer overflow-hidden"><div class="gallery-item-inner flex h-full w-full items-center justify-center"><svg width="60" height="60" viewBox="0 0 60 60" opacity="0.2"><circle cx="30" cy="30" r="28" fill="none" stroke="#C850FF" stroke-width="1"/><text x="30" y="38" font-family="Bebas Neue" font-size="14" fill="#C850FF" text-anchor="middle">FOTO</text></svg></div></div>
        <div class="gallery-item gi-2 aspect-square cursor-pointer overflow-hidden"><div class="gallery-item-inner h-full w-full"></div></div>
        <div class="gallery-item gi-3 aspect-square cursor-pointer overflow-hidden"><div class="gallery-item-inner h-full w-full"></div></div>
        <div class="gallery-item gi-4 aspect-square cursor-pointer overflow-hidden"><div class="gallery-item-inner h-full w-full"></div></div>
      </div>
    </div>
  </section>

  <section class="home-news bg-neutral-950 px-5 py-16 md:px-6 md:py-20 lg:px-12">
    <div class="home-news__header flex flex-col items-start gap-6 mb-8 md:flex-row md:items-end md:justify-between md:mb-12">
      <div class="home-news__title">
        <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">News & Updates</div>
        <h2 class="font-display">LATEST</h2>
      </div>
      <a class="home-news__all-btn btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest uppercase no-underline font-mono" href="<?= page_url('news'); ?>">All News</a>
    </div>
    <div class="home-news__grid news-grid mt-12 grid grid-cols-1 gap-0.5 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr]">
      <a class="home-news__card news-card group nc-1 relative block overflow-hidden bg-neutral-900 text-inherit no-underline md:col-span-2 lg:col-span-1" href="<?= page_url('news'); ?>" aria-label="Read news about HAZE announcing a debut concert">
        <div class="home-news__card-img news-card-img h-[280px] w-full overflow-hidden md:aspect-auto lg:h-[280px]">
          <div class="home-news__card-img-inner news-card-img-inner h-full w-full">
            <img class="block h-full w-full object-cover" src="<?= asset('images/home/news-haze-live.webp'); ?>" alt="">
          </div>
        </div>
        <div class="home-news__card-body news-card-body px-5.5 pb-6 pt-5">
          <div class="home-news__card-tag news-card-tag text-[var(--accent)] text-xs tracking-widest mb-2 uppercase font-mono">Artist</div>
          <div class="home-news__card-title news-card-title group-hover:text-[var(--accent)] mb-2.5 text-[1.8rem] font-display leading-none">HAZE Announces Debut "FAJAR LIVE" Concert in KL</div>
          <div class="home-news__card-date news-card-date text-neutral-500 text-xs tracking-wider font-mono">12 May 2025</div>
        </div>
      </a>
      <a class="home-news__card news-card group nc-2 relative block overflow-hidden bg-neutral-900 text-inherit no-underline" href="<?= page_url('news'); ?>" aria-label="Read news about <?= htmlspecialchars(brand('company_name'), ENT_QUOTES, 'UTF-8'); ?> welcoming 3 new artists in 2025">
        <div class="home-news__card-img news-card-img aspect-video w-full overflow-hidden">
          <div class="home-news__card-img-inner news-card-img-inner h-full w-full">
            <img class="block h-full w-full object-cover" src="<?= asset('images/home/news-roster.webp'); ?>" alt="">
          </div>
        </div>
        <div class="home-news__card-body news-card-body px-5.5 pb-6 pt-5">
          <div class="home-news__card-tag news-card-tag text-[var(--accent)] text-xs tracking-widest mb-2 uppercase font-mono">Label</div>
          <div class="home-news__card-title news-card-title group-hover:text-[var(--accent)] mb-2.5 text-xl font-display leading-none"><?= htmlspecialchars(brand('company_name'), ENT_QUOTES, 'UTF-8'); ?> Welcomes 3 New Artists in 2025</div>
          <div class="home-news__card-date news-card-date text-neutral-500 text-xs tracking-wider font-mono">3 April 2025</div>
        </div>
      </a>
      <a class="home-news__card news-card group nc-3 relative block overflow-hidden bg-neutral-900 text-inherit no-underline" href="<?= page_url('news'); ?>" aria-label="Read news about RYN releasing the Dunia Baru single">
        <div class="home-news__card-img news-card-img aspect-video w-full overflow-hidden">
          <div class="home-news__card-img-inner news-card-img-inner h-full w-full">
            <img class="block h-full w-full object-cover" src="<?= asset('images/home/news-collab.webp'); ?>" alt="">
          </div>
        </div>
        <div class="home-news__card-body news-card-body px-5.5 pb-6 pt-5">
          <div class="home-news__card-tag news-card-tag text-[var(--accent)] text-xs tracking-widest mb-2 uppercase font-mono">Release</div>
          <div class="home-news__card-title news-card-title group-hover:text-[var(--accent)] mb-2.5 text-xl font-display leading-none">RYN Releases "Dunia Baru" feat. DARA</div>
          <div class="home-news__card-date news-card-date text-neutral-500 text-xs tracking-wider font-mono">22 March 2025</div>
        </div>
      </a>
    </div>
  </section>

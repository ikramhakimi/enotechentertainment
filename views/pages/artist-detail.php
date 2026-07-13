<?php
$artist_slug = strtolower(trim((string) ($_GET['artist'] ?? 'haze')));

$artists = [
  'haze' => [
    'name'        => 'HAZE',
    'role'        => 'R&B / Alt-Soul',
    'origin'      => 'Johor Bahru, Malaysia',
    'image'       => 'images/artists/haze.webp',
    'hero_alt'    => 'HAZE artist portrait',
    'booking_cta' => 'Book HAZE',
    'bio'         => 'Born in Johor Bahru, HAZE writes intimate R&B records with a Malaysian soul edge: warm vocal stacks, late-night drums, and hooks built for a live room. His upcoming album FAJAR frames heartbreak, discipline, and renewal through a sharper, more cinematic sound.',
    'stats'       => [
      ['value' => '2025', 'label' => 'FAJAR era'],
      ['value' => '4', 'label' => 'key releases'],
      ['value' => 'MY', 'label' => 'tour ready'],
    ],
    'platforms'   => ['Spotify', 'Apple Music', 'YouTube', 'TikTok'],
    'releases'    => [
      [
        'title' => 'FAJAR',
        'meta'  => '2025 · Album',
        'image' => 'images/releases/fajar.webp',
      ],
      [
        'title' => 'GELAP',
        'meta'  => '2024 · Single',
        'image' => 'images/releases/gelap.webp',
      ],
      [
        'title' => 'EMBUN',
        'meta'  => '2024 · EP',
        'image' => 'images/releases/embun.webp',
      ],
      [
        'title' => 'SUNYI',
        'meta'  => '2023 · Single',
        'image' => 'images/releases/sunyi.webp',
      ],
    ],
    'gallery'     => [
      [
        'image' => 'images/news/debut-concert.webp',
        'alt'   => 'HAZE concert stage with warm red lighting',
      ],
      [
        'image' => 'images/news/listening-party.webp',
        'alt'   => 'Private listening session for FAJAR',
      ],
      [
        'image' => 'images/home/news-haze-live.webp',
        'alt'   => 'HAZE performing live',
      ],
      [
        'image' => 'images/artists/haze.webp',
        'alt'   => 'HAZE editorial portrait',
      ],
    ],
  ],
];

$artist = $artists[$artist_slug] ?? $artists['haze'];

$page_title   = $artist['name'] . ' — ' . brand('company_name_upper');
$page_current = 'artists';
?>
  <section class="artist-detail-hero relative isolate flex min-h-[92dvh] items-end overflow-hidden px-5 pb-16 pt-28 md:px-6 md:pb-20 lg:px-12">
    <div class="adh-bg absolute inset-0">
      <img
        class="adh-portrait absolute inset-y-0 right-0 h-full w-full object-cover object-[62%_18%]"
        src="<?= asset($artist['image']); ?>"
        alt="<?= htmlspecialchars($artist['hero_alt'], ENT_QUOTES, 'UTF-8'); ?>"
        loading="eager"
      >
    </div>
    <div class="adh-overlay absolute inset-0"></div>
    <div class="adh-frame pointer-events-none absolute inset-x-5 bottom-5 top-24 border border-white/8 md:inset-x-6 lg:inset-x-12"></div>

    <div class="adh-content relative z-20 grid w-full max-w-[1320px] grid-cols-1 gap-10 lg:grid-cols-[minmax(0,660px)_minmax(280px,360px)] lg:items-end">
      <div>
        <a class="artist-back mb-7 inline-flex items-center gap-2 text-[0.68rem] tracking-widest text-neutral-400 no-underline font-mono uppercase" href="<?= page_url('artists'); ?>">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M11 7H3M6 4l-3 3 3 3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
          Back to Artists
        </a>
        <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono"><?= htmlspecialchars($artist['role'], ENT_QUOTES, 'UTF-8'); ?></div>
        <h1 class="artist-detail-title font-display uppercase">
          <?= htmlspecialchars($artist['name'], ENT_QUOTES, 'UTF-8'); ?><span class="text-[var(--accent)]">.</span>
        </h1>
        <p class="artist-detail-bio my-6 max-w-[620px] text-base font-light leading-[1.85] text-neutral-300 md:text-lg">
          <?= htmlspecialchars($artist['bio'], ENT_QUOTES, 'UTF-8'); ?>
        </p>
        <div class="flex flex-wrap gap-3">
          <a class="btn btn--accent border border-[var(--accent)] bg-[var(--accent)] text-xs tracking-widest text-black hover:border-[var(--accent2)] hover:bg-[var(--accent2)] hover:text-white uppercase no-underline font-mono" href="<?= page_url('releases'); ?>">
            Listen to Music
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
          </a>
          <a class="btn border border-neutral-100 bg-transparent text-xs tracking-widest text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 uppercase no-underline font-mono" href="<?= page_url('booking'); ?>">
            <?= htmlspecialchars($artist['booking_cta'], ENT_QUOTES, 'UTF-8'); ?>
          </a>
        </div>
      </div>

      <aside class="artist-profile-card border border-white/10 bg-neutral-950/62 p-5 backdrop-blur-md">
        <div class="text-xs tracking-widest text-neutral-500 uppercase font-mono">Based in</div>
        <div class="mt-2 text-2xl font-display uppercase text-neutral-100"><?= htmlspecialchars($artist['origin'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="mt-6 grid grid-cols-3 gap-3">
          <?php foreach ($artist['stats'] as $stat): ?>
            <div class="artist-stat border-t border-white/10 pt-3">
              <div class="text-2xl font-display text-[var(--accent)]"><?= htmlspecialchars($stat['value'], ENT_QUOTES, 'UTF-8'); ?></div>
              <div class="mt-1 text-[0.62rem] tracking-widest text-neutral-500 uppercase font-mono"><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </aside>
    </div>
  </section>

  <section class="artist-detail-section bg-neutral-950 px-5 py-18 md:px-6 md:py-20 lg:px-12">
    <div class="mx-auto grid max-w-[1320px] grid-cols-1 items-start gap-12 lg:grid-cols-[minmax(320px,0.8fr)_minmax(0,1.2fr)] lg:gap-16">
      <div class="artist-listening-panel border border-neutral-800 bg-neutral-900/70 p-6 md:p-8">
        <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Listen On</div>
        <h2 class="mt-4 text-5xl font-display uppercase md:text-6xl">FAJAR is coming</h2>
        <p class="mt-4 max-w-[34rem] text-sm leading-7 text-neutral-400">
          Follow HAZE across streaming and video platforms for release drops, live sessions, and behind-the-scenes studio notes.
        </p>
        <div class="mt-8 grid grid-cols-2 gap-3">
          <?php foreach ($artist['platforms'] as $platform): ?>
            <a class="platform-tile border border-neutral-800 bg-neutral-950 px-4 py-4 text-sm text-neutral-200 no-underline" href="<?= page_url('releases'); ?>">
              <span class="block text-xs tracking-widest text-neutral-500 uppercase font-mono">Play</span>
              <span class="mt-1 block font-display text-2xl uppercase"><?= htmlspecialchars($platform, ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Latest Releases</div>
        <div class="releases-row mt-7 grid grid-cols-2 gap-4 md:gap-5">
          <?php foreach ($artist['releases'] as $index => $release): ?>
            <?php $loading = $index < 2 ? 'eager' : 'lazy'; ?>
            <article class="release-thumb group relative overflow-hidden bg-neutral-900">
              <a class="block text-inherit no-underline" href="<?= page_url('releases'); ?>" aria-label="View <?= htmlspecialchars($release['title'], ENT_QUOTES, 'UTF-8'); ?> release">
                <div class="release-thumb-img aspect-square w-full overflow-hidden bg-neutral-900">
                  <img
                    class="block h-full w-full object-cover"
                    src="<?= asset($release['image']); ?>"
                    alt="<?= htmlspecialchars($release['title'] . ' artwork', ENT_QUOTES, 'UTF-8'); ?>"
                    loading="<?= $loading; ?>"
                  >
                </div>
                <div class="release-thumb-info border-t border-neutral-800 px-4 py-4">
                  <div class="release-thumb-title text-2xl font-display uppercase leading-none group-hover:text-[var(--accent)]"><?= htmlspecialchars($release['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                  <div class="release-thumb-year mt-1.5 text-xs tracking-wider text-neutral-500 uppercase font-mono"><?= htmlspecialchars($release['meta'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="artist-gallery mx-auto mt-18 max-w-[1320px]">
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Gallery</div>
      <div class="gallery-grid mt-7 grid grid-cols-1 gap-3 md:grid-cols-4">
        <?php foreach ($artist['gallery'] as $index => $item): ?>
          <?php $gallery_class = $index === 0 ? 'md:col-span-2 md:row-span-2' : ''; ?>
          <figure class="gallery-item <?= $gallery_class; ?> overflow-hidden bg-neutral-900">
            <img
              class="gallery-item-inner block h-full min-h-[220px] w-full object-cover"
              src="<?= asset($item['image']); ?>"
              alt="<?= htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8'); ?>"
              loading="lazy"
            >
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

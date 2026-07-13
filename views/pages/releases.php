<?php
$page_title   = 'Releases — ' . brand('company_name_upper');
$page_current = 'releases';

$releases = [
  [
    'title'  => 'FAJAR',
    'artist' => 'HAZE',
    'meta'   => '2025 · Album',
    'image'  => 'images/releases/fajar.webp',
    'is_new' => true,
  ],
  [
    'title'  => 'DUNIA BARU',
    'artist' => 'RYN ft. DARA',
    'meta'   => '2025 · Single',
    'image'  => 'images/releases/dunia-baru.webp',
  ],
  [
    'title'  => 'OMBAK',
    'artist' => 'ZAFRI',
    'meta'   => '2025 · Single',
    'image'  => 'images/releases/ombak.webp',
  ],
  [
    'title'  => 'GELAP',
    'artist' => 'HAZE',
    'meta'   => '2024 · Single',
    'image'  => 'images/releases/gelap.webp',
  ],
  [
    'title'  => 'EMBUN',
    'artist' => 'HAZE',
    'meta'   => '2024 · EP',
    'image'  => 'images/releases/embun.webp',
  ],
  [
    'title'  => 'LANGIT',
    'artist' => 'DARA',
    'meta'   => '2024 · Single',
    'image'  => 'images/releases/langit.webp',
  ],
  [
    'title'  => 'MASA',
    'artist' => 'MXLAN',
    'meta'   => '2024 · Album',
    'image'  => 'images/releases/masa.webp',
  ],
  [
    'title'  => 'SUNYI',
    'artist' => 'HAZE',
    'meta'   => '2023 · Single',
    'image'  => 'images/releases/sunyi.webp',
  ],
];
?>
<?php
ob_start();
?>
<button class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white !px-5 !py-2.5 uppercase no-underline font-mono">All</button>
<button class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !px-5 !py-2.5 uppercase no-underline font-mono">Album</button>
<button class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !px-5 !py-2.5 uppercase no-underline font-mono">EP</button>
<button class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !px-5 !py-2.5 uppercase no-underline font-mono">Single</button>
<?php
$release_filters = ob_get_clean();

component('sections/hero', [
  'section_label' => 'Discography',
  'title_html'    => 'ALL<br><span class="section-hero__highlight text-[var(--accent)]">RELEASES</span>',
  'actions_html'  => $release_filters,
]);
?>

  <div class="releases-grid-full grid grid-cols-2 gap-0.5 bg-neutral-950 px-5 pb-15 md:grid-cols-3 md:px-6 lg:grid-cols-4 lg:px-12 lg:pb-20">
    <?php foreach ($releases as $index => $release): ?>
      <?php $loading = $index < 4 ? 'eager' : 'lazy'; ?>
      <article class="release-full-card relative cursor-pointer overflow-hidden bg-neutral-900">
        <div class="release-full-card-img relative aspect-square w-full overflow-hidden bg-[#0d0d0d]">
          <img
            class="block h-full w-full object-cover"
            src="<?= asset($release['image']); ?>"
            alt="<?= htmlspecialchars($release['title'] . ' album artwork', ENT_QUOTES, 'UTF-8'); ?>"
            loading="<?= $loading; ?>"
          >
          <?php if (!empty($release['is_new'])): ?>
            <div class="release-new-badge bg-[var(--accent)] text-black text-xs tracking-widest font-bold absolute left-3.5 top-3.5 px-2 py-0.75 uppercase font-mono">New</div>
          <?php endif; ?>
        </div>
        <div class="release-full-info border-t border-neutral-800 px-5 pb-5.5 pt-4.5">
          <div class="release-full-title text-xl mb-1.5 font-display leading-none">
            <?= htmlspecialchars($release['title'], ENT_QUOTES, 'UTF-8'); ?>
          </div>
          <div class="release-full-meta text-neutral-500 text-xs tracking-wider flex items-center justify-between uppercase font-mono">
            <span><?= htmlspecialchars($release['artist'], ENT_QUOTES, 'UTF-8'); ?></span>
            <span><?= htmlspecialchars($release['meta'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

<?php
$page_title   = 'News — ' . brand('company_name_upper');
$page_current = 'news';

$news_items = [
    [
        'tag'     => 'Artist · Concert',
        'title'   => 'HAZE Announces Debut "FAJAR LIVE" Concert at KLCC',
        'excerpt' => 'Local R&B artist HAZE will perform his first Malaysian headline concert at KLCC, bringing the world of FAJAR to the stage for one night only.',
        'date'    => '12 May 2025',
        'image'   => 'images/news/debut-concert.webp',
    ],
    [
        'tag'     => 'Label',
        'title'   => brand('company_name') . ' Welcomes 3 New Artists in 2025',
        'excerpt' => brand('company_name') . ' adds SYAZ, LUQMAN, and electronic duo ZWAVES to a growing roster built around distinct Malaysian voices.',
        'date'    => '3 April 2025',
        'image'   => 'images/news/roster-announcement.webp',
    ],
    [
        'tag'     => 'New Release',
        'title'   => 'RYN & DARA Release "Dunia Baru" Collaboration',
        'excerpt' => 'The first collaborative single from RYN and DARA blends indie pop with neo-soul and is now available on all major streaming platforms.',
        'date'    => '22 March 2025',
        'image'   => 'images/news/single-collaboration.webp',
    ],
    [
        'tag'     => 'Festival',
        'title'   => brand('brand_short') . ' Artists Join Good Vibes Festival 2025',
        'excerpt' => 'HAZE, ZAFRI, and MXLAN have been confirmed for Good Vibes Festival 2025, marking the label\'s biggest festival appearance so far.',
        'date'    => '10 March 2025',
        'image'   => 'images/news/festival-lineup.webp',
    ],
    [
        'tag'     => 'Release Preview',
        'title'   => 'Private Listening Session Opens the World of "FAJAR"',
        'excerpt' => 'A small room of collaborators, producers, and early supporters heard HAZE’s upcoming record in full during an intimate studio playback session.',
        'date'    => '28 February 2025',
        'image'   => 'images/news/listening-party.webp',
    ],
    [
        'tag'     => 'Video',
        'title'   => 'Behind the Scenes of RYN’s Night-Street Visual',
        'excerpt' => 'RYN’s next visual chapter was filmed across a rain-lit Kuala Lumpur night set with a compact crew and a cinematic red-light palette.',
        'date'    => '14 February 2025',
        'image'   => 'images/news/video-shoot.webp',
    ],
    [
        'tag'     => 'Signing',
        'title'   => 'SYAZ Signs with ' . brand('company_name'),
        'excerpt' => 'Alternative artist SYAZ joins the roster with a debut project already in motion and a sound shaped by guitar-driven hooks and late-night production.',
        'date'    => '31 January 2025',
        'image'   => 'images/news/artist-signing.webp',
    ],
    [
        'tag'     => 'Media',
        'title'   => 'DARA Talks Songwriting, Soul, and Studio Discipline',
        'excerpt' => 'DARA sat down for a long-form radio interview on the process behind her new material and the discipline of building a lasting voice.',
        'date'    => '18 January 2025',
        'image'   => 'images/news/radio-interview.webp',
    ],
    [
        'tag'     => 'Studio',
        'title'   => brand('brand_short') . ' Hosts First Producer Camp of the Year',
        'excerpt' => 'Writers, beatmakers, and vocalists gathered for a focused three-day session designed to build new material across the roster.',
        'date'    => '9 January 2025',
        'image'   => 'images/news/producer-camp.webp',
    ],
    [
        'tag'     => 'Live Session',
        'title'   => 'LUQMAN Records Stripped-Back Acoustic Session',
        'excerpt' => 'LUQMAN’s latest live session pares the arrangement down to voice, guitar, and a room quiet enough to let the song breathe.',
        'date'    => '20 December 2024',
        'image'   => 'images/news/acoustic-session.webp',
    ],
];

$load_more_items = array_map(
    static function ($item) {
        $item['image_url'] = asset($item['image']);
        unset($item['image']);

        return $item;
    },
    $news_items
);

?>
<?php
component('sections/hero', [
    'section_label' => 'News & Updates',
    'title_html'    => 'LATEST<br><span class="section-hero__highlight text-[var(--accent)]">' . htmlspecialchars(brand('brand_wordmark'), ENT_QUOTES, 'UTF-8') . '</span>',
]);
?>

  <div class="news-list flex flex-col gap-0.5 bg-neutral-950 px-5 pb-20 md:px-6 lg:px-12" id="news-list">
    <?php foreach ($news_items as $index => $item): ?>
      <article
        class="news-list-item group grid hover:bg-neutral-800 w-full min-w-0 max-w-full grid-cols-1 items-center gap-8 overflow-hidden border-b border-neutral-800 bg-neutral-900 px-8 py-7 text-inherit md:grid-cols-[280px_1fr_auto]"
        data-news-item
      >
        <div class="news-list-img hidden aspect-video w-full overflow-hidden md:block">
          <div class="news-list-img-inner h-full w-full">
            <img
              class="block h-full w-full object-cover"
              src="<?= asset($item['image']); ?>"
              alt=""
              loading="<?= $index < 3 ? 'eager' : 'lazy'; ?>"
            >
          </div>
        </div>
        <div class="news-list-content min-w-0">
          <div class="news-list-tag text-xs tracking-widest mb-2.5 uppercase font-mono"><?= htmlspecialchars($item['tag'], ENT_QUOTES, 'UTF-8'); ?></div>
          <h2 class="news-list-title group-hover:text-[var(--accent)] text-[1.8rem] mb-2.5 break-words font-display leading-none"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
          <p class="news-list-excerpt text-neutral-500 text-sm font-light max-w-[520px] break-words leading-[1.6]"><?= htmlspecialchars($item['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <time class="news-list-date text-neutral-500 text-xs tracking-wider whitespace-nowrap font-mono md:text-right" datetime="<?= date('Y-m-d', strtotime($item['date'])); ?>">
          <?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8'); ?>
        </time>
      </article>
    <?php endforeach; ?>
  </div>

  <div class="news-load-more flex flex-col items-center gap-3.5 bg-neutral-950 px-5 pb-24 md:px-6 lg:px-12">
    <button
      class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase font-mono"
      type="button"
      id="news-load-more"
      data-max-loads="5"
    >
      Load More
    </button>
    <p class="news-load-more__status text-neutral-500 text-sm font-mono" id="news-load-more-status" aria-live="polite">
      Showing 10 stories
    </p>
  </div>

  <script type="application/json" id="news-load-more-data">
    <?= json_encode($load_more_items, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
  </script>

<?php
$home_artists = [
    ['name' => 'HAZE',  'genre' => 'R&B / Alt-Soul',    'number' => '01', 'variant' => '1', 'slug' => 'haze'],
    ['name' => 'RYN',   'genre' => 'Pop / Indie',       'number' => '02', 'variant' => '2', 'slug' => 'ryn'],
    ['name' => 'ZAFRI', 'genre' => 'Hip-Hop / Trap',    'number' => '03', 'variant' => '3', 'slug' => 'zafri'],
    ['name' => 'DARA',  'genre' => 'Neo-Soul / Jazz',   'number' => '04', 'variant' => '4', 'slug' => 'dara'],
    ['name' => 'MXLAN', 'genre' => 'Electronic / EDM',  'number' => '05', 'variant' => '5', 'slug' => 'mxlan'],
];
?>
<section class="home-artists bg-neutral-950 px-5 py-16 md:px-6 md:py-20 lg:px-12">
  <div class="flex flex-col items-start gap-6 mb-8 md:flex-row md:items-end md:justify-between md:mb-12">
    <div>
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Our Artists</div>
      <h2 class="font-display">LOCAL<br>TALENT</h2>
    </div>
    <a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest uppercase no-underline font-mono" href="<?= page_url('artists'); ?>">
      All Artists
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    </a>
  </div>

  <div class="grid grid-cols-2 gap-0.5 md:grid-cols-3 lg:grid-cols-5">
    <?php foreach ($home_artists as $artist): ?>
      <?php component('cards/artist', ['artist' => $artist]); ?>
    <?php endforeach; ?>
  </div>
</section>

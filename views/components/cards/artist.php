<?php
$artist = is_array($artist ?? null) ? $artist : [];

$name       = (string) ($artist['name'] ?? '');
$genre      = (string) ($artist['genre'] ?? '');
$number     = (string) ($artist['number'] ?? '');
$variant    = (string) ($artist['variant'] ?? '');
$slug       = trim((string) ($artist['slug'] ?? ''));
$variant_id = preg_replace('/[^0-9]/', '', $variant);
$image_slug = preg_replace('/[^a-z0-9-]/', '', strtolower($slug));
$image_path = '';

if ($variant_id === '') {
    $variant_id = '1';
}

if ($image_slug !== '') {
    $candidate_image = 'images/artists/' . $image_slug . '.webp';
    $candidate_path  = __DIR__ . '/../../../assets/' . $candidate_image;

    if (is_file($candidate_path)) {
        $image_path = $candidate_image;
    }
}

$card_href     = page_url('artist-detail');

if ($slug !== '') {
    $card_href .= '?artist=' . rawurlencode($slug);
}

$aria_label = $name !== '' ? 'View ' . $name . ' profile' : 'View artist profile';
?>
<a class="card-artist group card-artist--v<?= htmlspecialchars($variant_id, ENT_QUOTES, 'UTF-8'); ?> relative block aspect-[2/3] cursor-pointer overflow-hidden bg-neutral-900 text-inherit no-underline" href="<?= htmlspecialchars($card_href, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?= htmlspecialchars($aria_label, ENT_QUOTES, 'UTF-8'); ?>">
  <div class="card-artist__bg absolute inset-0">
    <?php if ($image_path !== ''): ?>
      <img
        class="card-artist__image block h-full w-full object-cover object-top"
        src="<?= asset($image_path); ?>"
        alt=""
        loading="lazy"
      >
    <?php elseif ($variant_id === '1'): ?>
      <svg class="absolute left-1/2 top-[10%] -translate-x-1/2 opacity-35" width="180" height="280" viewBox="0 0 180 280">
        <ellipse cx="90" cy="54" rx="36" ry="40" fill="rgba(200,80,255,0.4)"/>
        <rect x="38" y="94" width="104" height="120" rx="5" fill="rgba(200,80,255,0.25)"/>
        <rect x="14" y="108" width="28" height="94" rx="5" fill="rgba(200,80,255,0.18)"/>
        <rect x="138" y="108" width="28" height="94" rx="5" fill="rgba(200,80,255,0.18)"/>
        <rect x="42" y="214" width="38" height="66" rx="5" fill="rgba(200,80,255,0.25)"/>
        <rect x="100" y="214" width="38" height="66" rx="5" fill="rgba(200,80,255,0.25)"/>
      </svg>
    <?php elseif ($variant_id === '2'): ?>
      <svg class="absolute left-1/2 top-[10%] -translate-x-1/2 opacity-35" width="180" height="280" viewBox="0 0 180 280">
        <ellipse cx="90" cy="50" rx="32" ry="36" fill="rgba(255,58,30,0.4)"/>
        <rect x="42" y="86" width="96" height="116" rx="5" fill="rgba(255,58,30,0.25)"/>
        <rect x="16" y="102" width="28" height="88" rx="5" fill="rgba(255,58,30,0.18)"/>
        <rect x="136" y="102" width="28" height="88" rx="5" fill="rgba(255,58,30,0.18)"/>
        <rect x="44" y="202" width="36" height="78" rx="5" fill="rgba(255,58,30,0.25)"/>
        <rect x="100" y="202" width="36" height="78" rx="5" fill="rgba(255,58,30,0.25)"/>
      </svg>
    <?php elseif ($variant_id === '3'): ?>
      <svg class="absolute left-1/2 top-[10%] -translate-x-1/2 opacity-35" width="180" height="280" viewBox="0 0 180 280">
        <ellipse cx="90" cy="52" rx="34" ry="38" fill="rgba(0,207,255,0.4)"/>
        <rect x="40" y="90" width="100" height="118" rx="5" fill="rgba(0,207,255,0.25)"/>
        <rect x="14" y="106" width="28" height="90" rx="5" fill="rgba(0,207,255,0.18)"/>
        <rect x="138" y="106" width="28" height="90" rx="5" fill="rgba(0,207,255,0.18)"/>
        <rect x="42" y="208" width="37" height="72" rx="5" fill="rgba(0,207,255,0.25)"/>
        <rect x="101" y="208" width="37" height="72" rx="5" fill="rgba(0,207,255,0.25)"/>
      </svg>
    <?php endif; ?>
  </div>
  <div class="card-artist__overlay absolute inset-0"></div>
  <div class="card-artist__hover absolute inset-0 flex items-center justify-center"><div class="card-artist__view-btn text-[var(--accent)] text-xs tracking-widest uppercase font-mono">View Profile</div></div>
  <div class="card-artist__info absolute bottom-0 left-0 right-0 px-6 py-7">
    <div class="card-artist__number text-neutral-500 text-xs tracking-widest mb-1.5 font-mono"><?= htmlspecialchars($number, ENT_QUOTES, 'UTF-8'); ?></div>
    <div class="card-artist__name group-hover:text-[var(--accent)] text-3xl font-display"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></div>
    <div class="card-artist__genre text-neutral-500 text-xs tracking-wider mt-1 uppercase font-mono"><?= htmlspecialchars($genre, ENT_QUOTES, 'UTF-8'); ?></div>
  </div>
</a>

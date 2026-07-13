<?php
$page_title   = 'Artists — ' . brand('company_name_upper');
$page_current = 'artists';
$artists      = [
    ['name' => 'HAZE',   'genre' => 'R&B / Alt-Soul',      'number' => '01', 'variant' => '1', 'slug' => 'haze'],
    ['name' => 'RYN',    'genre' => 'Pop / Indie',         'number' => '02', 'variant' => '2', 'slug' => 'ryn'],
    ['name' => 'ZAFRI',  'genre' => 'Hip-Hop / Trap',      'number' => '03', 'variant' => '3', 'slug' => 'zafri'],
    ['name' => 'DARA',   'genre' => 'Neo-Soul / Jazz',     'number' => '04', 'variant' => '4', 'slug' => 'dara'],
    ['name' => 'MXLAN',  'genre' => 'Electronic / EDM',    'number' => '05', 'variant' => '5', 'slug' => 'mxlan'],
    ['name' => 'SYAZ',   'genre' => 'Indie Rock / Alt',    'number' => '06', 'variant' => '6', 'slug' => 'syaz'],
    ['name' => 'LUQMAN', 'genre' => 'Malay Pop / Ballad', 'number' => '07', 'variant' => '7', 'slug' => 'luqman'],
];

?>
<?php
component('sections/hero', [
    'section_label' => 'Our Roster',
    'title_html'    => 'ARTIS<br><span class="section-hero__highlight text-[var(--accent)]">' . htmlspecialchars(brand('brand_wordmark'), ENT_QUOTES, 'UTF-8') . '</span>',
    'description'   => 'From the studio to the stage, these are the voices shaping a new generation of Malaysian music.',
]);
?>
<?php component('grids/artists', ['artists' => $artists]); ?>

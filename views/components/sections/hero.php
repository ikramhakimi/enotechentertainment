<?php
$section_class = trim((string) ($section_class ?? ''));
$section_label = (string) ($section_label ?? '');
$title_html    = (string) ($title_html ?? '');
$description   = (string) ($description ?? '');
$actions_html  = (string) ($actions_html ?? '');
$actions_class = trim((string) ($actions_class ?? ''));
$title_tag     = (string) ($title_tag ?? 'h1');

$allowed_title_tags = ['h1', 'h2', 'h3'];
$title_tag = in_array($title_tag, $allowed_title_tags, true) ? $title_tag : 'h1';

$hero_classes = 'section-hero relative overflow-hidden bg-neutral-950 px-5 pb-20 pt-40 md:px-6 lg:px-12';
if ($section_class !== '') {
    $hero_classes .= ' ' . $section_class;
}

$hero_actions_classes = 'section-hero__actions mt-8 flex flex-wrap gap-3';
if ($actions_class !== '') {
    $hero_actions_classes .= ' ' . $actions_class;
}
?>
<section class="<?= htmlspecialchars($hero_classes, ENT_QUOTES, 'UTF-8'); ?>">
  <?php if ($section_label !== ''): ?>
    <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono"><?= htmlspecialchars($section_label, ENT_QUOTES, 'UTF-8'); ?></div>
  <?php endif; ?>

  <?php if ($title_html !== ''): ?>
    <<?= $title_tag; ?> class="section-hero__title uppercase font-display"><?= $title_html; ?></<?= $title_tag; ?>>
  <?php endif; ?>

  <?php if ($description !== ''): ?>
    <p class="section-hero__description text-neutral-500 mt-5 font-light max-w-[480px] text-base leading-[1.7]"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></p>
  <?php endif; ?>

  <?php if ($actions_html !== ''): ?>
    <div class="<?= htmlspecialchars($hero_actions_classes, ENT_QUOTES, 'UTF-8'); ?>">
      <?= $actions_html; ?>
    </div>
  <?php endif; ?>
</section>

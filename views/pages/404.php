<?php
$page_title   = '404 — ' . brand('company_name_upper');
$page_current = '404';
?>
<?php
ob_start();
?>
<a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase no-underline font-mono" href="<?= page_url('home'); ?>">
  Back to Home
  <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
</a>
<?php
$not_found_actions = ob_get_clean();

component('sections/hero', [
    'section_label' => 'Page Not Found',
    'title_html'    => '404<br><span class="section-hero__highlight text-[var(--accent)]">NOT FOUND</span>',
    'description'   => 'Sorry, the page you are looking for does not exist or has been moved.',
    'actions_html'  => $not_found_actions,
    'actions_class' => 'section-hero__actions--compact',
]);
?>

<?php
$mobile_link_class = 'font-display cursor-pointer border-b border-neutral-800 py-3 text-5xl tracking-normal text-neutral-100 no-underline';
?>
<div
  id="mobile-menu"
  class="fixed inset-0 z-40 hidden flex-col gap-2 bg-[rgba(8,8,8,0.97)] px-8 pb-10 pt-25"
>
  <a class="<?= $mobile_link_class; ?>" href="<?= page_url('home'); ?>">HOME</a>
  <a class="<?= $mobile_link_class; ?>" href="<?= page_url('artists'); ?>">ARTISTS</a>
  <a class="<?= $mobile_link_class; ?>" href="<?= page_url('releases'); ?>">RELEASES</a>
  <a class="<?= $mobile_link_class; ?>" href="<?= page_url('news'); ?>">NEWS</a>
  <a class="<?= $mobile_link_class; ?>" href="<?= page_url('about'); ?>">ABOUT</a>
  <a class="font-display cursor-pointer py-3 text-5xl tracking-normal text-[var(--accent)] no-underline" href="<?= page_url('booking'); ?>">BOOKING</a>
</div>

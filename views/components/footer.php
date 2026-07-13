  <footer class="border-t border-neutral-800 bg-neutral-950 px-5 pb-6 pt-10 md:px-6 md:pb-10 md:pt-16 lg:px-12">
    <div class="footer-top mb-15 grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
      <div class="footer-brand">
        <a class="footer-logo text-3xl mb-4 inline-block cursor-pointer no-underline font-display" href="<?= page_url('home'); ?>"><?= htmlspecialchars(brand('brand_wordmark'), ENT_QUOTES, 'UTF-8'); ?><span class="text-[var(--accent)]">.</span></a>
        <p class="footer-tagline text-neutral-500 text-sm font-light mb-6 max-w-[280px] leading-[1.65]"><?= htmlspecialchars(brand('tagline'), ENT_QUOTES, 'UTF-8'); ?>. A music label nurturing local talent for the global stage.</p>
        <div class="footer-social flex gap-2.5">
          <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="Instagram">IG</a>
          <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="TikTok">TK</a>
          <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="YouTube">YT</a>
          <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="Spotify">SP</a>
        </div>
      </div>
      <div class="footer-col">
        <div class="footer-col-title text-neutral-500 text-xs tracking-widest uppercase font-mono">Navigation</div>
        <ul class="flex list-none flex-col gap-2.5">
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('home'); ?>">Home</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('artists'); ?>">Artists</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('releases'); ?>">Releases</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('news'); ?>">News</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('about'); ?>">About</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <div class="footer-col-title text-neutral-500 text-xs tracking-widest uppercase font-mono">Artists</div>
        <ul class="flex list-none flex-col gap-2.5">
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('artist-detail'); ?>">HAZE</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('artist-detail'); ?>">RYN</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('artist-detail'); ?>">ZAFRI</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('artist-detail'); ?>">DARA</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('artist-detail'); ?>">MXLAN</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <div class="footer-col-title text-neutral-500 text-xs tracking-widest uppercase font-mono">Contact</div>
        <ul class="flex list-none flex-col gap-2.5">
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="<?= page_url('booking'); ?>">Booking</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="mailto:<?= htmlspecialchars(brand('email_general'), ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars(brand('email_general'), ENT_QUOTES, 'UTF-8'); ?></a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="#">Terms of Use</a></li>
          <li><a class="text-sm text-neutral-500 hover:text-neutral-100 no-underline" href="#">Privacy</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom text-neutral-500 text-xs tracking-wider flex flex-wrap items-center justify-between gap-3 border-t border-neutral-800 pt-6 uppercase font-mono">
      <span>© <?= htmlspecialchars(brand('copyright_year'), ENT_QUOTES, 'UTF-8'); ?> <?= htmlspecialchars(brand('legal_name'), ENT_QUOTES, 'UTF-8'); ?>. All rights reserved.</span>
      <span><?= htmlspecialchars(brand('location'), ENT_QUOTES, 'UTF-8'); ?></span>
      <span class="text-[var(--accent)]"><?= htmlspecialchars(strtoupper(brand('tagline')), ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
  </footer>

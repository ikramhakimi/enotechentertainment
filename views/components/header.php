<nav
  id="main-nav"
  class="fixed inset-x-0 top-0 z-50 flex items-center justify-between px-5 py-4 transition-[background,padding] duration-400 md:px-6 md:py-4.5 lg:px-12 lg:py-5.5"
>
  <a class="nav-logo relative cursor-pointer no-underline" href="<?= page_url('home'); ?>">
    <img
      class="h-9 w-auto"
      src="<?= asset('images/logo-enotech.svg'); ?>"
      alt="<?= htmlspecialchars(brand('company_name'), ENT_QUOTES, 'UTF-8'); ?> logo"
    >
  </a>
  <div class="nav-links hidden items-center gap-9 lg:flex">
    <a href="<?= page_url('home'); ?>" data-page="home" class="text-xs font-mono uppercase no-underline hover:text-neutral-100 <?= is_page_current('home', $page_current) ? 'active text-neutral-100' : 'text-neutral-500'; ?>">Home</a>
    <a href="<?= page_url('artists'); ?>" data-page="artists" class="text-xs font-mono uppercase no-underline hover:text-neutral-100 <?= is_page_current('artists', $page_current) ? 'active text-neutral-100' : 'text-neutral-500'; ?>">Artists</a>
    <a href="<?= page_url('releases'); ?>" data-page="releases" class="text-xs font-mono uppercase no-underline hover:text-neutral-100 <?= is_page_current('releases', $page_current) ? 'active text-neutral-100' : 'text-neutral-500'; ?>">Releases</a>
    <a href="<?= page_url('news'); ?>" data-page="news" class="text-xs font-mono uppercase no-underline hover:text-neutral-100 <?= is_page_current('news', $page_current) ? 'active text-neutral-100' : 'text-neutral-500'; ?>">News</a>
    <a href="<?= page_url('about'); ?>" data-page="about" class="text-xs font-mono uppercase no-underline hover:text-neutral-100 <?= is_page_current('about', $page_current) ? 'active text-neutral-100' : 'text-neutral-500'; ?>">About</a>
    <a class="nav-cta inline-block cursor-pointer border-0 bg-[var(--accent)] px-5.5 py-2.5 text-xs tracking-widest !font-bold text-black uppercase no-underline transition-[background,transform] hover:bg-[var(--accent2)] hover:text-white <?= active_class('booking', $page_current); ?> font-mono" href="<?= page_url('booking'); ?>">Booking</a>
  </div>
  <div
    class="nav-hamburger flex cursor-pointer flex-col gap-[5px] lg:hidden"
    id="hamburger"
    role="button"
    tabindex="0"
    aria-label="Toggle navigation menu"
  >
    <span class="block h-[1.5px] w-6 bg-neutral-100 transition"></span>
    <span class="block h-[1.5px] w-6 bg-neutral-100 transition"></span>
    <span class="block h-[1.5px] w-6 bg-neutral-100 transition"></span>
  </div>
</nav>

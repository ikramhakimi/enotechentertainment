/* ─── CURSOR ─────────────────────────────────────────────── */
const dot = document.getElementById('cursor-dot');
const ring = document.getElementById('cursor-ring');
let mx = 0;
let my = 0;
let rx = 0;
let ry = 0;

document.addEventListener('mousemove', (e) => {
  mx = e.clientX;
  my = e.clientY;
});

(function animCursor() {
  if (dot && ring) {
    dot.style.left = mx + 'px';
    dot.style.top = my + 'px';
    rx += (mx - rx) * 0.14;
    ry += (my - ry) * 0.14;
    ring.style.left = rx + 'px';
    ring.style.top = ry + 'px';
  }
  requestAnimationFrame(animCursor);
})();

/* ─── NAV SCROLL ─────────────────────────────────────────── */
const nav = document.getElementById('main-nav');
if (nav) {
  const navScrolledClasses = [
    'border-b',
    'border-neutral-800',
    'bg-neutral-950/90',
    'backdrop-blur-[14px]',
    '!px-5',
    '!py-3.5',
    'md:!px-6',
    'lg:!px-12',
  ];

  const syncNavScrolled = () => {
    const isScrolled = window.scrollY > 60;

    nav.classList.toggle('scrolled', isScrolled);
    navScrolledClasses.forEach((className) => {
      nav.classList.toggle(className, isScrolled);
    });
  };

  syncNavScrolled();
  window.addEventListener('scroll', syncNavScrolled);
}

/* ─── MOBILE MENU ────────────────────────────────────────── */
let menuOpen = false;

const resetHamburger = () => {
  const bars = document.querySelectorAll('.nav-hamburger span');
  bars.forEach((bar) => {
    bar.style.cssText = '';
  });
};

const toggleMenu = () => {
  const menu = document.getElementById('mobile-menu');
  if (!menu) return;

  menuOpen = !menuOpen;
  menu.style.display = menuOpen ? 'flex' : 'none';

  const bars = document.querySelectorAll('.nav-hamburger span');
  if (!bars.length) return;

  if (menuOpen) {
    bars[0].style.cssText = 'transform:translateY(6.5px) rotate(45deg)';
    bars[1].style.opacity = '0';
    bars[2].style.cssText = 'transform:translateY(-6.5px) rotate(-45deg)';
  } else {
    resetHamburger();
  }
};

const hamburger = document.getElementById('hamburger');
if (hamburger) {
  hamburger.addEventListener('click', toggleMenu);
  hamburger.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      toggleMenu();
    }
  });
}

document.querySelectorAll('#mobile-menu a').forEach((link) => {
  link.addEventListener('click', () => {
    menuOpen = false;
    const menu = document.getElementById('mobile-menu');
    if (menu) menu.style.display = 'none';
    resetHamburger();
  });
});

/* ─── FORM SUBMIT ────────────────────────────────────────── */
const handleSubmit = (btn) => {
  btn.innerHTML = '✓ Message Sent!';
  btn.disabled = true;
  setTimeout(() => {
    btn.innerHTML = 'Send Enquiry <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
    btn.disabled = false;
  }, 3000);
};

const submitButton = document.querySelector('.form-submit');
if (submitButton) {
  submitButton.addEventListener('click', () => {
    handleSubmit(submitButton);
  });
}

/* ─── ENTRANCE ANIMATIONS (Intersection Observer) ────────── */
const observer =
  'IntersectionObserver' in window
    ? new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.style.opacity = '1';
              entry.target.style.transform = 'translateY(0)';
            }
          });
        },
        { threshold: 0.1 }
      )
    : null;

function prepareReveal(el) {
  if (!observer || !el) return;

  el.style.opacity = '0';
  el.style.transform = 'translateY(24px)';
  el.style.transition = 'opacity 0.6s var(--ease), transform 0.6s var(--ease)';
  observer.observe(el);
}

function setupObserver() {
  if (!observer) return;

  document
    .querySelectorAll(
      '.card-artist, .news-card, .news-list-item, .release-full-card, .stat-item, .team-card'
    )
    .forEach(prepareReveal);
}
setupObserver();

/* Stagger grid items */
document
  .querySelectorAll(
    '.home-artists .card-artist, .grid-artists .card-artist, .releases-grid-full .release-full-card, .news-grid .news-card'
  )
  .forEach((el, i) => {
    el.style.transitionDelay = i * 0.08 + 's';
  });

/* ─── NEWS LOAD MORE ─────────────────────────────────────── */
const newsList = document.getElementById('news-list');
const newsLoadMoreButton = document.getElementById('news-load-more');
const newsLoadMoreStatus = document.getElementById('news-load-more-status');
const newsLoadMoreData = document.getElementById('news-load-more-data');

const escapeHtml = (value) =>
  String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');

const formatNewsDate = (date) =>
  new Intl.DateTimeFormat('en-GB', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(date);

const shuffleItems = (items) => {
  const shuffled = [...items];

  for (let i = shuffled.length - 1; i > 0; i -= 1) {
    const j = Math.floor(Math.random() * (i + 1));
    [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
  }

  return shuffled;
};

const createNewsItem = (item, date) => {
  const article = document.createElement('article');
  const isoDate = date.toISOString().slice(0, 10);
  const displayDate = formatNewsDate(date);

  article.className =
    'news-list-item group grid hover:bg-neutral-800 w-full min-w-0 max-w-full grid-cols-1 items-center gap-8 overflow-hidden border-b border-neutral-800 bg-neutral-900 px-8 py-7 text-inherit md:grid-cols-[280px_1fr_auto]';
  article.dataset.newsItem = '';
  article.innerHTML = `
    <div class="news-list-img hidden aspect-video w-full overflow-hidden md:block">
      <div class="news-list-img-inner h-full w-full">
        <img class="block h-full w-full object-cover" src="${escapeHtml(item.image_url)}" alt="" loading="lazy">
      </div>
    </div>
    <div class="news-list-content min-w-0">
      <div class="news-list-tag text-xs tracking-widest mb-2.5 uppercase font-mono">${escapeHtml(item.tag)}</div>
      <h2 class="news-list-title group-hover:text-[var(--accent)] text-[1.8rem] mb-2.5 break-words font-display leading-none">${escapeHtml(item.title)}</h2>
      <p class="news-list-excerpt text-neutral-500 text-sm font-light max-w-[520px] break-words leading-[1.6]">${escapeHtml(item.excerpt)}</p>
    </div>
    <time class="news-list-date text-neutral-500 text-xs tracking-wider whitespace-nowrap font-mono md:text-right" datetime="${isoDate}">${displayDate}</time>
  `;

  return article;
};

if (newsList && newsLoadMoreButton && newsLoadMoreData) {
  let loadCount = 0;
  const maxLoads = Number(newsLoadMoreButton.dataset.maxLoads || 5);
  const baseNewsItems = JSON.parse(newsLoadMoreData.textContent || '[]');

  newsLoadMoreButton.addEventListener('click', () => {
    if (loadCount >= maxLoads || !baseNewsItems.length) return;

    const batch = shuffleItems(baseNewsItems);
    const fragment = document.createDocumentFragment();
    const batchStartDate = new Date(Date.UTC(2026, 0, 31));

    batch.forEach((item, index) => {
      const itemDate = new Date(batchStartDate);
      itemDate.setUTCDate(batchStartDate.getUTCDate() - loadCount * 14 - index);

      const article = createNewsItem(item, itemDate);
      fragment.appendChild(article);
      prepareReveal(article);
    });

    newsList.appendChild(fragment);
    loadCount += 1;

    const totalStories = 10 + loadCount * baseNewsItems.length;
    if (newsLoadMoreStatus) {
      newsLoadMoreStatus.textContent = `Showing ${totalStories} stories`;
    }

    if (loadCount >= maxLoads) {
      newsLoadMoreButton.disabled = true;
      newsLoadMoreButton.textContent = 'All News Loaded';
      if (newsLoadMoreStatus) {
        newsLoadMoreStatus.textContent = `Showing ${totalStories} stories. You have reached the end.`;
      }
    }
  });
}

/* ─── PLAY BTN ANIMATION ─────────────────────────────────── */
document.querySelectorAll('.play-btn').forEach((btn) => {
  btn.addEventListener('click', function onPlayClick() {
    this.classList.add('!bg-[var(--accent2)]');
    setTimeout(() => {
      this.classList.remove('!bg-[var(--accent2)]');
    }, 500);
  });
});

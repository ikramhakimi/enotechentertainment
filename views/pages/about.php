<?php
$page_title   = 'About — ' . brand('company_name_upper');
$page_current = 'about';

?>
  <section class="about-hero relative grid grid-cols-1 items-center gap-20 overflow-hidden bg-neutral-950 px-5 pb-25 pt-40 md:px-6 lg:grid-cols-2 lg:px-12">
    <div class="about-text">
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Our Story</div>
      <h2 class="font-display">MUSIC<br>WITHOUT<br><span class="text-[var(--accent)]">LIMITS.</span></h2>
      <p class="about-body text-neutral-500 text-base font-light mb-6 leading-[1.8]"><?= htmlspecialchars(brand('company_name'), ENT_QUOTES, 'UTF-8'); ?> was founded in 2021 with one vision: to develop bold, authentic Malaysian artists with global relevance. We believe local music should not have to compromise to reach the world stage.</p>
      <p class="about-body text-neutral-500 text-base font-light mb-6 leading-[1.8]">From our Kuala Lumpur studio, we nurture young talent with a strong sense of identity, blending Malaysian roots with a modern, limitless creative outlook.</p>
      <a class="btn border border-neutral-100 bg-transparent text-neutral-100 hover:bg-neutral-100 hover:text-neutral-950 text-xs tracking-widest !font-bold btn--accent !border-[var(--accent)] !bg-[var(--accent)] !text-black hover:!border-[var(--accent2)] hover:!bg-[var(--accent2)] hover:!text-white uppercase no-underline font-mono" href="<?= page_url('booking'); ?>">
        Work With Us
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      </a>
    </div>
    <div class="about-visual relative aspect-[4/5] overflow-hidden">
      <div class="about-visual-inner h-full w-full">
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice">
          <defs>
            <radialGradient id="avg" cx="40%" cy="30%">
              <stop offset="0%" stop-color="rgba(255,58,30,0.2)"/>
              <stop offset="60%" stop-color="rgba(255,58,30,0.05)"/>
              <stop offset="100%" stop-color="transparent"/>
            </radialGradient>
          </defs>
          <rect width="400" height="500" fill="url(#avg)"/>
          <!-- VOLTA wordmark -->
          <text x="200" y="260" font-family="Bebas Neue" font-size="80" fill="rgba(255,58,30,0.08)" text-anchor="middle" letter-spacing="8"><?= htmlspecialchars(brand('brand_wordmark'), ENT_QUOTES, 'UTF-8'); ?></text>
          <text x="200" y="310" font-family="Bebas Neue" font-size="30" fill="rgba(255,58,30,0.06)" text-anchor="middle" letter-spacing="20">RECORDS</text>
          <!-- Geometric -->
          <circle cx="200" cy="250" r="160" fill="none" stroke="rgba(255,58,30,0.07)" stroke-width="1"/>
          <circle cx="200" cy="250" r="110" fill="none" stroke="rgba(255,58,30,0.05)" stroke-width="1" stroke-dasharray="6 10"/>
          <line x1="40" y1="250" x2="360" y2="250" stroke="rgba(255,58,30,0.05)" stroke-width="1"/>
          <line x1="200" y1="90" x2="200" y2="410" stroke="rgba(255,58,30,0.05)" stroke-width="1"/>
        </svg>
      </div>
    </div>
  </section>

  <div class="stats-row grid border-y border-neutral-800 grid-cols-2 bg-neutral-900 px-5 md:px-6 lg:grid-cols-4 lg:px-12">
    <div class="stat-item border-r border-neutral-800 px-10 py-12 first:pl-0 last:border-r-0">
      <div class="stat-number text-[var(--accent)] font-display leading-none">07</div>
      <div class="stat-label text-neutral-500 text-xs tracking-widest mt-2 uppercase font-mono">Artists on Roster</div>
    </div>
    <div class="stat-item border-r border-neutral-800 px-10 py-12 first:pl-0 last:border-r-0">
      <div class="stat-number text-[var(--accent)] font-display leading-none">42</div>
      <div class="stat-label text-neutral-500 text-xs tracking-widest mt-2 uppercase font-mono">Official Releases</div>
    </div>
    <div class="stat-item border-r border-neutral-800 px-10 py-12 first:pl-0 last:border-r-0">
      <div class="stat-number text-[var(--accent)] font-display leading-none">8.5M</div>
      <div class="stat-label text-neutral-500 text-xs tracking-widest mt-2 uppercase font-mono">Monthly Streams</div>
    </div>
    <div class="stat-item border-r border-neutral-800 px-10 py-12 first:pl-0 last:border-r-0">
      <div class="stat-number text-[var(--accent)] font-display leading-none">4th</div>
      <div class="stat-label text-neutral-500 text-xs tracking-widest mt-2 uppercase font-mono">Years Operating</div>
    </div>
  </div>

  <section class="team-section bg-neutral-950 px-5 py-20 md:px-6 lg:px-12">
    <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Our Team</div>
    <h2 class="font-display mb-0">THE PEOPLE<br>BEHIND THE MUSIC</h2>
    <div class="team-grid mt-12 grid grid-cols-1 gap-0.5 md:grid-cols-2 lg:grid-cols-3">
      <div class="team-card relative overflow-hidden bg-neutral-900 p-8">
        <div class="team-avatar ta-1 mb-5 h-16 w-16 rounded-full border border-neutral-800"></div>
        <div class="team-name text-2xl font-display">ADAM FARIS</div>
        <div class="team-role text-[var(--accent)] text-xs tracking-widest my-1.5 mb-3.5 uppercase font-mono">Founder & CEO</div>
        <p class="team-bio text-neutral-500 text-sm font-light leading-[1.65]">Spent 8 years at EMI Malaysia before founding <?= htmlspecialchars(brand('brand_short'), ENT_QUOTES, 'UTF-8'); ?> in 2021. The visionary behind the label's identity.</p>
      </div>
      <div class="team-card relative overflow-hidden bg-neutral-900 p-8">
        <div class="team-avatar ta-2 mb-5 h-16 w-16 rounded-full border border-neutral-800"></div>
        <div class="team-name text-2xl font-display">SARAH NADIA</div>
        <div class="team-role text-[var(--accent)] text-xs tracking-widest my-1.5 mb-3.5 uppercase font-mono">Creative Director</div>
        <p class="team-bio text-neutral-500 text-sm font-light leading-[1.65]">Specializes in visual identity and artistic direction. Leads the overall aesthetic for the label and its artists.</p>
      </div>
      <div class="team-card relative overflow-hidden bg-neutral-900 p-8">
        <div class="team-avatar ta-3 mb-5 h-16 w-16 rounded-full border border-neutral-800"></div>
        <div class="team-name text-2xl font-display">HAFIZ RAZAK</div>
        <div class="team-role text-[var(--accent)] text-xs tracking-widest my-1.5 mb-3.5 uppercase font-mono">A&R Director</div>
        <p class="team-bio text-neutral-500 text-sm font-light leading-[1.65]"><?= htmlspecialchars(brand('brand_short'), ENT_QUOTES, 'UTF-8'); ?>'s lead talent scout. Has discovered more than 10 artists now making waves in the local music industry.</p>
      </div>
    </div>
  </section>

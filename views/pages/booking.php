<?php
$page_title   = 'Booking — ' . brand('company_name_upper');
$page_current = 'booking';

?>
  <div class="booking-layout grid min-h-screen grid-cols-1 items-start gap-20 bg-neutral-950 px-5 pb-15 pt-30 md:grid-cols-[1fr_1.2fr] md:px-6 md:pb-25 md:pt-40 lg:px-12">
    <div class="booking-info">
      <div class="section-label text-[var(--accent)] text-xs tracking-widest uppercase font-mono">Contact Us</div>
      <h2 class="mb-6 font-display">BOOK<br>AN<br><span class="text-[var(--accent)]"><?= htmlspecialchars(brand('brand_wordmark'), ENT_QUOTES, 'UTF-8'); ?> ARTIST.</span></h2>
      <p class="mb-8 text-sm text-neutral-500 font-light leading-[1.75]">Interested in booking our artists for a concert, festival, collaboration, or media opportunity? Fill in the form and our team will contact you within 48 hours.</p>
      <div class="contact-detail mb-10 flex flex-col gap-4">
        <div class="cd-item flex items-start gap-3.5">
          <div class="cd-icon text-[var(--accent)] text-xs flex h-10 w-10 shrink-0 items-center justify-center border border-neutral-800 font-mono">@</div>
          <div>
            <div class="cd-label text-neutral-500 text-xs tracking-wider mb-1 uppercase font-mono">Email</div>
            <div class="cd-value text-sm font-medium"><?= htmlspecialchars(brand('email_booking'), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>
        </div>
        <div class="cd-item flex items-start gap-3.5">
          <div class="cd-icon text-[var(--accent)] text-xs flex h-10 w-10 shrink-0 items-center justify-center border border-neutral-800 font-mono">KL</div>
          <div>
            <div class="cd-label text-neutral-500 text-xs tracking-wider mb-1 uppercase font-mono">Office</div>
            <div class="cd-value text-sm font-medium">Kuala Lumpur, Malaysia</div>
          </div>
        </div>
        <div class="cd-item flex items-start gap-3.5">
          <div class="cd-icon text-[var(--accent)] text-xs flex h-10 w-10 shrink-0 items-center justify-center border border-neutral-800 font-mono">48</div>
          <div>
            <div class="cd-label text-neutral-500 text-xs tracking-wider mb-1 uppercase font-mono">Response Time</div>
            <div class="cd-value text-sm font-medium">48 hours (business days)</div>
          </div>
        </div>
      </div>
      <div class="footer-social flex gap-2.5">
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="Instagram">IG</a>
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="TikTok">TK</a>
        <a class="social-pill border border-neutral-800 text-neutral-500 hover:border-[var(--accent)] hover:bg-[rgba(255,58,30,0.06)] hover:text-[var(--accent)] text-xs tracking-wider no-underline font-mono" href="#" title="WhatsApp">WA</a>
      </div>
    </div>
    <div class="booking-form bg-neutral-900 p-7 md:p-12">
      <div class="section-label text-[var(--accent)] mb-8 text-xs uppercase font-mono">Enquiry Form</div>
      <div class="form-row grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="form-group mb-6">
          <label class="form-label text-xs tracking-widest mb-2.5 block uppercase font-mono" for="booking-name">Name</label>
          <input id="booking-name" type="text" class="form-control w-full appearance-none border border-neutral-800 bg-neutral-800 text-sm text-neutral-100 outline-none placeholder:text-neutral-500 focus:border-[var(--accent)] focus:bg-[rgba(255,58,30,0.02)]" placeholder="Your full name" autocomplete="name">
        </div>
        <div class="form-group mb-6">
          <label class="form-label text-xs tracking-widest mb-2.5 block uppercase font-mono" for="booking-email">Email</label>
          <input id="booking-email" type="email" class="form-control w-full appearance-none border border-neutral-800 bg-neutral-800 text-sm text-neutral-100 outline-none placeholder:text-neutral-500 focus:border-[var(--accent)] focus:bg-[rgba(255,58,30,0.02)]" placeholder="email@company.com" autocomplete="email">
        </div>
      </div>
      <div class="form-group mb-6">
        <label class="form-label text-xs tracking-widest mb-2.5 block uppercase font-mono" for="booking-company">Company / Organization</label>
        <input id="booking-company" type="text" class="form-control w-full appearance-none border border-neutral-800 bg-neutral-800 text-sm text-neutral-100 outline-none placeholder:text-neutral-500 focus:border-[var(--accent)] focus:bg-[rgba(255,58,30,0.02)]" placeholder="Company or organization name" autocomplete="organization">
      </div>
      <div class="form-row grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="form-group mb-6">
          <label class="form-label text-xs tracking-widest mb-2.5 block uppercase font-mono" for="booking-type">Enquiry Type</label>
          <select id="booking-type" class="form-control w-full appearance-none border border-neutral-800 bg-neutral-800 text-sm text-neutral-100 outline-none placeholder:text-neutral-500 focus:border-[var(--accent)] focus:bg-[rgba(255,58,30,0.02)]">
            <option value="" disabled selected>Select type</option>
            <option>Concert / Performance</option>
            <option>Festival</option>
            <option>Brand Collaboration</option>
            <option>Media / Interview</option>
            <option>Corporate</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group mb-6">
          <label class="form-label text-xs tracking-widest mb-2.5 block uppercase font-mono" for="booking-artist">Artist (Optional)</label>
          <select id="booking-artist" class="form-control w-full appearance-none border border-neutral-800 bg-neutral-800 text-sm text-neutral-100 outline-none placeholder:text-neutral-500 focus:border-[var(--accent)] focus:bg-[rgba(255,58,30,0.02)]">
            <option value="">Any artist</option>
            <option>HAZE</option>
            <option>RYN</option>
            <option>ZAFRI</option>
            <option>DARA</option>
            <option>MXLAN</option>
            <option>SYAZ</option>
            <option>LUQMAN</option>
          </select>
        </div>
      </div>
      <div class="form-group mb-6">
        <label class="form-label text-xs tracking-widest mb-2.5 block uppercase font-mono" for="booking-message">Message</label>
        <textarea id="booking-message" class="form-control w-full appearance-none border border-neutral-800 bg-neutral-800 text-sm text-neutral-100 outline-none placeholder:text-neutral-500 focus:border-[var(--accent)] focus:bg-[rgba(255,58,30,0.02)]" placeholder="Tell us about the event, date, location, and your requirements..."></textarea>
      </div>
      <button class="form-submit border-0 bg-[var(--accent)] text-black hover:bg-[var(--accent2)] hover:text-white text-xs tracking-widest font-bold flex w-full items-center justify-center gap-2.5 p-4.5 uppercase font-mono" type="button">
        Send Enquiry
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>

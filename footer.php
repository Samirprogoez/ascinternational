<?php
/**
 * Template Part: Footer
 * asc International — Site Footer
 */
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400&display=swap');

/* ═══════════════════════════════════════════════════════════════════
   PRE-FOOTER CTA STRIP
═══════════════════════════════════════════════════════════════════ */
.asc-prefooter {
  background: linear-gradient(108deg, #05111f 0%, #0a2240 55%, #05111f 100%);
  padding: 64px 32px;
  font-family: 'DM Sans', sans-serif;
  position: relative;
  overflow: hidden;
}

.asc-prefooter::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,153,238,0.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,153,238,0.06) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
}

.asc-prefooter__inner {
  max-width: 1160px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 40px;
  flex-wrap: wrap;
  position: relative;
  z-index: 1;
}

.asc-prefooter__text h3 {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(26px, 3.5vw, 40px);
  font-weight: 800;
  color: #ffffff;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  line-height: 1.1;
  margin-bottom: 8px;
}

.asc-prefooter__text h3 span { color: #33bbff; }

.asc-prefooter__text p {
  font-size: 14.5px;
  color: rgba(255,255,255,0.6);
  line-height: 1.65;
  max-width: 460px;
}

.asc-prefooter__actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  flex-shrink: 0;
}

.asc-prefooter__btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 28px;
  border-radius: 3px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
  border: 2px solid transparent;
  transition: all 0.22s ease;
  white-space: nowrap;
}

.asc-prefooter__btn svg { width: 13px; height: 13px; transition: transform 0.2s ease; }
.asc-prefooter__btn:hover svg { transform: translateX(3px); }

.asc-prefooter__btn--primary {
  background: #0099ee;
  border-color: #0099ee;
  color: #fff;
}

.asc-prefooter__btn--primary:hover {
  background: #22aaff;
  box-shadow: 0 6px 24px rgba(0,153,238,0.4);
  transform: translateY(-2px);
}

.asc-prefooter__btn--outline {
  background: transparent;
  border-color: rgba(255,255,255,0.25);
  color: rgba(255,255,255,0.85);
}

.asc-prefooter__btn--outline:hover {
  border-color: #fff;
  color: #fff;
  transform: translateY(-2px);
}

/* ═══════════════════════════════════════════════════════════════════
   MAIN FOOTER
═══════════════════════════════════════════════════════════════════ */
.asc-footer {
  background: #03090f;
  font-family: 'DM Sans', sans-serif;
  color: rgba(255,255,255,0.6);
}

/* ─── Top section ─────────────────────────────────────────────────── */
.asc-footer__top {
  padding: 72px 32px 56px;
  border-bottom: 1px solid rgba(0,153,238,0.10);
}

.asc-footer__grid {
  max-width: 1160px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 280px 1fr 1fr 1fr;
  gap: 48px;
}

/* Brand column */
.asc-footer__brand {}

.asc-footer__logo {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  margin-bottom: 20px;
}

.asc-footer__logo-mark {
  width: 36px; height: 36px;
  flex-shrink: 0;
  filter: drop-shadow(0 0 6px rgba(0,153,238,0.4));
}

.asc-footer__logo-mark svg { width: 100%; height: 100%; }

.asc-footer__logo-text { display: flex; flex-direction: column; line-height: 1; }

.asc-footer__logo-name {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 20px;
  font-weight: 800;
  color: #fff;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.asc-footer__logo-tag {
  font-family: 'JetBrains Mono', monospace;
  font-size: 9px;
  color: #0099ee;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  margin-top: 2px;
}

.asc-footer__tagline {
  font-size: 13.5px;
  color: rgba(255,255,255,0.5);
  line-height: 1.72;
  margin-bottom: 24px;
  max-width: 240px;
}

/* Social icons */
.asc-footer__socials {
  display: flex;
  gap: 8px;
  margin-bottom: 28px;
}

.asc-footer__social {
  width: 36px; height: 36px;
  border-radius: 4px;
  border: 1px solid rgba(0,153,238,0.18);
  display: flex;
  align-items: center;
  justify-content: center;
  color: rgba(255,255,255,0.5);
  text-decoration: none;
  transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.asc-footer__social:hover {
  background: #0099ee;
  border-color: #0099ee;
  color: #fff;
}

.asc-footer__social svg { width: 15px; height: 15px; }

/* Certifications */
.asc-footer__certs {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.asc-footer__cert {
  font-family: 'JetBrains Mono', monospace;
  font-size: 9.5px;
  font-weight: 400;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.4);
  background: rgba(0,153,238,0.06);
  border: 1px solid rgba(0,153,238,0.12);
  padding: 3px 8px;
  border-radius: 2px;
}

/* Link columns */
.asc-footer__col {}

.asc-footer__col-title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #fff;
  margin-bottom: 18px;
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(0,153,238,0.12);
  display: flex;
  align-items: center;
  gap: 8px;
}

.asc-footer__col-title::before {
  content: '';
  width: 16px; height: 2px;
  background: #0099ee;
  flex-shrink: 0;
}

.asc-footer__links {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.asc-footer__links li a {
  font-size: 13.5px;
  color: rgba(255,255,255,0.5);
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 7px;
  transition: color 0.2s ease, gap 0.2s ease;
}

.asc-footer__links li a::before {
  content: '';
  width: 4px; height: 4px;
  border-radius: 50%;
  background: #0099ee;
  opacity: 0.4;
  flex-shrink: 0;
  transition: opacity 0.2s ease;
}

.asc-footer__links li a:hover {
  color: #33bbff;
  gap: 10px;
}

.asc-footer__links li a:hover::before { opacity: 1; }

/* ─── Contact info ────────────────────────────────────────────────── */
.asc-footer__contact-items {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.asc-footer__contact-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 13px;
  color: rgba(255,255,255,0.5);
  line-height: 1.55;
}

.asc-footer__contact-item svg {
  width: 15px; height: 15px;
  color: #0099ee;
  flex-shrink: 0;
  margin-top: 1px;
}

.asc-footer__contact-item a {
  color: rgba(255,255,255,0.5);
  text-decoration: none;
  transition: color 0.2s ease;
}

.asc-footer__contact-item a:hover { color: #33bbff; }

/* ─── Bottom bar ──────────────────────────────────────────────────── */
.asc-footer__bottom {
  padding: 20px 32px;
  border-top: 1px solid rgba(0,153,238,0.07);
}

.asc-footer__bottom-inner {
  max-width: 1160px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  flex-wrap: wrap;
}

.asc-footer__copy {
  font-family: 'JetBrains Mono', monospace;
  font-size: 10.5px;
  color: rgba(255,255,255,0.28);
  letter-spacing: 0.04em;
}

.asc-footer__copy span { color: #0099ee; }

.asc-footer__legal {
  display: flex;
  gap: 20px;
}

.asc-footer__legal a {
  font-size: 11px;
  color: rgba(255,255,255,0.28);
  text-decoration: none;
  letter-spacing: 0.04em;
  transition: color 0.2s ease;
}

.asc-footer__legal a:hover { color: rgba(255,255,255,0.65); }

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 1024px) {
  .asc-footer__grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 640px) {
  .asc-prefooter { padding: 48px 20px; }
  .asc-prefooter__inner { flex-direction: column; text-align: center; }
  .asc-prefooter__actions { justify-content: center; }
  .asc-footer__top { padding: 48px 20px 40px; }
  .asc-footer__grid { grid-template-columns: 1fr; gap: 36px; }
  .asc-footer__bottom { padding: 16px 20px; }
  .asc-footer__bottom-inner { flex-direction: column; text-align: center; gap: 12px; }
}
</style>

<!-- Pre-footer CTA Strip -->
<div class="asc-prefooter">
  <div class="asc-prefooter__inner">
    <div class="asc-prefooter__text">
      <h3>Ready to <span>Improve Your Yield?</span></h3>
      <p>Get in touch with our team to request a product demo, discuss your inspection needs, or find your nearest distributor.</p>
    </div>
    <div class="asc-prefooter__actions">
      <a href="/contact" class="asc-prefooter__btn asc-prefooter__btn--primary">
        Request a Demo
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 8h10M9 4l4 4-4 4"/>
        </svg>
      </a>
      <a href="/distributors" class="asc-prefooter__btn asc-prefooter__btn--outline">
        Find a Distributor
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 8h10M9 4l4 4-4 4"/>
        </svg>
      </a>
    </div>
  </div>
</div>

<!-- Main Footer -->
<footer class="asc-footer" role="contentinfo">

  <div class="asc-footer__top">
    <div class="asc-footer__grid">

      <!-- Brand -->
      <div class="asc-footer__brand">
        <a href="/" class="asc-footer__logo" aria-label="asc International Home">
          <div class="asc-footer__logo-mark">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <polygon points="24,2 44,13 44,35 24,46 4,35 4,13" fill="none" stroke="#0099ee" stroke-width="1.5"/>
              <line x1="24" y1="2"  x2="24" y2="14" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
              <line x1="24" y1="34" x2="24" y2="46" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
              <line x1="4"  y1="13" x2="14" y2="19" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
              <line x1="34" y1="29" x2="44" y2="35" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
              <line x1="44" y1="13" x2="34" y2="19" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
              <line x1="14" y1="29" x2="4"  y2="35" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
              <circle cx="24" cy="24" r="7" fill="none" stroke="#0099ee" stroke-width="1.5"/>
              <circle cx="24" cy="24" r="3" fill="#0099ee"/>
              <circle cx="14" cy="19" r="1.5" fill="#00e5a0"/>
              <circle cx="34" cy="19" r="1.5" fill="#00e5a0"/>
              <circle cx="14" cy="29" r="1.5" fill="#00e5a0"/>
              <circle cx="34" cy="29" r="1.5" fill="#00e5a0"/>
            </svg>
          </div>
          <div class="asc-footer__logo-text">
            <span class="asc-footer__logo-name">asc</span>
            <span class="asc-footer__logo-tag">International</span>
          </div>
        </a>

        <p class="asc-footer__tagline">
          Precision Inspection Solutions for electronics manufacturers worldwide since 1992.
        </p>

        <div class="asc-footer__socials">
          <!-- LinkedIn -->
          <a href="https://linkedin.com" class="asc-footer__social" aria-label="LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
              <rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>
            </svg>
          </a>
          <!-- YouTube -->
          <a href="https://youtube.com" class="asc-footer__social" aria-label="YouTube" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.54C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/>
              <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="currentColor" stroke="none"/>
            </svg>
          </a>
          <!-- Twitter/X -->
          <a href="https://twitter.com" class="asc-footer__social" aria-label="Twitter" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
          </a>
          <!-- Facebook -->
          <a href="https://facebook.com" class="asc-footer__social" aria-label="Facebook" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
            </svg>
          </a>
        </div>

        <div class="asc-footer__certs">
          <span class="asc-footer__cert">ISO 9001</span>
          <span class="asc-footer__cert">Made in USA</span>
          <span class="asc-footer__cert">Since 1992</span>
        </div>
      </div>

      <!-- Products -->
      <div class="asc-footer__col">
        <div class="asc-footer__col-title">Products</div>
        <ul class="asc-footer__links">
          <li><a href="/products/spi">3D Solder Paste Inspection (SPI)</a></li>
          <li><a href="/products/aoi">2D-3D Automated Optical Inspection (AOI)</a></li>
          <li><a href="/products/cci">Conformal Coating Inspection (CCI)</a></li>
          <li><a href="/products/dvi">Digital Video Inspection (DVI)</a></li>
          <li><a href="/products/metrology">3D Metrology Systems</a></li>
          <li><a href="/products/jetting">Jetting Valves</a></li>
          <li><a href="/products/pre-owned">Pre-Owned / Refurbished</a></li>
        </ul>
      </div>

      <!-- Company -->
      <div class="asc-footer__col">
        <div class="asc-footer__col-title">Company</div>
        <ul class="asc-footer__links">
          <li><a href="/about">About asc</a></li>
          <li><a href="/about/global-offices">Global Offices</a></li>
          <li><a href="/about/team">Leadership Team</a></li>
          <li><a href="/distributors">Distributors</a></li>
          <li><a href="/news">News &amp; Updates</a></li>
          <li><a href="/about/careers">Careers</a></li>
          <li><a href="/support">Technical Support</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="asc-footer__col">
        <div class="asc-footer__col-title">Contact</div>
        <div class="asc-footer__contact-items">

          <div class="asc-footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>asc International Inc.<br>123 Inspection Way<br>San Jose, CA 95110, USA</span>
          </div>

          <div class="asc-footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.8a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
            <a href="tel:+14085551234">+1 (408) 555-1234</a>
          </div>

          <div class="asc-footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            <a href="mailto:info@ascinternational.com">info@ascinternational.com</a>
          </div>

          <div class="asc-footer__contact-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20M2 12h20"/>
            </svg>
            <span>Serving 50+ countries worldwide</span>
          </div>

        </div>
      </div>

    </div>
  </div><!-- /.asc-footer__top -->

  <!-- Bottom bar -->
  <div class="asc-footer__bottom">
    <div class="asc-footer__bottom-inner">
      <p class="asc-footer__copy">
        &copy; <?php echo date('Y'); ?> <span>asc International Inc.</span> — All rights reserved.
      </p>
      <nav class="asc-footer__legal" aria-label="Legal">
        <a href="/privacy-policy">Privacy Policy</a>
        <a href="/terms">Terms of Use</a>
        <a href="/sitemap">Sitemap</a>
      </nav>
    </div>
  </div>

</footer>
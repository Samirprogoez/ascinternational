<?php
/**
 * Template Part: Hero Section
 * ACS International — Homepage Hero
 * Self-contained: CSS included inline
 */
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@300;400;500&display=swap');

:root {
  --hero-blue:      #0099ee;
  --hero-blue-lt:   #33bbff;
  --hero-white:     #ffffff;
  --hero-white-dim: rgba(255,255,255,0.75);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ═══ HERO WRAPPER ═══════════════════════════════════════════════ */
.asc-hero {
  position: relative;
  width: 100%;
  min-height: 92vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  font-family: 'Barlow', sans-serif;
}

/* ─── Background ─────────────────────────────────────────────── */
.asc-hero__bg {
  position: absolute;
  inset: 0;
  background-image: url('https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1920&q=85');
  background-size: cover;
  background-position: center 40%;
  transform: scale(1.04);
  animation: hero-zoom 18s ease-in-out infinite alternate;
}

@keyframes hero-zoom {
  from { transform: scale(1.04); }
  to   { transform: scale(1.00); }
}

.asc-hero__overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    108deg,
    rgba(3,14,30,0.92) 0%,
    rgba(0,40,100,0.70) 50%,
    rgba(3,14,30,0.82) 100%
  );
}

.asc-hero__grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,153,238,0.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,153,238,0.06) 1px, transparent 1px);
  background-size: 48px 48px;
  animation: grid-shift 30s linear infinite;
}

@keyframes grid-shift {
  from { background-position: 0 0; }
  to   { background-position: 48px 48px; }
}

.asc-hero__vignette {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 260px;
  background: linear-gradient(to top, rgba(0,20,60,0.9), transparent);
  pointer-events: none;
}

/* ═══ CONTENT LAYOUT ════════════════════════════════════════════ */
.asc-hero__container {
  position: relative;
  z-index: 10;
  width: 100%;
  max-width: 1240px;
  margin: 0 auto;
  padding: 80px 48px 120px;
  display: grid;
  grid-template-columns: 1fr 500px;
  gap: 56px;
  align-items: center;
}

/* ─── LEFT: Copy ─────────────────────────────────────────────── */
.asc-hero__content { max-width: 620px; }

.asc-hero__label {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 22px;
  animation: fade-up 0.7s ease both;
}

.asc-hero__label-line {
  display: block;
  width: 32px;
  height: 2px;
  background: var(--hero-blue);
}

.asc-hero__label span {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--hero-blue-lt);
}

.asc-hero__headline {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(42px, 5.5vw, 74px);
  font-weight: 800;
  line-height: 1.0;
  color: var(--hero-white);
  letter-spacing: -0.01em;
  text-transform: uppercase;
  margin-bottom: 24px;
  animation: fade-up 0.7s 0.1s ease both;
}

.asc-hero__headline em {
  font-style: normal;
  color: var(--hero-blue);
  position: relative;
}

.asc-hero__headline em::after {
  content: '';
  position: absolute;
  bottom: -4px; left: 0;
  width: 100%;
  height: 3px;
  background: linear-gradient(90deg, var(--hero-blue), var(--hero-blue-lt));
  border-radius: 2px;
  animation: line-grow 0.9s 0.8s ease both;
  transform-origin: left;
}

@keyframes line-grow {
  from { transform: scaleX(0); opacity: 0; }
  to   { transform: scaleX(1); opacity: 1; }
}

.asc-hero__body {
  font-size: clamp(15px, 1.5vw, 17px);
  font-weight: 300;
  line-height: 1.75;
  color: var(--hero-white-dim);
  max-width: 520px;
  margin-bottom: 40px;
  animation: fade-up 0.7s 0.2s ease both;
}

.asc-hero__body strong { color: var(--hero-white); font-weight: 500; }

.asc-hero__ctas {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
  animation: fade-up 0.7s 0.3s ease both;
}

.asc-hero__btn {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  padding: 14px 30px;
  border-radius: 2px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
  border: 2px solid transparent;
  transition: all 0.22s cubic-bezier(0.4,0,0.2,1);
  position: relative;
  overflow: hidden;
}

.asc-hero__btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
  transition: left 0.5s ease;
}

.asc-hero__btn:hover::before { left: 150%; }

.asc-hero__btn--primary {
  background: var(--hero-blue);
  border-color: var(--hero-blue);
  color: #fff;
}

.asc-hero__btn--primary:hover {
  background: var(--hero-blue-lt);
  border-color: var(--hero-blue-lt);
  box-shadow: 0 0 0 4px rgba(0,153,238,0.2), 0 8px 24px rgba(0,153,238,0.4);
  transform: translateY(-2px);
}

.asc-hero__btn--outline {
  background: transparent;
  border-color: rgba(255,255,255,0.35);
  color: var(--hero-white);
}

.asc-hero__btn--outline:hover {
  border-color: var(--hero-white);
  background: rgba(255,255,255,0.08);
  transform: translateY(-2px);
}

.asc-hero__btn svg {
  width: 15px; height: 15px;
  transition: transform 0.2s ease;
  flex-shrink: 0;
}

.asc-hero__btn:hover svg { transform: translateX(3px); }

/* ═══ RIGHT: Machine Visual ══════════════════════════════════════ */
.asc-hero__visual {
  position: relative;
  animation: fade-left 0.9s 0.35s ease both;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Glowing circle behind machine */
.asc-hero__visual-glow {
  position: absolute;
  width: 360px;
  height: 360px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,153,238,0.18) 0%, transparent 70%);
  animation: pulse-glow 4s ease-in-out infinite;
}

@keyframes pulse-glow {
  0%, 100% { transform: scale(1);   opacity: 0.7; }
  50%       { transform: scale(1.1); opacity: 1;   }
}

/* Rotating ring */
.asc-hero__visual-ring {
  position: absolute;
  width: 420px;
  height: 420px;
  border-radius: 50%;
  border: 1px solid rgba(0,153,238,0.15);
  animation: spin-slow 25s linear infinite;
}

.asc-hero__visual-ring::before {
  content: '';
  position: absolute;
  top: -4px; left: 50%;
  width: 8px; height: 8px;
  border-radius: 50%;
  background: var(--hero-blue);
  transform: translateX(-50%);
}

@keyframes spin-slow {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

/* Machine image */
.asc-hero__machine {
  position: relative;
  z-index: 5;
  width: 380px;
  max-width: 100%;
  filter:
    drop-shadow(0 0 40px rgba(0,153,238,0.30))
    drop-shadow(0 24px 48px rgba(0,0,0,0.5));
  animation: float 6s ease-in-out infinite;
  transition: filter 0.3s ease;
}

.asc-hero__machine:hover {
  filter:
    drop-shadow(0 0 60px rgba(0,153,238,0.50))
    drop-shadow(0 24px 48px rgba(0,0,0,0.5));
}

@keyframes float {
  0%, 100% { transform: translateY(0px);   }
  50%       { transform: translateY(-12px); }
}

/* ─── Floating stat chips ──────────────────────────────────────── */
.asc-hero__chip {
  position: absolute;
  display: flex;
  align-items: center;
  gap: 10px;
  background: rgba(5,17,31,0.80);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(0,153,238,0.25);
  border-left: 3px solid var(--hero-blue);
  border-radius: 4px;
  padding: 12px 16px;
  z-index: 10;
  white-space: nowrap;
  animation: fade-up 0.7s ease both;
}

.asc-hero__chip-num {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 28px;
  font-weight: 800;
  color: var(--hero-blue-lt);
  line-height: 1;
}

.asc-hero__chip-label {
  font-size: 11px;
  font-weight: 500;
  color: rgba(255,255,255,0.65);
  letter-spacing: 0.06em;
  text-transform: uppercase;
  line-height: 1.3;
}

/* Chip positions */
.asc-hero__chip--tl {
  top: 10px;
  left: -30px;
  animation-delay: 0.5s;
}

.asc-hero__chip--tr {
  top: 90px;
  right: -20px;
  animation-delay: 0.65s;
}

.asc-hero__chip--bl {
  bottom: 100px;
  left: -40px;
  animation-delay: 0.8s;
}

.asc-hero__chip--br {
  bottom: 20px;
  right: -10px;
  animation-delay: 0.95s;
}

/* Product label tag on machine */
.asc-hero__machine-tag {
  position: absolute;
  bottom: 56px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 11;
  background: var(--hero-blue);
  color: #fff;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  padding: 6px 14px;
  border-radius: 2px;
  white-space: nowrap;
  box-shadow: 0 4px 16px rgba(0,153,238,0.4);
  animation: fade-up 0.7s 1.1s ease both;
}

/* ═══ BOTTOM BADGE STRIP ════════════════════════════════════════ */
.asc-hero__badges {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  border-top: 1px solid rgba(0,153,238,0.15);
  background: rgba(3,14,30,0.72);
  backdrop-filter: blur(8px);
  padding: 0 48px;
  overflow: hidden;
}

.asc-hero__badge {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 32px;
  border-right: 1px solid rgba(0,153,238,0.10);
  white-space: nowrap;
}

.asc-hero__badge:last-child { border-right: none; }

.asc-hero__badge-icon {
  width: 18px; height: 18px;
  color: var(--hero-blue);
  flex-shrink: 0;
}

.asc-hero__badge span {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.62);
}

/* ─── Animations ─────────────────────────────────────────────── */
@keyframes fade-up {
  from { opacity: 0; transform: translateY(22px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes fade-left {
  from { opacity: 0; transform: translateX(28px); }
  to   { opacity: 1; transform: translateX(0); }
}

/* ─── Responsive ─────────────────────────────────────────────── */
@media (max-width: 1024px) {
  .asc-hero__container {
    grid-template-columns: 1fr;
    padding: 72px 32px 120px;
    gap: 56px;
  }
  .asc-hero__visual { order: -1; }
  .asc-hero__machine { width: 280px; }
  .asc-hero__visual-ring { width: 320px; height: 320px; }
  .asc-hero__visual-glow { width: 280px; height: 280px; }
  .asc-hero__chip--tl { left: 0; }
  .asc-hero__chip--bl { left: 0; }
  .asc-hero__chip--tr { right: 0; }
  .asc-hero__chip--br { right: 0; }
}

@media (max-width: 640px) {
  .asc-hero { min-height: 100svh; }
  .asc-hero__container { padding: 60px 20px 100px; }
  .asc-hero__ctas { flex-direction: column; align-items: flex-start; }
  .asc-hero__btn { width: 100%; justify-content: center; }
  .asc-hero__machine { width: 220px; }
  .asc-hero__chip { padding: 8px 12px; }
  .asc-hero__chip-num { font-size: 22px; }
  .asc-hero__badges { padding: 0 16px; justify-content: flex-start; overflow-x: auto; }
  .asc-hero__badge { padding: 12px 18px; }
}
</style>

<section class="asc-hero" aria-label="ACS International Hero">

  <div class="asc-hero__bg" aria-hidden="true"></div>
  <div class="asc-hero__overlay" aria-hidden="true"></div>
  <div class="asc-hero__grid" aria-hidden="true"></div>
  <div class="asc-hero__vignette" aria-hidden="true"></div>

  <div class="asc-hero__container">

    <!-- LEFT: Copy -->
    <div class="asc-hero__content">

      <div class="asc-hero__label">
        <i class="asc-hero__label-line"></i>
        <span>Precision Inspection Solutions Worldwide</span>
      </div>

      <h1 class="asc-hero__headline">
        Maximize Yield.<br>
        <em>Eliminate Defects.</em><br>
        Guaranteed.
      </h1>

      <p class="asc-hero__body">
        ACS International supports electronics manufacturers worldwide with
        <strong>3D Solder Paste Inspection (SPI)</strong>, 2D-3D Automated Optical
        Inspection (AOI), Conformal Coating Inspection (CCI), and fully integrated
        Jetting Valves — delivering a custom yield improvement strategy
        that works. <strong>Guaranteed.</strong>
      </p>

      <div class="asc-hero__ctas">
        <a href="/contact" class="asc-hero__btn asc-hero__btn--primary">
          Contact ASC
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
        <a href="/products" class="asc-hero__btn asc-hero__btn--outline">
          Learn More
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

    </div>

    <!-- RIGHT: Machine Visual -->
    <div class="asc-hero__visual">

      <!-- Atmospheric glow + ring -->
      <div class="asc-hero__visual-glow"></div>
      <div class="asc-hero__visual-ring"></div>

      <!-- Machine image — swap src for your own product image -->
      <img
        class="asc-hero__machine"
        src="<?php echo get_template_directory_uri(); ?>/Assets/product1asc.png"
        alt="ACS 3D Solder Paste Inspection System"
      />

      <!-- Product label -->
      <div class="asc-hero__machine-tag">3D SPI · VisionPro Series</div>

      <!-- Floating stat chips -->
      <div class="asc-hero__chip asc-hero__chip--tl">
        <div class="asc-hero__chip-num">32+</div>
        <div class="asc-hero__chip-label">Years of<br>Expertise</div>
      </div>

      <div class="asc-hero__chip asc-hero__chip--tr">
        <div class="asc-hero__chip-num">50+</div>
        <div class="asc-hero__chip-label">Countries<br>Served</div>
      </div>

      <div class="asc-hero__chip asc-hero__chip--bl">
        <div class="asc-hero__chip-num">99.9%</div>
        <div class="asc-hero__chip-label">Detection<br>Accuracy</div>
      </div>

      <div class="asc-hero__chip asc-hero__chip--br">
        <div class="asc-hero__chip-num">2,822</div>
        <div class="asc-hero__chip-label">Installations<br>Worldwide</div>
      </div>

    </div>

  </div>

  <!-- Bottom Badge Strip -->
  <div class="asc-hero__badges" aria-label="Product categories">

    <div class="asc-hero__badge">
      <svg class="asc-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>
      </svg>
      <span>3D SPI</span>
    </div>

    <div class="asc-hero__badge">
      <svg class="asc-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
      </svg>
      <span>AOI Systems</span>
    </div>

    <div class="asc-hero__badge">
      <svg class="asc-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
      </svg>
      <span>CCI</span>
    </div>

    <div class="asc-hero__badge">
      <svg class="asc-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/>
      </svg>
      <span>DVI</span>
    </div>

    <div class="asc-hero__badge">
      <svg class="asc-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
      </svg>
      <span>3D Metrology</span>
    </div>

    <div class="asc-hero__badge">
      <svg class="asc-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
      </svg>
      <span>Jetting Valves</span>
    </div>

  </div>

</section>
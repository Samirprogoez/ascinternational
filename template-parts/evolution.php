<?php
/**
 * Template Part: Evolution Section
 * asc International — Homepage
 */
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ─── Section ────────────────────────────────────────────────────── */
.asc-evolution {
  background: #f7fafd;
  padding: 100px 32px;
  font-family: 'DM Sans', sans-serif;
  position: relative;
  overflow: hidden;
}

/* Subtle background pattern */
.asc-evolution::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,153,238,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,153,238,0.04) 1px, transparent 1px);
  background-size: 56px 56px;
  pointer-events: none;
}

.asc-evolution__container {
  max-width: 1160px;
  margin: 0 auto;
  position: relative;
  z-index: 1;
}

/* ─── Header ─────────────────────────────────────────────────────── */
.asc-evolution__header {
  text-align: center;
  margin-bottom: 64px;
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.asc-evolution__header.is-visible {
  opacity: 1;
  transform: translateY(0);
}

.asc-evolution__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: #0099ee;
  margin-bottom: 16px;
}

.asc-evolution__eyebrow::before,
.asc-evolution__eyebrow::after {
  content: '';
  display: block;
  width: 28px;
  height: 1.5px;
  background: #0099ee;
  opacity: 0.5;
}

.asc-evolution__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(36px, 4.5vw, 58px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  line-height: 1.05;
  margin-bottom: 8px;
}

.asc-evolution__title span { color: #0099ee; }

.asc-evolution__title-sub {
  font-family: 'DM Sans', sans-serif;
  font-size: 17px;
  font-weight: 400;
  color: #6a8aa0;
  margin-bottom: 28px;
}

/* Intro paragraph */
.asc-evolution__intro {
  max-width: 760px;
  margin: 0 auto;
  font-size: 15px;
  font-weight: 400;
  color: #4a6880;
  line-height: 1.8;
}

.asc-evolution__intro strong {
  color: #05111f;
  font-weight: 500;
}

/* ─── Divider ────────────────────────────────────────────────────── */
.asc-evolution__divider {
  display: flex;
  align-items: center;
  gap: 16px;
  margin: 56px 0;
  opacity: 0;
  transition: opacity 0.5s ease 0.2s;
}

.asc-evolution__divider.is-visible { opacity: 1; }

.asc-evolution__divider-line {
  flex: 1;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(0,153,238,0.2), transparent);
}

.asc-evolution__divider-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #0099ee;
  opacity: 0.4;
}

/* ─── Cards Grid ─────────────────────────────────────────────────── */
.asc-evolution__grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

/* ─── Card ───────────────────────────────────────────────────────── */
.asc-evo-card {
  background: #ffffff;
  border: 1px solid rgba(0, 153, 238, 0.10);
  border-radius: 6px;
  padding: 40px 32px 36px;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  position: relative;
  overflow: hidden;
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;

  opacity: 0;
  transform: translateY(28px);
}

.asc-evo-card.is-visible {
  opacity: 1;
  transform: translateY(0);
  transition: opacity 0.55s ease, transform 0.55s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.asc-evo-card:nth-child(1) { transition-delay: 0.00s; }
.asc-evo-card:nth-child(2) { transition-delay: 0.10s; }
.asc-evo-card:nth-child(3) { transition-delay: 0.20s; }

.asc-evo-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 56px rgba(0, 100, 200, 0.10);
  border-color: rgba(0, 153, 238, 0.25);
}

/* Corner glow */
.asc-evo-card::after {
  content: '';
  position: absolute;
  top: -60px;
  right: -60px;
  width: 160px;
  height: 160px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,153,238,0.06) 0%, transparent 70%);
  transition: opacity 0.3s ease;
  opacity: 0;
}

.asc-evo-card:hover::after { opacity: 1; }

/* Top accent */
.asc-evo-card__accent {
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, #0099ee, #33ccff);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.35s ease;
}

.asc-evo-card:hover .asc-evo-card__accent {
  transform: scaleX(1);
}

/* Icon */
.asc-evo-card__icon {
  width: 52px;
  height: 52px;
  background: linear-gradient(135deg, #e8f4ff, #d0eaff);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 24px;
  transition: background 0.25s ease, transform 0.25s ease;
  flex-shrink: 0;
}

.asc-evo-card:hover .asc-evo-card__icon {
  background: linear-gradient(135deg, #0099ee, #33aaff);
  transform: scale(1.08);
}

.asc-evo-card__icon svg {
  width: 24px;
  height: 24px;
  color: #0099ee;
  transition: color 0.25s ease;
}

.asc-evo-card:hover .asc-evo-card__icon svg {
  color: #ffffff;
}

/* Number badge */
.asc-evo-card__num {
  position: absolute;
  top: 28px;
  right: 28px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.1em;
  color: rgba(0,153,238,0.25);
}

/* Title */
.asc-evo-card__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 22px;
  font-weight: 700;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  margin-bottom: 12px;
  line-height: 1.15;
  transition: color 0.2s ease;
}

.asc-evo-card:hover .asc-evo-card__title {
  color: #0099ee;
}

/* Body */
.asc-evo-card__body {
  font-size: 14px;
  font-weight: 400;
  color: #5a7a96;
  line-height: 1.75;
  flex: 1;
}

/* Bottom link */
.asc-evo-card__link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11.5px;
  font-weight: 600;
  letter-spacing: 0.10em;
  text-transform: uppercase;
  color: #0099ee;
  text-decoration: none;
  margin-top: 24px;
  transition: gap 0.2s ease;
}

.asc-evo-card__link svg {
  width: 13px;
  height: 13px;
  transition: transform 0.2s ease;
}

.asc-evo-card:hover .asc-evo-card__link {
  gap: 10px;
}

.asc-evo-card:hover .asc-evo-card__link svg {
  transform: translateX(3px);
}

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 860px) {
  .asc-evolution__grid { grid-template-columns: 1fr; gap: 16px; }
}

@media (max-width: 560px) {
  .asc-evolution { padding: 64px 16px; }
  .asc-evo-card { padding: 30px 22px 26px; }
}
</style>

<section class="asc-evolution" aria-label="The Evolution of asc International">
  <div class="asc-evolution__container">

    <!-- Header -->
    <div class="asc-evolution__header">
      <div class="asc-evolution__eyebrow">Our Story</div>
      <h2 class="asc-evolution__title">The <span>Evolution</span></h2>
      <p class="asc-evolution__title-sub">of ASC International's Products</p>
      <p class="asc-evolution__intro">
        From the original <strong>LaserVision SP2D</strong> and <strong>VisionMaster®</strong> line of SPI systems
        to the most current <strong>VisionPro Series SPI</strong> and <strong>AV862 Series AOI</strong> systems,
        ASC International's primary focus since 1992 has been to provide the most cost-effective
        solutions to the global electronics industry — with the right tool for your most demanding
        AOI, SPI, Digital Video Inspection, or General Metrology requirements.
      </p>
    </div>

    <!-- Divider -->
    <div class="asc-evolution__divider">
      <div class="asc-evolution__divider-line"></div>
      <div class="asc-evolution__divider-dot"></div>
      <div class="asc-evolution__divider-dot"></div>
      <div class="asc-evolution__divider-dot"></div>
      <div class="asc-evolution__divider-line"></div>
    </div>

    <!-- Cards -->
    <div class="asc-evolution__grid">

      <!-- Card 1 -->
      <div class="asc-evo-card">
        <div class="asc-evo-card__accent"></div>
        <div class="asc-evo-card__num">01</div>
        <div class="asc-evo-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20M2 12h20"/>
          </svg>
        </div>
        <div class="asc-evo-card__title">Who Are We?</div>
        <p class="asc-evo-card__body">
          A global leader in improving yields and profits through our industry-recognized
          systems for <strong>3D Solder Paste Inspection</strong>, 2D-3D Automated Optical
          Inspection, Digital Video Inspection, and 3D Metrology — serving manufacturers
          in over 50 countries worldwide.
        </p>
        <a href="/about" class="asc-evo-card__link">
          Our Story
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

      <!-- Card 2 -->
      <div class="asc-evo-card">
        <div class="asc-evo-card__accent"></div>
        <div class="asc-evo-card__num">02</div>
        <div class="asc-evo-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
          </svg>
        </div>
        <div class="asc-evo-card__title">What We Do</div>
        <p class="asc-evo-card__body">
          With over <strong>32 years of industry experience</strong>, ASC International delivers
          the right inspection tool for your most demanding requirements — from high-precision
          3D SPI to full-line AOI, DVI, and General Metrology solutions that integrate
          seamlessly into your SMT process.
        </p>
        <a href="/products" class="asc-evo-card__link">
          Our Products
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

      <!-- Card 3 -->
      <div class="asc-evo-card">
        <div class="asc-evo-card__accent"></div>
        <div class="asc-evo-card__num">03</div>
        <div class="asc-evo-card__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
        </div>
        <div class="asc-evo-card__title">100% Satisfaction</div>
        <p class="asc-evo-card__body">
          ASC International's primary focus since 1992 has been to provide the most
          <strong>cost-effective solutions</strong> to the global electronics industry.
          We have supported thousands of satisfied customers with our industry-leading
          SMT Inspection solutions — backed by a guarantee that works.
        </p>
        <a href="/contact" class="asc-evo-card__link">
          Get in Touch
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

    </div><!-- /.asc-evolution__grid -->

  </div>
</section>

<script>
(function () {
  const targets = document.querySelectorAll(
    '.asc-evolution__header, .asc-evolution__divider, .asc-evo-card'
  );
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('is-visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  targets.forEach(el => observer.observe(el));
})();
</script>
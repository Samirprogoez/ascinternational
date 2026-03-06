<?php
/**
 * Template Part: About / Intro Section
 * asc International — Homepage
 */
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ─── Section ────────────────────────────────────────────────────── */
.asc-about {
  background: #ffffff;
  padding: 100px 32px;
  font-family: 'DM Sans', sans-serif;
  overflow: hidden;
}

.asc-about__container {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 80px;
  align-items: center;
}

/* ═══════════════════════════════════════════════════════════════════
   LEFT — Text
═══════════════════════════════════════════════════════════════════ */
.asc-about__content {
  opacity: 0;
  transform: translateX(-28px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.asc-about__content.is-visible {
  opacity: 1;
  transform: translateX(0);
}

/* Eyebrow */
.asc-about__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: #0099ee;
  margin-bottom: 18px;
}

.asc-about__eyebrow::before {
  content: '';
  display: block;
  width: 28px;
  height: 2px;
  background: #0099ee;
}

/* Headline */
.asc-about__headline {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(38px, 4.5vw, 58px);
  font-weight: 800;
  color: #05111f;
  line-height: 1.0;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  margin-bottom: 8px;
}

.asc-about__headline span {
  color: #0099ee;
}

/* Subheading */
.asc-about__sub {
  font-size: 16px;
  font-weight: 600;
  color: #05111f;
  margin-bottom: 20px;
  letter-spacing: 0.01em;
}

/* Body */
.asc-about__body {
  font-size: 15px;
  font-weight: 400;
  color: #4a6880;
  line-height: 1.8;
  margin-bottom: 36px;
}

.asc-about__body strong {
  color: #05111f;
  font-weight: 500;
}

/* Product pills */
.asc-about__pills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 40px;
}

.asc-about__pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  background: #f0f7ff;
  border: 1px solid rgba(0, 153, 238, 0.18);
  border-radius: 2px;
  font-size: 11.5px;
  font-weight: 600;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: #0077cc;
}

.asc-about__pill::before {
  content: '';
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: #0099ee;
  flex-shrink: 0;
}

/* CTAs */
.asc-about__ctas {
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
}

.asc-about__btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 26px;
  border-radius: 3px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
  transition: all 0.22s ease;
  border: 2px solid transparent;
}

.asc-about__btn svg {
  width: 14px;
  height: 14px;
  transition: transform 0.2s ease;
}

.asc-about__btn:hover svg {
  transform: translateX(3px);
}

.asc-about__btn--primary {
  background: #0099ee;
  border-color: #0099ee;
  color: #fff;
}

.asc-about__btn--primary:hover {
  background: #007acc;
  border-color: #007acc;
  box-shadow: 0 6px 20px rgba(0, 153, 238, 0.28);
  transform: translateY(-2px);
}

.asc-about__btn--outline {
  background: transparent;
  border-color: rgba(0, 0, 0, 0.15);
  color: #1a2b3c;
}

.asc-about__btn--outline:hover {
  border-color: #0099ee;
  color: #0099ee;
  background: rgba(0, 153, 238, 0.05);
  transform: translateY(-2px);
}

/* ═══════════════════════════════════════════════════════════════════
   RIGHT — Visual
═══════════════════════════════════════════════════════════════════ */
.asc-about__visual {
  position: relative;
  opacity: 0;
  transform: translateX(28px);
  transition: opacity 0.6s ease 0.15s, transform 0.6s ease 0.15s;
}

.asc-about__visual.is-visible {
  opacity: 1;
  transform: translateX(0);
}

/* Main image */
.asc-about__img-main {
  width: 100%;
  border-radius: 6px;
  overflow: hidden;
  position: relative;
  box-shadow: 0 24px 64px rgba(0, 60, 140, 0.12);
}

.asc-about__img-main img {
  width: 100%;
  height: 400px;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
}

.asc-about__img-main:hover img {
  transform: scale(1.03);
}

/* Blue overlay bar at bottom of image */
.asc-about__img-bar {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: linear-gradient(90deg, rgba(0,30,80,0.92), rgba(0,100,200,0.80));
  padding: 16px 22px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.asc-about__img-bar-text {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #fff;
}

.asc-about__img-bar-text em {
  font-style: normal;
  color: #66ccff;
}

/* Floating stat card */
.asc-about__stat-card {
  position: absolute;
  bottom: -28px;
  left: -28px;
  background: #fff;
  border: 1px solid rgba(0, 153, 238, 0.15);
  border-left: 4px solid #0099ee;
  border-radius: 4px;
  padding: 18px 22px;
  box-shadow: 0 12px 40px rgba(0, 60, 120, 0.12);
  min-width: 160px;
}

.asc-about__stat-card-num {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 38px;
  font-weight: 800;
  color: #0099ee;
  line-height: 1;
}

.asc-about__stat-card-label {
  font-size: 11px;
  font-weight: 500;
  color: #8aaabf;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  margin-top: 4px;
}

/* Second floating card */
.asc-about__stat-card2 {
  position: absolute;
  top: -24px;
  right: -24px;
  background: #0099ee;
  border-radius: 4px;
  padding: 16px 20px;
  box-shadow: 0 8px 28px rgba(0, 153, 238, 0.35);
  min-width: 140px;
  text-align: center;
}

.asc-about__stat-card2-num {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 32px;
  font-weight: 800;
  color: #fff;
  line-height: 1;
}

.asc-about__stat-card2-label {
  font-size: 10px;
  font-weight: 600;
  color: rgba(255,255,255,0.75);
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin-top: 4px;
}

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 960px) {
  .asc-about__container {
    grid-template-columns: 1fr;
    gap: 60px;
  }
  .asc-about__visual {
    order: -1;
  }
  .asc-about__stat-card  { bottom: -20px; left: 12px; }
  .asc-about__stat-card2 { top: -16px; right: 12px; }
}

@media (max-width: 560px) {
  .asc-about { padding: 64px 16px 80px; }
  .asc-about__img-main img { height: 260px; }
  .asc-about__ctas { flex-direction: column; }
  .asc-about__btn { justify-content: center; }
}
</style>

<section class="asc-about" aria-label="About asc International">
  <div class="asc-about__container">

    <!-- LEFT: Content -->
    <div class="asc-about__content">

      <div class="asc-about__eyebrow">Since 1992</div>

      <h2 class="asc-about__headline">
        asc<br><span>International</span>
      </h2>

      <p class="asc-about__sub">Your Partner for Quality and Yield Improvement</p>

      <p class="asc-about__body">
        asc International helps electronics manufacturers worldwide improve
        production yields and profits through our industry-leading portfolio of
        <strong>precision inspection systems</strong>. We work closely with customers
        to develop a custom yield improvement strategy that works —
        <strong>Guaranteed.</strong>
      </p>

      <!-- Product pills -->
      <div class="asc-about__pills">
        <span class="asc-about__pill">3D SPI</span>
        <span class="asc-about__pill">2D–3D AOI</span>
        <span class="asc-about__pill">CCI</span>
        <span class="asc-about__pill">DVI</span>
        <span class="asc-about__pill">Metrology</span>
        <span class="asc-about__pill">Jetting Valves</span>
      </div>

      <div class="asc-about__ctas">
        <a href="/about" class="asc-about__btn asc-about__btn--primary">
          About asc
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
        <a href="/contact" class="asc-about__btn asc-about__btn--outline">
          Get in Touch
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

    </div><!-- /.asc-about__content -->

    <!-- RIGHT: Visual -->
    <div class="asc-about__visual">

      <!-- Floating top-right card -->
      <div class="asc-about__stat-card2">
        <div class="asc-about__stat-card2-num">50+</div>
        <div class="asc-about__stat-card2-label">Countries Served</div>
      </div>

      <!-- Main image -->
      <div class="asc-about__img-main">
        <img
          src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80"
          alt="asc International — High-Precision 3D Inspection Solutions"
        />
        <div class="asc-about__img-bar">
          <div class="asc-about__img-bar-text">
            Global Leader in High-Precision <em>3D Inspection</em> Solutions
          </div>
        </div>
      </div>

      <!-- Floating bottom-left card -->
      <div class="asc-about__stat-card">
        <div class="asc-about__stat-card-num">32+</div>
        <div class="asc-about__stat-card-label">Years in Business</div>
      </div>

    </div><!-- /.asc-about__visual -->

  </div>
</section>

<script>
(function () {
  const els = document.querySelectorAll('.asc-about__content, .asc-about__visual');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('is-visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.15 });
  els.forEach(el => observer.observe(el));
})();
</script>
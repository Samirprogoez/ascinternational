<?php
/**
 * Template Part: Why Choose Us Section
 * asc International — Homepage
 * Features: Mixed image collage (machine + team) + reason cards
 */

$reasons = [
  [
    'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    'title' => '32+ Years of Expertise',
    'desc'  => 'Trusted globally since 1992 with a proven track record in SMT precision inspection.',
  ],
  [
    'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20M2 12h20"/>',
    'title' => '50+ Countries Served',
    'desc'  => 'A worldwide distributor network delivering local support with global expertise.',
  ],
  [
    'icon'  => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
    'title' => '99.9% Detection Accuracy',
    'desc'  => 'Industry-leading 3D optical technology eliminates defects before they reach the field.',
  ],
  [
    'icon'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
    'title' => '100% Satisfaction Guaranteed',
    'desc'  => 'Custom yield improvement strategies that deliver measurable, guaranteed results.',
  ],
];

// Replace these with get_template_directory_uri() . '/Assets/...' for local images
$images = [
  'machine1' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80',
  'team1'    => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=600&q=80',
  'machine2' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80',
  'team2'    => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=600&q=80',
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ─── Section ─────────────────────────────────────────────────── */
.asc-why {
  background: #f7fafd;
  padding: 100px 32px;
  font-family: 'DM Sans', sans-serif;
  overflow: hidden;
}

.asc-why__container {
  max-width: 1200px;
  margin: 0 auto;
}

/* ─── Section header ──────────────────────────────────────────── */
.asc-why__header {
  text-align: center;
  margin-bottom: 64px;
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.asc-why__header.is-visible { opacity: 1; transform: translateY(0); }

.asc-why__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: #0099ee;
  margin-bottom: 14px;
}

.asc-why__eyebrow::before,
.asc-why__eyebrow::after {
  content: '';
  display: block;
  width: 28px;
  height: 1.5px;
  background: #0099ee;
  opacity: 0.5;
}

.asc-why__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(34px, 4.5vw, 54px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  line-height: 1.05;
}

.asc-why__title span { color: #0099ee; }

/* ═══ Main layout: collage left + content right ═══════════════════ */
.asc-why__body {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 64px;
  align-items: center;
}

/* ─── LEFT: Image collage ─────────────────────────────────────── */
.asc-why__collage {
  position: relative;
  height: 560px;
  opacity: 0;
  transform: translateX(-28px);
  transition: opacity 0.7s ease 0.1s, transform 0.7s ease 0.1s;
}

.asc-why__collage.is-visible { opacity: 1; transform: translateX(0); }

/* Image tiles */
.asc-why__img {
  position: absolute;
  overflow: hidden;
  border-radius: 5px;
  box-shadow: 0 12px 40px rgba(0,30,80,0.13);
}

.asc-why__img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
}

.asc-why__img:hover img { transform: scale(1.05); }

/* Top-left: large machine image */
.asc-why__img--tl {
  top: 0; left: 0;
  width: 62%;
  height: 52%;
}

/* Top-right: tall team image */
.asc-why__img--tr {
  top: 0; right: 0;
  width: 34%;
  height: 68%;
}

/* Bottom-left: tall machine */
.asc-why__img--bl {
  bottom: 0; left: 0;
  width: 34%;
  height: 44%;
}

/* Bottom-right: wide team */
.asc-why__img--br {
  bottom: 0; right: 0;
  width: 62%;
  height: 44%;
}

/* Blue label tags on images */
.asc-why__img-tag {
  position: absolute;
  bottom: 10px;
  left: 10px;
  background: rgba(0,20,60,0.75);
  backdrop-filter: blur(6px);
  border-left: 3px solid #0099ee;
  color: #fff;
  font-size: 9.5px;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  padding: 5px 10px;
  border-radius: 2px;
  white-space: nowrap;
}

/* Floating stat badge */
.asc-why__collage-badge {
  position: absolute;
  bottom: 52px;
  left: 38%;
  transform: translateX(-50%);
  background: #0099ee;
  border-radius: 5px;
  padding: 14px 18px;
  box-shadow: 0 8px 32px rgba(0,153,238,0.4);
  text-align: center;
  z-index: 10;
  min-width: 110px;
}

.asc-why__collage-badge-num {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 32px;
  font-weight: 800;
  color: #fff;
  line-height: 1;
}

.asc-why__collage-badge-label {
  font-size: 9.5px;
  font-weight: 600;
  color: rgba(255,255,255,0.8);
  letter-spacing: 0.10em;
  text-transform: uppercase;
  margin-top: 3px;
}

/* Gap strip between images — gives a natural mosaic feel */
.asc-why__collage::before {
  content: '';
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 5;
}

/* ─── RIGHT: Text + reason cards ─────────────────────────────── */
.asc-why__content {
  opacity: 0;
  transform: translateX(28px);
  transition: opacity 0.7s ease 0.15s, transform 0.7s ease 0.15s;
}

.asc-why__content.is-visible { opacity: 1; transform: translateX(0); }

.asc-why__content-label {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.20em;
  text-transform: uppercase;
  color: #0099ee;
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 14px;
}

.asc-why__content-label::before {
  content: '';
  width: 22px;
  height: 2px;
  background: #0099ee;
}

.asc-why__content-title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(28px, 3vw, 40px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  line-height: 1.08;
  margin-bottom: 16px;
}

.asc-why__content-title span { color: #0099ee; }

.asc-why__content-body {
  font-size: 15px;
  color: #4a6880;
  line-height: 1.8;
  margin-bottom: 36px;
}

.asc-why__content-body strong { color: #05111f; font-weight: 500; }

/* Reason cards — 2x2 */
.asc-why__cards {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 36px;
}

.asc-why-card {
  background: #ffffff;
  border: 1px solid rgba(0,153,238,0.10);
  border-radius: 5px;
  padding: 20px 18px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  position: relative;
  overflow: hidden;
  transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;

  opacity: 0;
  transform: translateY(18px);
}

.asc-why-card.is-visible {
  opacity: 1;
  transform: translateY(0);
  transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.22s ease, border-color 0.22s ease;
}

.asc-why-card:nth-child(1) { transition-delay: 0.00s; }
.asc-why-card:nth-child(2) { transition-delay: 0.08s; }
.asc-why-card:nth-child(3) { transition-delay: 0.16s; }
.asc-why-card:nth-child(4) { transition-delay: 0.24s; }

.asc-why-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 36px rgba(0,100,200,0.10);
  border-color: rgba(0,153,238,0.25);
}

.asc-why-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 2px;
  background: linear-gradient(90deg, #0099ee, #33ccff);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s ease;
}

.asc-why-card:hover::before { transform: scaleX(1); }

.asc-why-card__icon {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  background: rgba(0,153,238,0.08);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.22s ease;
}

.asc-why-card:hover .asc-why-card__icon { background: #0099ee; }

.asc-why-card__icon svg {
  width: 18px;
  height: 18px;
  color: #0099ee;
  transition: color 0.22s ease;
}

.asc-why-card:hover .asc-why-card__icon svg { color: #fff; }

.asc-why-card__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  line-height: 1.2;
  transition: color 0.2s ease;
}

.asc-why-card:hover .asc-why-card__title { color: #0099ee; }

.asc-why-card__desc {
  font-size: 12.5px;
  color: #6a8aa0;
  line-height: 1.65;
}

/* CTA row */
.asc-why__ctas {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.asc-why__btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 24px;
  border-radius: 3px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
  border: 2px solid transparent;
  transition: all 0.22s ease;
}

.asc-why__btn svg { width: 13px; height: 13px; transition: transform 0.2s ease; }
.asc-why__btn:hover svg { transform: translateX(3px); }

.asc-why__btn--primary {
  background: #0099ee;
  border-color: #0099ee;
  color: #fff;
}

.asc-why__btn--primary:hover {
  background: #007acc;
  border-color: #007acc;
  box-shadow: 0 6px 20px rgba(0,153,238,0.3);
  transform: translateY(-2px);
}

.asc-why__btn--outline {
  background: transparent;
  border-color: rgba(0,0,0,0.14);
  color: #1a2b3c;
}

.asc-why__btn--outline:hover {
  border-color: #0099ee;
  color: #0099ee;
  background: rgba(0,153,238,0.05);
  transform: translateY(-2px);
}

/* ─── Responsive ──────────────────────────────────────────────── */
@media (max-width: 1024px) {
  .asc-why__body { grid-template-columns: 1fr; gap: 48px; }
  .asc-why__collage { height: 400px; }
}

@media (max-width: 640px) {
  .asc-why { padding: 64px 16px; }
  .asc-why__collage { height: 300px; }
  .asc-why__cards { grid-template-columns: 1fr; }
  .asc-why__ctas { flex-direction: column; }
  .asc-why__collage-badge { left: 50%; }
}
</style>

<section class="asc-why" aria-label="Why Choose asc International">
  <div class="asc-why__container">

    <!-- Section Header -->
    <div class="asc-why__header">
      <div class="asc-why__eyebrow">Why Choose Us</div>
      <h2 class="asc-why__title">Your Partner for <span>Quality &amp; Yield</span> Improvement</h2>
    </div>

    <!-- Body: Collage + Content -->
    <div class="asc-why__body">

      <!-- LEFT: Image collage -->
      <div class="asc-why__collage">

        <!-- Top-left: inspection machine -->
        <div class="asc-why__img asc-why__img--tl">
          <img
            src="<?php echo get_template_directory_uri(); ?>/Assets/product1asc.png"
            alt="asc Inspection Machine"
            loading="lazy"
          />
          <span class="asc-why__img-tag">3D SPI System</span>
        </div>

        <!-- Top-right: team -->
        <div class="asc-why__img asc-why__img--tr">
          <img
            src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=400&q=80"
            alt="asc Support Team"
            loading="lazy"
          />
          <span class="asc-why__img-tag">Our Team</span>
        </div>

        <!-- Bottom-left: team -->
        <div class="asc-why__img asc-why__img--bl">
          <img
            src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=400&q=80"
            alt="asc Engineers"
            loading="lazy"
          />
          <span class="asc-why__img-tag">Engineers</span>
        </div>

        <!-- Bottom-right: machine -->
        <div class="asc-why__img asc-why__img--br">
          <img
            src="<?php echo get_template_directory_uri(); ?>/Assets/product2asc.jpg"
            alt="asc AOI System"
            loading="lazy"
          />
          <span class="asc-why__img-tag">AOI System</span>
        </div>

        <!-- Floating stat badge -->
        <div class="asc-why__collage-badge">
          <div class="asc-why__collage-badge-num">32+</div>
          <div class="asc-why__collage-badge-label">Years of Trust</div>
        </div>

      </div><!-- /.asc-why__collage -->

      <!-- RIGHT: Text + cards -->
      <div class="asc-why__content">

        <div class="asc-why__content-label">ASC International</div>
        <h3 class="asc-why__content-title">
          Precision. Reliability.<br><span>Guaranteed Results.</span>
        </h3>
        <p class="asc-why__content-body">
          asc International helps electronics manufacturers worldwide improve
          production yields and profits through our <strong>industry-leading portfolio</strong>
          of 3D SPI, 2D-3D AOI, DVI, and 3D Metrology systems. We work closely with
          every customer to build a custom strategy that delivers —
          <strong>Guaranteed.</strong>
        </p>

        <!-- 2x2 reason cards -->
        <div class="asc-why__cards">
          <?php foreach ($reasons as $r) : ?>
          <div class="asc-why-card">
            <div class="asc-why-card__icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <?php echo $r['icon']; ?>
              </svg>
            </div>
            <div class="asc-why-card__title"><?php echo esc_html($r['title']); ?></div>
            <p class="asc-why-card__desc"><?php echo esc_html($r['desc']); ?></p>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="asc-why__ctas">
          <a href="/about" class="asc-why__btn asc-why__btn--primary">
            About asc
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 8h10M9 4l4 4-4 4"/>
            </svg>
          </a>
          <a href="/contact" class="asc-why__btn asc-why__btn--outline">
            Contact Us
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 8h10M9 4l4 4-4 4"/>
            </svg>
          </a>
        </div>

      </div><!-- /.asc-why__content -->

    </div><!-- /.asc-why__body -->

  </div>
</section>

<script>
(function () {
  const targets = document.querySelectorAll(
    '.asc-why__header, .asc-why__collage, .asc-why__content, .asc-why-card'
  );
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('is-visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.10 });
  targets.forEach(el => observer.observe(el));
})();
</script>
<?php
/**
 * Template Part: We Offer Section — Product Carousel
 * ACS International — Homepage
 */

$products = [
  [
    'name'  => 'Automated Optical Inspection',
    'short' => 'AOI',
    'desc'  => '2D-3D inline and offline AOI with AI-powered defect detection and zero false escapes.',
    'count' => '4 Products',
    'href'  => '/products/aoi',
    'img'   => get_template_directory_uri() . '/Assets/product2asc.jpg',
  ],
  [
    'name'  => 'Solder Paste Inspection',
    'short' => 'SPI',
    'desc'  => 'Industry-leading 3D SPI for complete paste volume and area measurement.',
    'count' => '7 Products',
    'href'  => '/products/spi',
    'img'   => get_template_directory_uri() . '/Assets/product1acs.png',
  ],
  [
    'name'  => 'Refurbished AOI & SPI',
    'short' => 'Pre-Owned',
    'desc'  => 'Certified pre-owned and refurbished inspection systems at cost-effective prices.',
    'count' => '10 Products',
    'href'  => '/products/pre-owned',
    'img'   => get_template_directory_uri() . '/Assets/product3asc.png',
  ],
  [
    'name'  => 'Industrial Metrology',
    'short' => 'Metrology',
    'desc'  => 'Sub-micron 3D scanning systems for non-contact measurement and CAD comparison.',
    'count' => '5 Products',
    'href'  => '/products/metrology',
    'img'   => get_template_directory_uri() . '/Assets/product4asc.png',
  ],
  [
    'name'  => 'Conformal Coating Inspection',
    'short' => 'CCI',
    'desc'  => 'Full coverage and thickness measurement for conformal coating processes.',
    'count' => '3 Products',
    'href'  => '/products/cci',
    'img'   => get_template_directory_uri() . '/Assets/product1acs.png',
  ],
  [
    'name'  => 'Digital Video Inspection',
    'short' => 'DVI',
    'desc'  => 'High-resolution digital video systems for manual and semi-automated inspection.',
    'count' => '6 Products',
    'href'  => '/products/dvi',
    'img'   => get_template_directory_uri() . '/Assets/product2asc.jpg',
  ],
  [
    'name'  => '3D Metrology Systems',
    'short' => '3D Scan',
    'desc'  => 'Precision 3D laser scanners for semiconductor and electronics manufacturers.',
    'count' => '4 Products',
    'href'  => '/products/3d-metrology',
    'img'   => get_template_directory_uri() . '/Assets/product3asc.png',
  ],
  [
    'name'  => 'Jetting Valves',
    'short' => 'Jetting',
    'desc'  => 'Fully integrated jetting valves for solder paste and adhesive dispensing.',
    'count' => '8 Products',
    'href'  => '/products/jetting',
    'img'   => get_template_directory_uri() . '/Assets/product4asc.png',
  ],
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ─── Section ──────────────────────────────────────────────────── */
.acs-offer {
  background: #f0f6fc;
  padding: 96px 0 104px;
  font-family: 'DM Sans', sans-serif;
  overflow: hidden;
  position: relative;
}

/* Subtle dot pattern */
.acs-offer::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: radial-gradient(rgba(0,153,238,0.08) 1px, transparent 1px);
  background-size: 28px 28px;
  pointer-events: none;
}

/* ─── Header ───────────────────────────────────────────────────── */
.acs-offer__header {
  text-align: center;
  padding: 0 32px;
  margin-bottom: 56px;
  position: relative;
  z-index: 1;

  opacity: 0;
  transform: translateY(18px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.acs-offer__header.is-visible { opacity: 1; transform: translateY(0); }

.acs-offer__eyebrow {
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

.acs-offer__eyebrow::before,
.acs-offer__eyebrow::after {
  content: '';
  display: block;
  width: 28px;
  height: 1.5px;
  background: #0099ee;
  opacity: 0.5;
}

.acs-offer__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(32px, 4.5vw, 52px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  line-height: 1.05;
  margin-bottom: 16px;
}

.acs-offer__title span { color: #0099ee; }

.acs-offer__subtitle {
  font-size: 15px;
  color: #5a7a96;
  max-width: 640px;
  margin: 0 auto 0;
  line-height: 1.75;
}

/* ─── Carousel wrapper ─────────────────────────────────────────── */
.acs-offer__carousel-wrap {
  position: relative;
  z-index: 1;
}

/* Fade edge masks */
.acs-offer__carousel-wrap::before,
.acs-offer__carousel-wrap::after {
  content: '';
  position: absolute;
  top: 0; bottom: 0;
  width: 80px;
  z-index: 10;
  pointer-events: none;
}

.acs-offer__carousel-wrap::before {
  left: 0;
  background: linear-gradient(to right, #f0f6fc, transparent);
}

.acs-offer__carousel-wrap::after {
  right: 0;
  background: linear-gradient(to left, #f0f6fc, transparent);
}

/* Track */
.acs-offer__track {
  display: flex;
  gap: 20px;
  padding: 16px 80px 24px;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
}

.acs-offer__track::-webkit-scrollbar { display: none; }

/* ─── Product card ─────────────────────────────────────────────── */
.acs-offer-card {
  flex: 0 0 280px;
  background: #ffffff;
  border: 1px solid rgba(0,153,238,0.10);
  border-radius: 6px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  text-decoration: none;
  scroll-snap-align: start;
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  position: relative;
}

.acs-offer-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 56px rgba(0,100,200,0.13);
  border-color: rgba(0,153,238,0.28);
}

/* Top accent */
.acs-offer-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, #0099ee, #33ccff);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s ease;
  z-index: 2;
}

.acs-offer-card:hover::before { transform: scaleX(1); }

/* Image */
.acs-offer-card__img {
  height: 200px;
  background: #f0f6fc;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  position: relative;
  padding: 20px;
}

.acs-offer-card__img img {
  max-height: 160px;
  max-width: 100%;
  object-fit: contain;
  transition: transform 0.4s ease;
  filter: drop-shadow(0 4px 12px rgba(0,0,0,0.10));
}

.acs-offer-card:hover .acs-offer-card__img img { transform: scale(1.07); }

/* Short badge */
.acs-offer-card__badge {
  position: absolute;
  top: 12px;
  right: 12px;
  background: rgba(0,20,60,0.65);
  backdrop-filter: blur(4px);
  color: #fff;
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  padding: 3px 8px;
  border-radius: 2px;
  border-left: 2px solid #0099ee;
}

/* Body */
.acs-offer-card__body {
  padding: 20px 20px 18px;
  flex: 1;
  display: flex;
  flex-direction: column;
  border-top: 1px solid rgba(0,153,238,0.07);
}

.acs-offer-card__count {
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: #0099ee;
  margin-bottom: 6px;
}

.acs-offer-card__name {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 18px;
  font-weight: 700;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  line-height: 1.2;
  margin-bottom: 8px;
  transition: color 0.2s ease;
}

.acs-offer-card:hover .acs-offer-card__name { color: #0099ee; }

.acs-offer-card__desc {
  font-size: 12.5px;
  color: #6a8aa0;
  line-height: 1.65;
  flex: 1;
  margin-bottom: 16px;
}

.acs-offer-card__link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.09em;
  text-transform: uppercase;
  color: #0099ee;
  transition: gap 0.2s ease;
}

.acs-offer-card__link svg {
  width: 12px;
  height: 12px;
  transition: transform 0.2s ease;
}

.acs-offer-card:hover .acs-offer-card__link { gap: 10px; }
.acs-offer-card:hover .acs-offer-card__link svg { transform: translateX(3px); }

/* ─── Arrow controls ───────────────────────────────────────────── */
.acs-offer__controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-top: 36px;
  padding: 0 32px;
  position: relative;
  z-index: 1;
}

.acs-offer__arrow {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  background: #ffffff;
  border: 1px solid rgba(0,153,238,0.20);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
  flex-shrink: 0;
}

.acs-offer__arrow:hover {
  background: #0099ee;
  border-color: #0099ee;
  box-shadow: 0 4px 16px rgba(0,153,238,0.30);
  transform: scale(1.08);
}

.acs-offer__arrow svg {
  width: 18px;
  height: 18px;
  color: #0099ee;
  transition: color 0.2s ease;
}

.acs-offer__arrow:hover svg { color: #fff; }

/* Progress dots */
.acs-offer__dots {
  display: flex;
  gap: 6px;
}

.acs-offer__dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: rgba(0,153,238,0.20);
  cursor: pointer;
  transition: background 0.2s ease, transform 0.2s ease;
}

.acs-offer__dot.is-active {
  background: #0099ee;
  transform: scale(1.4);
}

/* ─── Bottom CTA ───────────────────────────────────────────────── */
.acs-offer__footer {
  text-align: center;
  margin-top: 44px;
  padding: 0 32px;
  position: relative;
  z-index: 1;
}

.acs-offer__cta {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 32px;
  background: #0099ee;
  color: #fff;
  text-decoration: none;
  border-radius: 3px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
}

.acs-offer__cta:hover {
  background: #007acc;
  box-shadow: 0 6px 24px rgba(0,153,238,0.30);
  transform: translateY(-2px);
}

.acs-offer__cta svg { width: 14px; height: 14px; transition: transform 0.2s ease; }
.acs-offer__cta:hover svg { transform: translateX(3px); }

/* ─── Responsive ───────────────────────────────────────────────── */
@media (max-width: 640px) {
  .acs-offer { padding: 64px 0 72px; }
  .acs-offer-card { flex: 0 0 240px; }
  .acs-offer__track { padding: 16px 40px 24px; gap: 14px; }
}
</style>

<section class="acs-offer" aria-label="We Offer — Products & Services">

  <!-- Header -->
  <div class="acs-offer__header">
    <div class="acs-offer__eyebrow">We're Flexible</div>
    <h2 class="acs-offer__title">We Offer a <span>Wide Variety</span><br>of Products &amp; Services</h2>
    <p class="acs-offer__subtitle">
      From the original LaserVision SP2D and VisionMaster® line of SPI systems to the most
      current VisionPro Series — ACS International has the right inspection tool for every
      demanding AOI, SPI, DVI, or General Metrology requirement.
    </p>
  </div>

  <!-- Carousel -->
  <div class="acs-offer__carousel-wrap">
    <div class="acs-offer__track" id="acs-offer-track">

      <?php foreach ($products as $i => $p) : ?>
      <a href="<?php echo esc_url($p['href']); ?>" class="acs-offer-card">
        <div class="acs-offer-card__img">
          <span class="acs-offer-card__badge"><?php echo esc_html($p['short']); ?></span>
          <img
            src="<?php echo esc_url($p['img']); ?>"
            alt="<?php echo esc_attr($p['name']); ?>"
            loading="<?php echo $i < 3 ? 'eager' : 'lazy'; ?>"
          />
        </div>
        <div class="acs-offer-card__body">
          <div class="acs-offer-card__count"><?php echo esc_html($p['count']); ?></div>
          <div class="acs-offer-card__name"><?php echo esc_html($p['name']); ?></div>
          <p class="acs-offer-card__desc"><?php echo esc_html($p['desc']); ?></p>
          <span class="acs-offer-card__link">
            Learn More
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 8h10M9 4l4 4-4 4"/>
            </svg>
          </span>
        </div>
      </a>
      <?php endforeach; ?>

    </div>
  </div>

  <!-- Arrow Controls + Dots -->
  <div class="acs-offer__controls">

    <button class="acs-offer__arrow" id="acs-offer-prev" aria-label="Previous">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M15 18l-6-6 6-6"/>
      </svg>
    </button>

    <div class="acs-offer__dots" id="acs-offer-dots">
      <?php for ($i = 0; $i < count($products); $i++) : ?>
      <button class="acs-offer__dot <?php echo $i === 0 ? 'is-active' : ''; ?>" data-index="<?php echo $i; ?>" aria-label="Go to slide <?php echo $i + 1; ?>"></button>
      <?php endfor; ?>
    </div>

    <button class="acs-offer__arrow" id="acs-offer-next" aria-label="Next">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 18l6-6-6-6"/>
      </svg>
    </button>

  </div>

  <!-- Bottom CTA -->
  <div class="acs-offer__footer">
    <a href="/products" class="acs-offer__cta">
      Request More Information
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 8h10M9 4l4 4-4 4"/>
      </svg>
    </a>
  </div>

</section>

<script>
(function () {
  const track  = document.getElementById('acs-offer-track');
  const prev   = document.getElementById('acs-offer-prev');
  const next   = document.getElementById('acs-offer-next');
  const dots   = document.querySelectorAll('.acs-offer__dot');
  const cards  = document.querySelectorAll('.acs-offer-card');
  const cardW  = () => cards[0] ? cards[0].offsetWidth + 20 : 300; // card + gap
  let current  = 0;

  function goTo(index) {
    current = Math.max(0, Math.min(index, cards.length - 1));
    track.scrollTo({ left: current * cardW(), behavior: 'smooth' });
    dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
  }

  prev.addEventListener('click', () => goTo(current - 1));
  next.addEventListener('click', () => goTo(current + 1));
  dots.forEach(d => d.addEventListener('click', () => goTo(+d.dataset.index)));

  // Sync dot on manual scroll
  let scrollTimer;
  track.addEventListener('scroll', () => {
    clearTimeout(scrollTimer);
    scrollTimer = setTimeout(() => {
      const idx = Math.round(track.scrollLeft / cardW());
      dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
      current = idx;
    }, 80);
  });

  // Scroll reveal for header
  const header = document.querySelector('.acs-offer__header');
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.2 });
  if (header) obs.observe(header);
})();
</script>
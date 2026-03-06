<?php
/**
 * Template Part: SMT Solutions Section
 * ACS International — Homepage
 */

$featured_products = [
  [
    'title' => '3D Solder Paste Inspection Systems',
    'tag'   => 'SPI',
    'href'  => '/products/spi',
    'desc'  => 'Inline and offline 3D SPI for complete paste volume measurement.',
  ],
  [
    'title' => '2D-3D Automated Optical Inspection Systems',
    'tag'   => 'AOI',
    'href'  => '/products/aoi',
    'desc'  => 'AI-powered defect detection with zero false escapes.',
  ],
  [
    'title' => 'Conformal Coating Inspection Systems',
    'tag'   => 'CCI',
    'href'  => '/products/cci',
    'desc'  => 'Full coverage and thickness measurement for conformal coatings.',
  ],
  [
    'title' => 'Digital Video Inspection Systems',
    'tag'   => 'DVI',
    'href'  => '/products/dvi',
    'desc'  => 'High-resolution digital video for manual and automated inspection.',
  ],
];

$smt_links = [
  ['label' => 'Automated Optical Inspection', 'href' => '/products/aoi'],
  ['label' => 'Solder Paste Inspection',       'href' => '/products/spi'],
  ['label' => 'Digital Video Inspection',       'href' => '/products/dvi'],
  ['label' => 'Pre-Owned / Refurbished',        'href' => '/products/pre-owned'],
];

$metrology_links = [
  ['label' => '3D Laser Scanners',           'href' => '/products/laser-scanners'],
  ['label' => 'Contract Inspection Services', 'href' => '/products/contract-inspection'],
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

.acs-solutions {
  background: #ffffff;
  padding: 96px 32px;
  font-family: 'DM Sans', sans-serif;
}

.acs-solutions__container {
  max-width: 1160px;
  margin: 0 auto;
}

/* ═══ TOP: Featured Products ═══════════════════════════════════════ */
.acs-sol-featured { margin-bottom: 72px; }

.acs-sol-featured__header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 24px;
  margin-bottom: 28px;
  flex-wrap: wrap;
}

.acs-sol-featured__label {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #0099ee;
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 8px;
}

.acs-sol-featured__label::before {
  content: '';
  width: 24px;
  height: 2px;
  background: #0099ee;
  opacity: 0.5;
}

.acs-sol-featured__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(24px, 3vw, 34px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  line-height: 1.1;
}

.acs-sol-featured__title span { color: #0099ee; }

.acs-sol-featured__viewall {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.10em;
  text-transform: uppercase;
  color: #0099ee;
  text-decoration: none;
  white-space: nowrap;
  flex-shrink: 0;
  transition: gap 0.2s ease;
}

.acs-sol-featured__viewall svg { width: 13px; height: 13px; transition: transform 0.2s ease; }
.acs-sol-featured__viewall:hover { gap: 11px; }
.acs-sol-featured__viewall:hover svg { transform: translateX(3px); }

/* Product cards grid */
.acs-sol-products {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
}

.acs-sol-product {
  background: #f7fafd;
  border: 1px solid rgba(0,153,238,0.10);
  border-top: 3px solid transparent;
  border-radius: 4px;
  padding: 24px 20px 22px;
  text-decoration: none;
  display: flex;
  flex-direction: column;
  gap: 10px;
  transition: transform 0.22s ease, box-shadow 0.22s ease, border-top-color 0.22s ease, background 0.22s ease;
  opacity: 0;
  transform: translateY(20px);
}

.acs-sol-product.is-visible {
  opacity: 1;
  transform: translateY(0);
  transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.22s ease, border-top-color 0.22s ease;
}

.acs-sol-product:nth-child(1) { transition-delay: 0.00s; }
.acs-sol-product:nth-child(2) { transition-delay: 0.08s; }
.acs-sol-product:nth-child(3) { transition-delay: 0.16s; }
.acs-sol-product:nth-child(4) { transition-delay: 0.24s; }

.acs-sol-product:hover {
  transform: translateY(-5px);
  box-shadow: 0 14px 40px rgba(0,100,200,0.10);
  border-top-color: #0099ee;
  background: #ffffff;
}

.acs-sol-product__tag {
  display: inline-flex;
  align-items: center;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #0099ee;
  background: rgba(0,153,238,0.08);
  border: 1px solid rgba(0,153,238,0.15);
  padding: 3px 9px;
  border-radius: 2px;
  width: fit-content;
}

.acs-sol-product__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 17px;
  font-weight: 700;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  line-height: 1.25;
  transition: color 0.2s ease;
}

.acs-sol-product:hover .acs-sol-product__title { color: #0099ee; }

.acs-sol-product__desc {
  font-size: 13px;
  color: #6a8aa0;
  line-height: 1.65;
  flex: 1;
}

.acs-sol-product__link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.09em;
  text-transform: uppercase;
  color: #0099ee;
  margin-top: 6px;
  transition: gap 0.2s ease;
}

.acs-sol-product__link svg { width: 12px; height: 12px; transition: transform 0.2s ease; }
.acs-sol-product:hover .acs-sol-product__link { gap: 10px; }
.acs-sol-product:hover .acs-sol-product__link svg { transform: translateX(3px); }

/* ═══ BOTTOM: Two-column links ═════════════════════════════════════ */
.acs-sol-links {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 48px;
  border-top: 1px solid rgba(0,153,238,0.10);
  padding-top: 56px;
}

.acs-sol-col__tag {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-size: 10.5px;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #0099ee;
  margin-bottom: 12px;
}

.acs-sol-col__tag::before {
  content: '';
  width: 20px;
  height: 2px;
  background: #0099ee;
}

.acs-sol-col__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(22px, 2.5vw, 30px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  line-height: 1.1;
  margin-bottom: 10px;
}

.acs-sol-col__title span { color: #0099ee; }

.acs-sol-col__desc {
  font-size: 13.5px;
  color: #6a8aa0;
  line-height: 1.7;
  margin-bottom: 24px;
}

.acs-sol-linklist {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 4px;
  margin-bottom: 28px;
}

.acs-sol-linklist li a {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 13px 18px;
  background: #f7fafd;
  border: 1px solid rgba(0,153,238,0.08);
  border-left: 3px solid transparent;
  border-radius: 3px;
  color: #1a2b3c;
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
  transition: background 0.2s ease, border-left-color 0.2s ease, color 0.2s ease, padding-left 0.2s ease;
}

.acs-sol-linklist li a:hover {
  background: #edf5ff;
  border-left-color: #0099ee;
  color: #0099ee;
  padding-left: 22px;
}

.acs-sol-linklist li a svg {
  width: 14px;
  height: 14px;
  color: #c0d8ea;
  flex-shrink: 0;
  transition: color 0.2s ease, transform 0.2s ease;
}

.acs-sol-linklist li a:hover svg {
  color: #0099ee;
  transform: translateX(3px);
}

.acs-sol-col__btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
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

.acs-sol-col__btn:hover {
  background: #007acc;
  box-shadow: 0 6px 20px rgba(0,153,238,0.28);
  transform: translateY(-2px);
}

.acs-sol-col__btn svg { width: 14px; height: 14px; transition: transform 0.2s ease; }
.acs-sol-col__btn:hover svg { transform: translateX(3px); }

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 960px) {
  .acs-sol-products { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
  .acs-sol-links { grid-template-columns: 1fr; gap: 40px; }
}

@media (max-width: 540px) {
  .acs-solutions { padding: 64px 16px; }
  .acs-sol-products { grid-template-columns: 1fr; }
}
</style>

<section class="acs-solutions" aria-label="ACS Solutions">
  <div class="acs-solutions__container">

    <!-- TOP: Featured Products -->
    <div class="acs-sol-featured">
      <div class="acs-sol-featured__header">
        <div>
          <div class="acs-sol-featured__label">Our Product Lines</div>
          <h2 class="acs-sol-featured__title">Featured <span>Inspection Systems</span></h2>
        </div>
        <a href="/products" class="acs-sol-featured__viewall">
          View All Products
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

      <div class="acs-sol-products">
        <?php foreach ($featured_products as $product) : ?>
        <a href="<?php echo esc_url($product['href']); ?>" class="acs-sol-product">
          <span class="acs-sol-product__tag"><?php echo esc_html($product['tag']); ?></span>
          <span class="acs-sol-product__title"><?php echo esc_html($product['title']); ?></span>
          <span class="acs-sol-product__desc"><?php echo esc_html($product['desc']); ?></span>
          <span class="acs-sol-product__link">
            View Products
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 8h10M9 4l4 4-4 4"/>
            </svg>
          </span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- BOTTOM: Two-column product links -->
    <div class="acs-sol-links">

      <div class="acs-sol-col">
        <div class="acs-sol-col__tag">SMT Inspection</div>
        <h3 class="acs-sol-col__title">Inspection &amp; Measurement<br><span>Systems for SMT</span></h3>
        <p class="acs-sol-col__desc">
          As the recognized leader for quality inspection systems, ACS International offers
          AOI, SPI, Conformal Coating coverage and CMM solutions with high accuracy and speed.
        </p>
        <ul class="acs-sol-linklist">
          <?php foreach ($smt_links as $link) : ?>
          <li>
            <a href="<?php echo esc_url($link['href']); ?>">
              <?php echo esc_html($link['label']); ?>
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 8h10M9 4l4 4-4 4"/>
              </svg>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="/products/smt" class="acs-sol-col__btn">
          Learn More
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

      <div class="acs-sol-col">
        <div class="acs-sol-col__tag">Industrial Metrology</div>
        <h3 class="acs-sol-col__title">3D Scanning Inspection<br><span>Systems &amp; Services</span></h3>
        <p class="acs-sol-col__desc">
          Standard of excellence in 3D scanning and measurement — delivering sub-micron
          accuracy for semiconductor, aerospace, and electronics manufacturers worldwide.
        </p>
        <ul class="acs-sol-linklist">
          <?php foreach ($metrology_links as $link) : ?>
          <li>
            <a href="<?php echo esc_url($link['href']); ?>">
              <?php echo esc_html($link['label']); ?>
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 8h10M9 4l4 4-4 4"/>
              </svg>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="/products/metrology" class="acs-sol-col__btn">
          Learn More
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>

    </div>

  </div>
</section>

<script>
(function () {
  const cards = document.querySelectorAll('.acs-sol-product');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('is-visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  cards.forEach(card => observer.observe(card));
})();
</script>
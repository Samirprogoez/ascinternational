<?php
/**
 * Template Part: Products Section
 * asc International — Homepage Products
 */

$products = [
  [
    'title'    => 'Solder Paste Inspection',
    'subtitle' => 'Inline and Offline SPI',
    'tag'      => '3D SPI',
    'href'     => '/products/spi',
    'img'      => get_template_directory_uri() . '/Assets/product1asc.png',
    'features' => ['100% board coverage', 'Real-time process control', '±1µm repeatability'],
  ],
  [
    'title'    => 'Automated Optical Inspection',
    'subtitle' => 'Inline and Offline AOI',
    'tag'      => '2D / 3D AOI',
    'href'     => '/products/aoi',
    'img'      => get_template_directory_uri() . '/Assets/product2asc.jpg',
    'features' => ['AI-powered defect detection', 'Zero false escapes', 'Multi-angle imaging'],
  ],
  [
    'title'    => 'Universal Product Inspection',
    'subtitle' => 'Offline General Inspection',
    'tag'      => 'UPI',
    'href'     => '/products/upi',
    'img'      => get_template_directory_uri() . '/Assets/product3asc.png',
    'features' => ['Flexible board sizes', 'High-speed scanning', 'Traceability reporting'],
  ],
  [
    'title'    => 'Industrial Metrology',
    'subtitle' => '3D Scanning Systems',
    'tag'      => 'METROLOGY',
    'href'     => '/products/metrology',
    'img'      => get_template_directory_uri() . '/Assets/product4asc.png',
    'features' => ['Sub-micron accuracy', 'Non-contact measurement', 'CAD comparison'],
  ],
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ─── Section ────────────────────────────────────────────────────── */
.asc-products {
background: #ffffff;
  padding: 96px 32px 104px;
  font-family: 'DM Sans', sans-serif;
}

.asc-products__container {
  max-width: 1240px;
  margin: 0 auto;
}

/* ─── Header ─────────────────────────────────────────────────────── */
.asc-products__header {
  text-align: center;
  margin-bottom: 60px;
}

.asc-products__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 16px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: #0099ee;
}

.asc-products__eyebrow::before,
.asc-products__eyebrow::after {
  content: '';
  display: block;
  width: 28px;
  height: 1.5px;
  background: #0099ee;
  opacity: 0.5;
}

.asc-products__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(30px, 3.5vw, 46px);
  font-weight: 800;
  color: #05111f;
  line-height: 1.1;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  margin-bottom: 16px;
}

.asc-products__title span {
  color: #0099ee;
}

.asc-products__subtitle {
  font-size: 15.5px;
  font-weight: 400;
  color: #6a8aa0;
  max-width: 600px;
  margin: 0 auto;
  line-height: 1.65;
}

/* ─── Grid ───────────────────────────────────────────────────────── */
.asc-products__grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

/* ─── Card ───────────────────────────────────────────────────────── */
.asc-product-card {
  background: #ffffff;
  border: 1px solid rgba(0, 153, 238, 0.10);
  border-radius: 6px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  text-decoration: none;
  position: relative;
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;

  /* Reveal animation */
  opacity: 0;
  transform: translateY(24px);
}

.asc-product-card.is-visible {
  opacity: 1;
  transform: translateY(0);
  transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.asc-product-card:nth-child(1) { transition-delay: 0.00s; }
.asc-product-card:nth-child(2) { transition-delay: 0.08s; }
.asc-product-card:nth-child(3) { transition-delay: 0.16s; }
.asc-product-card:nth-child(4) { transition-delay: 0.24s; }

.asc-product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 16px 48px rgba(0, 100, 200, 0.12);
  border-color: rgba(0, 153, 238, 0.3);
}

/* Top blue accent line */
.asc-product-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, #0099ee, #33bbff);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s ease;
}

.asc-product-card:hover::before {
  transform: scaleX(1);
}

/* ─── Image area ─────────────────────────────────────────────────── */
.asc-product-card__img-wrap {
  background: #ffffff;
  height: 280px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  position: relative;
  padding: 24px;
}

.asc-product-card__img-wrap img {
  max-height: 220px;
  max-width: 100%;
  object-fit: contain;
  transition: transform 0.4s ease;
  filter: drop-shadow(0 4px 16px rgba(0,0,0,0.10));
}

.asc-product-card:hover .asc-product-card__img-wrap img {
  transform: scale(1.06);
}

/* Tag badge */
.asc-product-card__tag {
  position: absolute;
  top: 14px;
  right: 14px;
  background: rgba(0, 153, 238, 0.08);
  border: 1px solid rgba(0, 153, 238, 0.2);
  color: #0099ee;
  font-family: 'DM Sans', sans-serif;
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  padding: 4px 9px;
  border-radius: 2px;
}

/* ─── Body ───────────────────────────────────────────────────────── */
.asc-product-card__body {
  padding: 22px 22px 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
  border-top: 1px solid rgba(0, 153, 238, 0.07);
}

.asc-product-card__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 19px;
  font-weight: 700;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  line-height: 1.2;
  margin-bottom: 4px;
  transition: color 0.2s ease;
}

.asc-product-card:hover .asc-product-card__title {
  color: #0099ee;
}

.asc-product-card__sub {
  font-size: 12.5px;
  color: #8aaabf;
  font-weight: 400;
  letter-spacing: 0.02em;
  margin-bottom: 16px;
}

/* Feature list */
.asc-product-card__features {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 20px;
}

.asc-product-card__features li {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12.5px;
  color: #4a6880;
  font-weight: 400;
}

.asc-product-card__features li::before {
  content: '';
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: #0099ee;
  flex-shrink: 0;
  opacity: 0.7;
}

/* CTA link */
.asc-product-card__link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #0099ee;
  margin-top: auto;
  transition: gap 0.2s ease;
}

.asc-product-card__link svg {
  width: 14px;
  height: 14px;
  transition: transform 0.2s ease;
}

.asc-product-card:hover .asc-product-card__link {
  gap: 10px;
}

.asc-product-card:hover .asc-product-card__link svg {
  transform: translateX(3px);
}

/* ─── Bottom CTA ─────────────────────────────────────────────────── */
.asc-products__footer {
  text-align: center;
  margin-top: 52px;
}

.asc-products__cta {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  background: #0099ee;
  color: #fff;
  text-decoration: none;
  padding: 14px 32px;
  border-radius: 3px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
}

.asc-products__cta:hover {
  background: #007acc;
  box-shadow: 0 6px 24px rgba(0, 153, 238, 0.3);
  transform: translateY(-2px);
}

.asc-products__cta svg {
  width: 15px;
  height: 15px;
  transition: transform 0.2s ease;
}

.asc-products__cta:hover svg {
  transform: translateX(3px);
}

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 1024px) {
  .asc-products__grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 560px) {
  .asc-products { padding: 64px 16px 72px; }
  .asc-products__grid { grid-template-columns: 1fr; gap: 16px; }
}
</style>

<section class="asc-products" aria-label="asc Product Lines">
  <div class="asc-products__container">

    <!-- Section Header -->
    <div class="asc-products__header">
      <div class="asc-products__eyebrow">asc International Solutions</div>
      <h2 class="asc-products__title">
        Looking for a <span>Reliable &amp; Affordable</span><br>Inspection Solution?
      </h2>
      <p class="asc-products__subtitle">
        asc International is your #1 global supplier of 3D SPI, 2D–3D AOI, AXI and General Metrology Solutions.
      </p>
    </div>

    <!-- Product Grid -->
    <div class="asc-products__grid">
      <?php foreach ($products as $product) : ?>
      <a href="<?php echo esc_url($product['href']); ?>" class="asc-product-card">

        <div class="asc-product-card__img-wrap">
          <span class="asc-product-card__tag"><?php echo esc_html($product['tag']); ?></span>
          <img
            src="<?php echo esc_url($product['img']); ?>"
            alt="<?php echo esc_attr($product['title']); ?>"
            loading="lazy"
          />
        </div>

        <div class="asc-product-card__body">
          <div class="asc-product-card__title"><?php echo esc_html($product['title']); ?></div>
          <div class="asc-product-card__sub"><?php echo esc_html($product['subtitle']); ?></div>

          <ul class="asc-product-card__features">
            <?php foreach ($product['features'] as $f) : ?>
              <li><?php echo esc_html($f); ?></li>
            <?php endforeach; ?>
          </ul>

          <span class="asc-product-card__link">
            Learn More
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 8h10M9 4l4 4-4 4"/>
            </svg>
          </span>
        </div>

      </a>
      <?php endforeach; ?>
    </div>

    <!-- Footer CTA -->
    <div class="asc-products__footer">
      <a href="/products" class="asc-products__cta">
        View All Products
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 8h10M9 4l4 4-4 4"/>
        </svg>
      </a>
    </div>

  </div>
</section>

<script>
(function () {
  const cards = document.querySelectorAll('.asc-product-card');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  cards.forEach(card => observer.observe(card));
})();
</script>
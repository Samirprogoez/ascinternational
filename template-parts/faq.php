<?php
/**
 * Template Part: FAQ Section
 * asc International — Homepage
 */

$faqs = [
  [
    'q' => 'What types of inspection systems does asc International offer?',
    'a' => 'asc International offers a comprehensive portfolio including 3D Solder Paste Inspection (SPI), 2D-3D Automated Optical Inspection (AOI), Conformal Coating Inspection (CCI), Digital Video Inspection (DVI), 3D Metrology Systems, and Jetting Valves for solder paste and adhesives.',
  ],
  [
    'q' => 'Does asc International provide support and service after purchase?',
    'a' => 'Yes. asc International provides full post-sale support including installation, on-site training, remote diagnostics, spare parts, and preventive maintenance programs. Our global support network ensures fast response times wherever you are located.',
  ],
  [
    'q' => 'Can asc International systems integrate into my existing SMT line?',
    'a' => 'Absolutely. All asc inspection systems are designed with open communication protocols and can integrate seamlessly into your existing SMT production line — including inline, offline, and standalone configurations. Our engineers will work with you to ensure compatibility.',
  ],
  [
    'q' => 'What industries does asc International serve?',
    'a' => 'asc International serves a wide range of industries including consumer electronics, automotive electronics, aerospace and defense, medical devices, telecommunications, and industrial manufacturing — any sector requiring high-precision PCB inspection and measurement.',
  ],
  [
    'q' => 'Does asc International offer pre-owned or refurbished inspection systems?',
    'a' => 'Yes. We offer a range of certified pre-owned and refurbished AOI and SPI systems that undergo thorough inspection, calibration, and quality checks before resale. These provide a cost-effective path to premium inspection capability.',
  ],
  [
    'q' => 'How long has asc International been in business?',
    'a' => 'asc International was founded in 1992 and has over 32 years of experience in precision SMT inspection. We have installed more than 2,800 systems in over 50 countries, making us one of the most trusted names in the global electronics inspection industry.',
  ],
  [
    'q' => 'Can I request a demo or product evaluation before purchasing?',
    'a' => 'Yes. We encourage prospective customers to request a live demonstration or product evaluation. Contact our team to arrange an on-site visit or remote demo using your own PCB samples so you can see the performance firsthand.',
  ],
  [
    'q' => 'What is asc International\'s guarantee policy?',
    'a' => 'asc International works closely with each customer to develop a custom yield improvement strategy. We stand behind our systems with a satisfaction guarantee — if the solution does not deliver the agreed results, we work with you until it does.',
  ],
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ─── Section ────────────────────────────────────────────────────── */
.asc-faq {
  background: #ffffff;
  padding: 100px 32px;
  font-family: 'DM Sans', sans-serif;
}

.asc-faq__container {
  max-width: 1160px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 360px 1fr;
  gap: 80px;
  align-items: start;
}

/* ─── LEFT: Header ───────────────────────────────────────────────── */
.asc-faq__left {
  position: sticky;
  top: 100px;
  opacity: 0;
  transform: translateX(-24px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.asc-faq__left.is-visible { opacity: 1; transform: translateX(0); }

.asc-faq__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.20em;
  text-transform: uppercase;
  color: #0099ee;
  margin-bottom: 16px;
}

.asc-faq__eyebrow::before {
  content: '';
  width: 22px; height: 2px;
  background: #0099ee;
}

.asc-faq__title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(34px, 4vw, 50px);
  font-weight: 800;
  color: #05111f;
  text-transform: uppercase;
  letter-spacing: 0.01em;
  line-height: 1.05;
  margin-bottom: 18px;
}

.asc-faq__title span { color: #0099ee; }

.asc-faq__desc {
  font-size: 15px;
  color: #5a7a96;
  line-height: 1.78;
  margin-bottom: 32px;
}

/* Contact box */
.asc-faq__contact {
  background: #f0f7ff;
  border: 1px solid rgba(0,153,238,0.15);
  border-left: 4px solid #0099ee;
  border-radius: 5px;
  padding: 22px 20px;
  margin-bottom: 28px;
}

.asc-faq__contact p {
  font-size: 13.5px;
  color: #4a6880;
  line-height: 1.65;
  margin-bottom: 14px;
}

.asc-faq__contact p strong { color: #05111f; font-weight: 600; }

.asc-faq__contact-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 11px 22px;
  background: #0099ee;
  color: #fff;
  text-decoration: none;
  border-radius: 3px;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 12.5px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
}

.asc-faq__contact-btn:hover {
  background: #007acc;
  box-shadow: 0 4px 16px rgba(0,153,238,0.3);
  transform: translateY(-1px);
}

.asc-faq__contact-btn svg { width: 13px; height: 13px; transition: transform 0.2s ease; }
.asc-faq__contact-btn:hover svg { transform: translateX(3px); }

/* ─── RIGHT: Accordion ───────────────────────────────────────────── */
.asc-faq__list {
  display: flex;
  flex-direction: column;
  gap: 8px;
  opacity: 0;
  transform: translateX(24px);
  transition: opacity 0.6s ease 0.15s, transform 0.6s ease 0.15s;
}

.asc-faq__list.is-visible { opacity: 1; transform: translateX(0); }

/* Accordion item */
.asc-faq-item {
  background: #f7fafd;
  border: 1px solid rgba(0,153,238,0.09);
  border-radius: 5px;
  overflow: hidden;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.asc-faq-item.is-open {
  border-color: rgba(0,153,238,0.28);
  box-shadow: 0 6px 24px rgba(0,100,200,0.08);
  background: #ffffff;
}

/* Question button */
.asc-faq-item__btn {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 20px 22px;
  background: transparent;
  border: none;
  cursor: pointer;
  text-align: left;
  font-family: 'DM Sans', sans-serif;
  transition: background 0.15s ease;
}

.asc-faq-item__btn:hover { background: rgba(0,153,238,0.03); }

.asc-faq-item__q {
  font-size: 15px;
  font-weight: 600;
  color: #05111f;
  line-height: 1.4;
  transition: color 0.2s ease;
}

.asc-faq-item.is-open .asc-faq-item__q { color: #0099ee; }

/* Plus/minus icon */
.asc-faq-item__icon {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  border: 1.5px solid rgba(0,153,238,0.25);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  background: #fff;
  transition: background 0.2s ease, border-color 0.2s ease, transform 0.3s ease;
}

.asc-faq-item.is-open .asc-faq-item__icon {
  background: #0099ee;
  border-color: #0099ee;
  transform: rotate(45deg);
}

.asc-faq-item__icon svg {
  width: 14px; height: 14px;
  color: #0099ee;
  transition: color 0.2s ease;
}

.asc-faq-item.is-open .asc-faq-item__icon svg { color: #fff; }

/* Answer panel */
.asc-faq-item__body {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.38s cubic-bezier(0.4,0,0.2,1);
}

.asc-faq-item.is-open .asc-faq-item__body {
  max-height: 400px;
}

.asc-faq-item__a {
  padding: 0 22px 20px 22px;
  font-size: 14px;
  font-weight: 400;
  color: #5a7a96;
  line-height: 1.78;
  border-top: 1px solid rgba(0,153,238,0.07);
  padding-top: 16px;
}

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 900px) {
  .asc-faq__container { grid-template-columns: 1fr; gap: 48px; }
  .asc-faq__left { position: static; }
}

@media (max-width: 540px) {
  .asc-faq { padding: 64px 16px; }
  .asc-faq-item__q { font-size: 14px; }
}
</style>

<section class="asc-faq" aria-label="Frequently Asked Questions">
  <div class="asc-faq__container">

    <!-- LEFT: Header -->
    <div class="asc-faq__left">
      <div class="asc-faq__eyebrow">FAQ</div>
      <h2 class="asc-faq__title">Frequently<br><span>Asked</span><br>Questions</h2>
      <p class="asc-faq__desc">
        Everything you need to know about asc International's inspection systems,
        support services, and global operations. Can't find your answer?
      </p>

      <div class="asc-faq__contact">
        <p><strong>Still have questions?</strong><br>
        Our team is ready to help. Reach out and we'll get back to you within one business day.</p>
        <a href="/contact" class="asc-faq__contact-btn">
          Contact Us
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 8h10M9 4l4 4-4 4"/>
          </svg>
        </a>
      </div>
    </div>

    <!-- RIGHT: Accordion -->
    <div class="asc-faq__list">
      <?php foreach ($faqs as $i => $faq) : ?>
      <div class="asc-faq-item <?php echo $i === 0 ? 'is-open' : ''; ?>">
        <button class="asc-faq-item__btn" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>">
          <span class="asc-faq-item__q"><?php echo esc_html($faq['q']); ?></span>
          <span class="asc-faq-item__icon" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
              <line x1="8" y1="2" x2="8" y2="14"/><line x1="2" y1="8" x2="14" y2="8"/>
            </svg>
          </span>
        </button>
        <div class="asc-faq-item__body">
          <div class="asc-faq-item__a"><?php echo esc_html($faq['a']); ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<script>
(function () {
  // Accordion
  document.querySelectorAll('.asc-faq-item__btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const item    = btn.closest('.asc-faq-item');
      const isOpen  = item.classList.contains('is-open');
      // Close all
      document.querySelectorAll('.asc-faq-item').forEach(el => {
        el.classList.remove('is-open');
        el.querySelector('.asc-faq-item__btn').setAttribute('aria-expanded', 'false');
      });
      // Open clicked (if was closed)
      if (!isOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Scroll reveal
  const targets = document.querySelectorAll('.asc-faq__left, .asc-faq__list');
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  targets.forEach(el => obs.observe(el));
})();
</script>
<?php
/**
 * Template Part: Stats Counter
 * asc International — Homepage Stats
 */
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=DM+Sans:wght@400;500&display=swap');

.asc-counter {
  background: #ffffff;
  padding: 72px 32px;
  border-top: 1px solid rgba(0, 153, 238, 0.10);
  border-bottom: 1px solid rgba(0, 153, 238, 0.10);
}

.asc-counter__inner {
  max-width: 1100px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 0;
}

/* Divider between items */
.asc-counter__item {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  padding: 24px 32px;
  position: relative;
}

.asc-counter__item + .asc-counter__item::before {
  content: '';
  position: absolute;
  left: 0;
  top: 20%;
  height: 60%;
  width: 1px;
  background: rgba(0, 153, 238, 0.15);
}

/* Number */
.asc-counter__number {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: clamp(52px, 6vw, 76px);
  font-weight: 800;
  color: #0099ee;
  line-height: 1;
  letter-spacing: -0.01em;
  display: flex;
  align-items: baseline;
  gap: 2px;

  /* Count-up reveal */
  opacity: 0;
  transform: translateY(16px);
  transition: opacity 0.5s ease, transform 0.5s ease;
}

.asc-counter__item.is-visible .asc-counter__number {
  opacity: 1;
  transform: translateY(0);
}

.asc-counter__suffix {
  font-size: 0.55em;
  font-weight: 700;
  color: #0099ee;
  margin-bottom: 6px;
}

/* Label */
.asc-counter__label {
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 500;
  color: #8aaabf;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  margin-top: 10px;

  opacity: 0;
  transform: translateY(8px);
  transition: opacity 0.5s ease 0.15s, transform 0.5s ease 0.15s;
}

.asc-counter__item.is-visible .asc-counter__label {
  opacity: 1;
  transform: translateY(0);
}

/* Stagger per item */
.asc-counter__item:nth-child(1) .asc-counter__number { transition-delay: 0.00s; }
.asc-counter__item:nth-child(2) .asc-counter__number { transition-delay: 0.10s; }
.asc-counter__item:nth-child(3) .asc-counter__number { transition-delay: 0.20s; }
.asc-counter__item:nth-child(4) .asc-counter__number { transition-delay: 0.30s; }
.asc-counter__item:nth-child(1) .asc-counter__label  { transition-delay: 0.15s; }
.asc-counter__item:nth-child(2) .asc-counter__label  { transition-delay: 0.25s; }
.asc-counter__item:nth-child(3) .asc-counter__label  { transition-delay: 0.35s; }
.asc-counter__item:nth-child(4) .asc-counter__label  { transition-delay: 0.45s; }

/* Responsive */
@media (max-width: 768px) {
  .asc-counter__inner {
    grid-template-columns: repeat(2, 1fr);
  }
  .asc-counter__item:nth-child(3)::before,
  .asc-counter__item:nth-child(1)::before {
    display: none;
  }
  .asc-counter__item:nth-child(3),
  .asc-counter__item:nth-child(4) {
    border-top: 1px solid rgba(0,153,238,0.12);
  }
}

@media (max-width: 480px) {
  .asc-counter__inner {
    grid-template-columns: 1fr 1fr;
  }
  .asc-counter {
    padding: 48px 16px;
  }
}
</style>

<section class="asc-counter" aria-label="Company Stats">
  <div class="asc-counter__inner">

    <div class="asc-counter__item" data-target="32" data-suffix="">
      <div class="asc-counter__number">
        <span class="asc-counter__value">0</span>
      </div>
      <div class="asc-counter__label">Years In Business</div>
    </div>

    <div class="asc-counter__item" data-target="1692" data-suffix="">
      <div class="asc-counter__number">
        <span class="asc-counter__value">0</span>
      </div>
      <div class="asc-counter__label">Global Customer Base</div>
    </div>

    <div class="asc-counter__item" data-target="2822" data-suffix="">
      <div class="asc-counter__number">
        <span class="asc-counter__value">0</span>
      </div>
      <div class="asc-counter__label">Global Installation Base</div>
    </div>

    <div class="asc-counter__item" data-target="7" data-suffix="">
      <div class="asc-counter__number">
        <span class="asc-counter__value">0</span>
      </div>
      <div class="asc-counter__label">Patents</div>
    </div>

  </div>
</section>

<script>
(function () {
  const items = document.querySelectorAll('.asc-counter__item');
  let animated = false;

  function formatNumber(n) {
    return n.toLocaleString('en-US');
  }

  function countUp(el, target, duration) {
    const valueEl = el.querySelector('.asc-counter__value');
    const start = performance.now();
    function step(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      // Ease out cubic
      const ease = 1 - Math.pow(1 - progress, 3);
      const current = Math.round(ease * target);
      valueEl.textContent = formatNumber(current);
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  function runCounters() {
    if (animated) return;
    animated = true;
    items.forEach((item, i) => {
      const target = parseInt(item.dataset.target, 10);
      setTimeout(() => {
        item.classList.add('is-visible');
        countUp(item, target, 1600);
      }, i * 100);
    });
  }

  // IntersectionObserver — trigger when section enters viewport
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        runCounters();
        observer.disconnect();
      }
    });
  }, { threshold: 0.3 });

  const section = document.querySelector('.asc-counter');
  if (section) observer.observe(section);
})();
</script>
<?php
/**
 * ACS International — Homepage
 * Main template file
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>

  <!-- SEO Meta -->
  <title>ACS International | Industry-Leading Electronics Inspection Systems</title>
  <meta name="description" content="ACS International supports electronics manufacturers worldwide with 3D SPI, AOI, Conformal Coating Inspection, 3D Metrology systems and Jetting Valves. Yield improvement — guaranteed."/>
  <meta name="keywords" content="SPI, AOI, Solder Paste Inspection, Automated Optical Inspection, Conformal Coating Inspection, 3D Metrology, Jetting Valves, Electronics Manufacturing"/>

  <!-- Open Graph -->
  <meta property="og:title" content="ACS International | Electronics Inspection Systems"/>
  <meta property="og:description" content="Precision inspection solutions that improve production yields and profits for electronics manufacturers worldwide."/>
  <meta property="og:type" content="website"/>
  <meta property="og:url" content="https://www.acsinternational.com"/>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>

  <!--
    Stylesheet Architecture:
    css/global.css  → variables, reset, utilities, buttons  (always loaded first)
    css/header.css  → loaded inside header.php
    css/hero.css    → loaded inside template-parts/hero.php
    css/footer.css  → loaded inside footer.php
    css/[section].css → each future section loads its own CSS the same way
  -->
  <link rel="stylesheet" href="css/global.css"/>

  <!-- Favicon placeholder -->
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg"/>
</head>

<body class="home-page">

  <?php include 'header.php'; ?>

  <main id="main-content" role="main">

    <?php include 'template-parts/hero.php'; ?>
    <?php include 'template-parts/counter.php'; ?>
    <?php include 'template-parts/productsection.php'; ?>
    <?php include 'template-parts/aboutsection.php'; ?>
    <?php include 'template-parts/evolution.php'; ?>
    <?php include 'template-parts/smtsection.php'; ?>
    <?php include 'template-parts/whyus.php'; ?>
    <?php include 'template-parts/weoffer.php'; ?>
    <?php include 'template-parts/faq.php'; ?>

    <!-- Future sections will be included here:
    include 'template-parts/product-highlights.php';
    include 'template-parts/why-acs.php';
    include 'template-parts/stats-band.php';
    include 'template-parts/testimonials.php';
    include 'template-parts/global-reach.php';
    include 'template-parts/cta-band.php';
    -->

  </main>

  <?php include 'footer.php'; ?>

  <!-- Scripts -->
  <script>
    // Header scroll effect
    (function () {
      const header = document.getElementById('site-header');
      let ticking = false;

      window.addEventListener('scroll', function () {
        if (!ticking) {
          window.requestAnimationFrame(function () {
            header.classList.toggle('scrolled', window.scrollY > 40);
            ticking = false;
          });
          ticking = true;
        }
      });
    })();

    // Hamburger toggle (basic)
    (function () {
      const hamburger = document.querySelector('.hamburger');
      const mobileNav  = document.getElementById('mobile-nav');
      if (!hamburger || !mobileNav) return;

      hamburger.addEventListener('click', function () {
        const open = hamburger.getAttribute('aria-expanded') === 'true';
        hamburger.setAttribute('aria-expanded', String(!open));
        mobileNav.setAttribute('aria-hidden', String(open));
        mobileNav.classList.toggle('open', !open);
        document.body.classList.toggle('nav-open', !open);
      });
    })();

    // Animate stats on scroll into view
    (function () {
      const stats = document.querySelectorAll('.stat-number');
      if (!stats.length || !('IntersectionObserver' in window)) return;

      const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('animated');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.5 });

      stats.forEach(function (el) { observer.observe(el); });
    })();
  </script>

</body>
</html>
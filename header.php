<?php
/**
 * Template Part: Header
 * asc International — Site Header
 * Location: header.php (root)
 */
?>

<style>

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

/* ─── Variables ──────────────────────────────────────────────────── */
:root {
  --sky:        #0099ee;
  --sky-hover:  #007acc;
  --sky-glow:   rgba(0, 153, 238, 0.10);
  --navy:       #05111f;
  --topbar-bg:  #0099ee;
  --header-bg:  #ffffff;
  --text-main:  #1a2b3c;
  --text-muted: #5a7a96;
  --border:     rgba(0, 0, 0, 0.07);
  --border-mid: rgba(0, 0, 0, 0.10);
  --dropdown-bg:#ffffff;
  --transition: 0.22s cubic-bezier(0.4, 0, 0.2, 1);
  --font-ui:    'DM Sans', 'Segoe UI', sans-serif;
  --font-mono:  'JetBrains Mono', 'Courier New', monospace;
  --header-h:   68px;
  --topbar-h:   36px;
}

/* ─── Reset ──────────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.site-header {
  position: sticky;
  top: 0;
  z-index: 1000;
  width: 100%;
  font-family: var(--font-ui);
}

.site-header .container {
  max-width: 1360px;
  margin: 0 auto;
  padding: 0 32px;
  display: flex;
  align-items: center;
}

/* ═══════════════════════════════════════════════════════════════════
   TOP BAR — solid blue
═══════════════════════════════════════════════════════════════════ */
.header-topbar {
  background: var(--topbar-bg);
  height: var(--topbar-h);
}

.header-topbar .container {
  justify-content: space-between;
  height: 100%;
}

.header-topbar > .container > span {
  color: rgba(255,255,255,0.85);
  font-family: var(--font-mono);
  font-size: 10.5px;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.topbar-links {
  display: flex;
  list-style: none;
}

.topbar-links li a {
  display: block;
  padding: 0 14px;
  height: var(--topbar-h);
  line-height: var(--topbar-h);
  color: rgba(255,255,255,0.80);
  text-decoration: none;
  font-size: 11px;
  letter-spacing: 0.04em;
  font-weight: 500;
  transition: color var(--transition), background var(--transition);
}

.topbar-links li a:hover {
  color: #fff;
  background: rgba(0,0,0,0.12);
}

/* ═══════════════════════════════════════════════════════════════════
   MAIN HEADER — white
═══════════════════════════════════════════════════════════════════ */
.header-main {
  background: var(--header-bg);
  height: var(--header-h);
  border-bottom: 1px solid var(--border-mid);
  box-shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
}

.header-main .container {
  height: 100%;
  gap: 0;
  justify-content: flex-start;
}

/* ─── Logo ────────────────────────────────────────────────────────── */
.site-logo {
  display: flex;
  align-items: center;
  gap: 11px;
  text-decoration: none;
  flex-shrink: 0;
  margin-right: 48px;
}

.logo-mark {
  width: 38px;
  height: 38px;
  flex-shrink: 0;
}

.logo-mark svg {
  width: 100%;
  height: 100%;
  filter: drop-shadow(0 0 4px rgba(0, 153, 238, 0.3));
  transition: filter var(--transition);
}

.site-logo:hover .logo-mark svg {
  filter: drop-shadow(0 0 10px rgba(0, 153, 238, 0.55));
}

.logo-text {
  display: flex;
  flex-direction: column;
  line-height: 1;
}

.logo-name {
  font-size: 20px;
  font-weight: 800;
  color: var(--navy);
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.logo-tagline {
  font-size: 9.5px;
  color: var(--sky);
  letter-spacing: 0.2em;
  text-transform: uppercase;
  font-family: var(--font-mono);
  margin-top: 3px;
}

/* ─── Navigation ─────────────────────────────────────────────────── */
.site-nav {
  display: flex;
  align-items: center;
  height: 100%;
  flex: 1;
}

.nav-item {
  position: relative;
  height: 100%;
  display: flex;
  align-items: center;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 5px;
  padding: 0 18px;
  height: 100%;
  color: var(--text-main);
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  letter-spacing: 0.01em;
  white-space: nowrap;
  transition: color var(--transition), background var(--transition);
  position: relative;
}

.nav-link::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 18px;
  right: 18px;
  height: 2px;
  background: var(--sky);
  transform: scaleX(0);
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  transform-origin: center;
}

.nav-item:hover > .nav-link {
  color: var(--sky);
  background: var(--sky-glow);
}

.nav-item:hover > .nav-link::after {
  transform: scaleX(1);
}

.nav-arrow {
  font-size: 10px;
  opacity: 0.45;
  transition: transform var(--transition), opacity var(--transition);
}

.nav-item:hover > .nav-link .nav-arrow {
  transform: rotate(180deg);
  opacity: 0.8;
}

/* ─── Dropdown ───────────────────────────────────────────────────── */
.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 280px;
  background: var(--dropdown-bg);
  border: 1px solid var(--border-mid);
  border-top: 2px solid var(--sky);
  list-style: none;
  padding: 6px 0;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-6px);
  transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s;
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0,0,0,0.06);
  z-index: 200;
}

.nav-item:hover > .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.dropdown-item { position: relative; }

.dropdown-item a {
  display: flex;
  align-items: center;
  padding: 10px 20px 10px 22px;
  color: var(--text-main);
  text-decoration: none;
  font-size: 13px;
  font-weight: 400;
  transition: color var(--transition), background var(--transition), padding var(--transition);
}

.dropdown-item a::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%) scaleY(0);
  width: 2px;
  height: 60%;
  background: var(--sky);
  transition: transform 0.15s ease;
  border-radius: 0 2px 2px 0;
}

.dropdown-item a:hover {
  color: var(--sky);
  background: var(--sky-glow);
  padding-left: 26px;
}

.dropdown-item a:hover::before {
  transform: translateY(-50%) scaleY(1);
}

.dropdown-item + .dropdown-item {
  border-top: 1px solid var(--border);
}

/* ─── Header CTA ─────────────────────────────────────────────────── */
.header-cta {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-left: auto;
  flex-shrink: 0;
}

/* ─── Buttons ────────────────────────────────────────────────────── */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 8px 18px;
  border-radius: 3px;
  font-size: 12.5px;
  font-weight: 600;
  font-family: var(--font-ui);
  letter-spacing: 0.05em;
  text-transform: uppercase;
  text-decoration: none;
  white-space: nowrap;
  cursor: pointer;
  border: 1px solid transparent;
  line-height: 1;
  transition: all var(--transition);
}

.btn:active { transform: scale(0.97); }

.btn-outline {
  background: transparent;
  border-color: var(--border-mid);
  color: var(--text-muted);
}

.btn-outline:hover {
  border-color: var(--sky);
  color: var(--sky);
  background: var(--sky-glow);
}

.btn-primary {
  background: var(--sky);
  border-color: var(--sky);
  color: #fff;
  font-weight: 700;
}

.btn-primary:hover {
  background: var(--sky-hover);
  border-color: var(--sky-hover);
  box-shadow: 0 4px 16px rgba(0, 153, 238, 0.3);
}

/* ─── Hamburger ──────────────────────────────────────────────────── */
.hamburger {
  display: none;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 5px;
  width: 38px;
  height: 38px;
  background: transparent;
  border: 1px solid var(--border-mid);
  border-radius: 3px;
  cursor: pointer;
  padding: 0;
  transition: border-color var(--transition), background var(--transition);
}

.hamburger:hover {
  border-color: var(--sky);
  background: var(--sky-glow);
}

.hamburger span {
  display: block;
  width: 18px;
  height: 1.5px;
  background: var(--text-main);
  border-radius: 2px;
  transition: transform 0.25s ease, opacity 0.25s ease;
}

.hamburger[aria-expanded="true"] span:nth-child(1) { transform: translateY(6.5px) rotate(45deg); }
.hamburger[aria-expanded="true"] span:nth-child(2) { opacity: 0; transform: scaleX(0); }
.hamburger[aria-expanded="true"] span:nth-child(3) { transform: translateY(-6.5px) rotate(-45deg); }

/* ═══════════════════════════════════════════════════════════════════
   MOBILE NAV
═══════════════════════════════════════════════════════════════════ */
.mobile-nav-overlay {
  position: fixed;
  inset: 0;
  top: calc(var(--topbar-h) + var(--header-h));
  background: #fff;
  z-index: 999;
  transform: translateX(100%);
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border-top: 2px solid var(--sky);
  box-shadow: 4px 0 24px rgba(0,0,0,0.08);
}

.mobile-nav-overlay[aria-hidden="false"] { transform: translateX(0); }

.mobile-nav-inner {
  padding: 24px 24px 40px;
  height: 100%;
  overflow-y: auto;
}

.mobile-nav-links {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.mobile-nav-links a {
  display: block;
  padding: 14px 16px;
  color: var(--text-main);
  text-decoration: none;
  font-size: 15px;
  font-weight: 500;
  border-bottom: 1px solid var(--border);
  border-radius: 3px;
  transition: color var(--transition), background var(--transition), padding var(--transition);
}

.mobile-nav-links a:hover {
  color: var(--sky);
  background: var(--sky-glow);
  padding-left: 22px;
}

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 1024px) {
  .site-nav { display: none; }
  .hamburger { display: flex; }
  .header-cta .btn-outline { display: none; }
  .site-logo { margin-right: auto; }
}

@media (max-width: 640px) {
  .site-header .container { padding: 0 16px; }
  .header-topbar > .container > span { display: none; }
  .topbar-links { margin-left: auto; }
  .topbar-links li a { padding: 0 8px; font-size: 10px; }
  .logo-name { font-size: 17px; }
  .logo-tagline { font-size: 8px; }
}

/* ─── Scrolled state ─────────────────────────────────────────────── */
.site-header.is-scrolled .header-main {
  box-shadow: 0 4px 24px rgba(0,0,0,0.10);
}
.site-header.is-scrolled .header-topbar {
  height: 0;
  overflow: hidden;
  transition: height 0.3s ease;
}

</style>

<header class="site-header" id="site-header">

  <!-- Top Bar -->
  <div class="header-topbar">
    <div class="container">
      <span>asc International — Precision Inspection Solutions Worldwide</span>
      <ul class="topbar-links">
        <li><a href="/contact">Contact Us</a></li>
        <li><a href="/support">Support</a></li>
        <li><a href="/distributors">Distributors</a></li>
        <li><a href="/news">News</a></li>
      </ul>
    </div>
  </div>

  <!-- Main Header -->
  <div class="header-main">
    <div class="container">

      <!-- Logo -->
      <a href="/" class="site-logo" aria-label="asc International Home">
        <div class="logo-mark">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="24,2 44,13 44,35 24,46 4,35 4,13" fill="none" stroke="#0099ee" stroke-width="1.5"/>
            <line x1="24" y1="2" x2="24" y2="14" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
            <line x1="24" y1="34" x2="24" y2="46" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
            <line x1="4" y1="13" x2="14" y2="19" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
            <line x1="34" y1="29" x2="44" y2="35" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
            <line x1="44" y1="13" x2="34" y2="19" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
            <line x1="14" y1="29" x2="4" y2="35" stroke="#0099ee" stroke-width="1" opacity="0.4"/>
            <circle cx="24" cy="24" r="7" fill="none" stroke="#0099ee" stroke-width="1.5"/>
            <circle cx="24" cy="24" r="3" fill="#0099ee"/>
            <circle cx="14" cy="19" r="1.5" fill="#00e5a0"/>
            <circle cx="34" cy="19" r="1.5" fill="#00e5a0"/>
            <circle cx="14" cy="29" r="1.5" fill="#00e5a0"/>
            <circle cx="34" cy="29" r="1.5" fill="#00e5a0"/>
          </svg>
        </div>
        <div class="logo-text">
          <span class="logo-name">asc</span>
          <span class="logo-tagline">International</span>
        </div>
      </a>

      <!-- Navigation -->
      <nav class="site-nav" role="navigation" aria-label="Main Navigation">

        <div class="nav-item">
          <a href="/products" class="nav-link">Products <span class="nav-arrow">▾</span></a>
          <ul class="dropdown-menu">
            <li class="dropdown-item"><a href="/products/spi">3D Solder Paste Inspection (SPI)</a></li>
            <li class="dropdown-item"><a href="/products/aoi">2D-3D Automated Optical Inspection (AOI)</a></li>
            <li class="dropdown-item"><a href="/products/cci">Conformal Coating Inspection (CCI)</a></li>
            <li class="dropdown-item"><a href="/products/dvi">Digital Video Inspection (DVI)</a></li>
            <li class="dropdown-item"><a href="/products/metrology">3D Metrology Systems</a></li>
            <li class="dropdown-item"><a href="/products/jetting">Jetting Valves</a></li>
          </ul>
        </div>

        <div class="nav-item">
          <a href="/solutions" class="nav-link">Solutions <span class="nav-arrow">▾</span></a>
          <ul class="dropdown-menu">
            <li class="dropdown-item"><a href="/solutions/yield-improvement">Yield Improvement</a></li>
            <li class="dropdown-item"><a href="/solutions/process-control">Process Control</a></li>
            <li class="dropdown-item"><a href="/solutions/quality-assurance">Quality Assurance</a></li>
            <li class="dropdown-item"><a href="/solutions/integration">System Integration</a></li>
          </ul>
        </div>

        <div class="nav-item">
          <a href="/industries" class="nav-link">Industries</a>
        </div>

        <div class="nav-item">
          <a href="/about" class="nav-link">About <span class="nav-arrow">▾</span></a>
          <ul class="dropdown-menu">
            <li class="dropdown-item"><a href="/about/company">Company Overview</a></li>
            <li class="dropdown-item"><a href="/about/global-offices">Global Offices</a></li>
            <li class="dropdown-item"><a href="/about/team">Leadership Team</a></li>
            <li class="dropdown-item"><a href="/about/careers">Careers</a></li>
          </ul>
        </div>

        <div class="nav-item">
          <a href="/resources" class="nav-link">Resources</a>
        </div>

      </nav>

      <!-- Header Actions -->
      <div class="header-cta">
        <a href="/contact" class="btn btn-outline">Get a Demo</a>
        <a href="/contact" class="btn btn-primary">Request Quote</a>
        <button class="hamburger" aria-label="Toggle mobile menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>

    </div>
  </div>

</header>

<!-- Mobile Nav -->
<div class="mobile-nav-overlay" id="mobile-nav" aria-hidden="true">
  <div class="mobile-nav-inner">
    <nav class="mobile-nav-links">
      <a href="/products">Products</a>
      <a href="/solutions">Solutions</a>
      <a href="/industries">Industries</a>
      <a href="/about">About</a>
      <a href="/resources">Resources</a>
      <a href="/contact" class="btn btn-primary" style="margin-top:16px;">Request Quote</a>
    </nav>
  </div>
</div>
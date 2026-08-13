<?php
$pageTitle = 'Our Services';
$pageDescription = "Explore KSI Bangladesh's full range of services — First Class Contractor, Supplier, Digital Content and IT — tailored solutions for businesses, NGOs and government.";
$activePage = 'services';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
  <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80" alt="KSI Services" loading="eager">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <p class="eyebrow">What We Offer</p>
    <h1 class="hero-title">Comprehensive support for every sector</h1>
    <p class="hero-subtitle">KSI Bangladesh helps businesses, government agencies and enterprises succeed through targeted, sector-specific service groups.</p>
  </div>
</section>

<!-- Stats -->
<section class="stats-bar">
  <div class="container stats-grid">
    <div><span class="stat-value">4</span><span class="stat-label">Business Units</span></div>
    <div><span class="stat-value">12+</span><span class="stat-label">Service Lines</span></div>
    <div><span class="stat-value">500+</span><span class="stat-label">Projects Done</span></div>
    <div><span class="stat-value">50+</span><span class="stat-label">Partners</span></div>
  </div>
</section>

<!-- Service groups -->
<section class="section section-light">
  <div class="container grid-2">

    <div class="service-group">
      <div class="service-group-banner">
        <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80" alt="First Class Contractor">
        <span class="tag">First Class Contractor</span>
        <h2>First Class Contractor</h2>
      </div>
      <div class="service-group-body">
        <p style="color:var(--slate-500);">Civil infrastructure, roads &amp; bridges, industrial establishment and canal excavation across Bangladesh.</p>
        <div class="service-item-list">
          <div class="service-item"><div class="service-item-icon">🛣️</div><div><p class="title">Roads &amp; Bridges</p><p class="details">Design and construction of roads, highways and bridge structures.</p></div></div>
          <div class="service-item"><div class="service-item-icon">🏭</div><div><p class="title">Industrial Establishment</p><p class="details">Factory floors, industrial parks and commercial buildings.</p></div></div>
          <div class="service-item"><div class="service-item-icon">💧</div><div><p class="title">Canal Excavation</p><p class="details">Precision canal digging and waterway development.</p></div></div>
        </div>
        <a href="business-unit.php#contractor" class="btn btn-primary btn-sm mt-btn">Explore First Class Contractor →</a>
      </div>
    </div>

    <div class="service-group">
      <div class="service-group-banner">
        <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=900&q=80" alt="Supplier">
        <span class="tag">Supplier</span>
        <h2>Supplier Services</h2>
      </div>
      <div class="service-group-body">
        <p style="color:var(--slate-500);">End-to-end procurement and supply chain solutions connecting vendors, materials and project sites across Bangladesh.</p>
        <div class="service-item-list">
          <div class="service-item"><div class="service-item-icon">🛒</div><div><p class="title">Procurement</p><p class="details">Strategic sourcing and purchasing for construction, health and IT needs.</p></div></div>
          <div class="service-item"><div class="service-item-icon">🤝</div><div><p class="title">Vendor Management</p><p class="details">Qualified vendor networks with quality checks and performance tracking.</p></div></div>
          <div class="service-item"><div class="service-item-icon">🏭</div><div><p class="title">Materials Supply</p><p class="details">Reliable delivery of equipment, raw materials and consumables on time.</p></div></div>
        </div>
        <a href="business-unit.php#supplier" class="btn btn-primary btn-sm mt-btn">Explore Supplier →</a>
      </div>
    </div>

    <div class="service-group">
      <div class="service-group-banner">
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80" alt="IT Services">
        <span class="tag">IT</span>
        <h2>IT Services</h2>
      </div>
      <div class="service-group-body">
        <p style="color:var(--slate-500);">Digital transformation with secure, scalable and user-friendly systems tailored for Bangladesh.</p>
        <div class="service-item-list">
          <div class="service-item"><div class="service-item-icon">⚙️</div><div><p class="title">Software Development</p><p class="details">Custom web and mobile apps built for rapid, reliable delivery.</p></div></div>
          <div class="service-item"><div class="service-item-icon">☁️</div><div><p class="title">Cloud &amp; Data</p><p class="details">Cloud migration and analytics for smarter, leaner operations.</p></div></div>
          <div class="service-item"><div class="service-item-icon">🛡️</div><div><p class="title">Cybersecurity</p><p class="details">Protect critical systems with modern, layered security controls.</p></div></div>
        </div>
        <a href="business-unit.php#it" class="btn btn-primary btn-sm mt-btn">Explore IT &amp; Technology →</a>
      </div>
    </div>

    <div class="service-group">
      <div class="service-group-banner">
        <img src="https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&w=900&q=80" alt="Digital Content">
        <span class="tag">Digital Content</span>
        <h2>Digital Content Services</h2>
      </div>
      <div class="service-group-body">
        <p style="color:var(--slate-500);">Creative content strategies, production and distribution to grow your brand's digital presence across Bangladesh.</p>
        <div class="service-item-list">
          <div class="service-item"><div class="service-item-icon">✍️</div><div><p class="title">Content Creation</p><p class="details">Written, visual and video content tailored to your audience and goals.</p></div></div>
          <div class="service-item"><div class="service-item-icon">📱</div><div><p class="title">Social Media</p><p class="details">Full management of Facebook, LinkedIn and YouTube channels.</p></div></div>
          <div class="service-item"><div class="service-item-icon">🎨</div><div><p class="title">Design &amp; Branding</p><p class="details">Graphic design, logo creation and visual brand identity systems.</p></div></div>
        </div>
        <a href="business-unit.php#digital-content" class="btn btn-primary btn-sm mt-btn">Explore Digital Content →</a>
      </div>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="container-narrow">
    <h2>Not sure which service fits your needs?</h2>
    <p>Our team is ready to consult and recommend the right solution for your organization.</p>
    <div class="btn-row">
      <a href="contact.php" class="btn btn-white">Talk to Our Team →</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

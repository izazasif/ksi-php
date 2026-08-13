<?php
$pageTitle = 'Contact Us';
$pageDescription = "Get in touch with KSI Bangladesh for project inquiries, consultations or partnership opportunities. We're based in Dhaka and serve all of Bangladesh.";
$activePage = 'contact';
require __DIR__ . '/includes/header.php';

$statusMsg = '';
$statusType = '';
if (isset($_GET['status'])) {
    $statusType = $_GET['status'] === 'success' ? 'success' : 'error';
    $statusMsg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';
}
?>

<!-- Hero -->
<section class="hero">
  <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80" alt="Contact KSI Bangladesh" loading="eager">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <p class="eyebrow">Reach Us</p>
    <h1 class="hero-title">Get in touch with us</h1>
    <p class="hero-subtitle">Project inquiries, consultations or partnership opportunities — we're here to help.</p>
  </div>
</section>

<!-- Info cards -->
<section class="stats-bar">
  <div class="container contact-info-grid">
    <div class="info-card"><div class="icon">📍</div><div><p class="lbl">Address</p><p class="val">House/Flat#GA-5/1,5/2, Mohakhali, Banani, Dhaka-1212</p></div></div>
    <div class="info-card"><div class="icon">📧</div><div><p class="lbl">Email</p><p class="val">ksibd24@gmail.com · info@ksibd.com</p></div></div>
    <div class="info-card"><div class="icon">📞</div><div><p class="lbl">Phone</p><p class="val">+8801713266383 / +8801729677233</p></div></div>
  </div>
</section>

<!-- Map + Form -->
<section class="section section-light">
  <div class="container contact-grid">

    <!-- Map -->
    <div class="map-card">
      <iframe
        src="https://www.openstreetmap.org/export/embed.html?bbox=90.3956%2C23.7888%2C90.4156%2C23.7988&layer=mapnik&marker=23.7938%2C90.4056"
        loading="lazy"
        title="KSI Bangladesh Headquarters Map"></iframe>
      <div class="map-card-body">
        <h3>KSI Bangladesh Headquarters</h3>
        <p class="addr">House/Flat#GA-5/1,5/2, Mohakhali, Banani, Dhaka-1212</p>
        <div class="hours-grid">
          <div class="box"><p class="day">Mon – Thu</p><p class="time">9:00 AM – 6:00 PM</p></div>
          <div class="box"><p class="day">Friday</p><p class="time">9:00 AM – 5:00 PM</p></div>
          <div class="box"><p class="day">Saturday</p><p class="time">10:00 AM – 2:00 PM</p></div>
          <div class="box"><p class="day">Sunday</p><p class="time">Closed</p></div>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="form-card">
      <h2>Send us a message</h2>
      <p>Fill in the form and our team will get back to you within 24 hours.</p>

      <?php if ($statusMsg): ?>
        <div class="form-note show <?php echo $statusType; ?>"><?php echo $statusMsg; ?></div>
      <?php endif; ?>

      <form id="contactForm" class="contact-form" action="contact-submit.php" method="POST" novalidate>
        <div class="form-row">
          <div>
            <label class="field-label" for="name">Full Name</label>
            <input id="name" name="name" type="text" class="input-field" placeholder="Your name" required maxlength="100">
          </div>
          <div>
            <label class="field-label" for="email">Email Address</label>
            <input id="email" name="email" type="email" class="input-field" placeholder="you@example.com" required>
          </div>
        </div>
        <div class="form-row">
          <div>
            <label class="field-label" for="phone">Phone Number</label>
            <input id="phone" name="phone" type="tel" class="input-field" placeholder="01XXXXXXXXX" required maxlength="20">
          </div>
          <div>
            <label class="field-label" for="subject">Subject</label>
            <input id="subject" name="subject" type="text" class="input-field" placeholder="How can we help?" required maxlength="200">
          </div>
        </div>
        <div>
          <label class="field-label" for="message">Message</label>
          <textarea id="message" name="message" rows="5" class="input-field" placeholder="Tell us about your project or inquiry…" required maxlength="2000"></textarea>
        </div>

        <!-- Honeypot -->
        <input type="text" name="website" class="honeypot-field" tabindex="-1" autocomplete="off">

        <button type="submit" id="contactSubmitBtn" class="form-submit">Send Message</button>
        <div id="contactFormNote" class="form-note"></div>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

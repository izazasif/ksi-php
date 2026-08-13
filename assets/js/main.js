document.addEventListener('DOMContentLoaded', function () {
  /* ---------- Mobile menu ---------- */
  var mobileToggle = document.getElementById('mobileToggle');
  var mobileMenu = document.getElementById('mobileMenu');
  if (mobileToggle && mobileMenu) {
    mobileToggle.addEventListener('click', function () {
      var open = mobileMenu.classList.toggle('show');
      mobileToggle.querySelector('.toggle-label').textContent = open ? 'Close' : 'Menu';
    });
  }

  /* ---------- Business Unit dropdown ---------- */
  var dropdownToggle = document.getElementById('businessDropdownToggle');
  var dropdownMenu = document.getElementById('businessDropdownMenu');
  if (dropdownToggle && dropdownMenu) {
    dropdownToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      dropdownMenu.classList.toggle('show');
      dropdownToggle.classList.toggle('active');
    });
    document.addEventListener('click', function (e) {
      if (!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.remove('show');
        dropdownToggle.classList.remove('active');
      }
    });
  }

  /* ---------- Contact form ---------- */
  var form = document.getElementById('contactForm');
  if (form) {
    var submitBtn = document.getElementById('contactSubmitBtn');
    var note = document.getElementById('contactFormNote');

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      // Honeypot — if filled, silently drop (bot).
      var honeypot = form.querySelector('[name="website"]');
      if (honeypot && honeypot.value) return;

      note.className = 'form-note';
      note.textContent = '';
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';

      fetch('contact-submit.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: new URLSearchParams(new FormData(form)),
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (data.success) {
            note.classList.add('show', 'success');
            note.textContent = data.message || 'Message sent successfully. We will get back to you soon!';
            form.reset();
          } else {
            note.classList.add('show', 'error');
            note.textContent = data.message || 'Unable to send message. Please check the form and try again.';
          }
        })
        .catch(function () {
          note.classList.add('show', 'error');
          note.textContent = 'Unable to send message. Please try again later.';
        })
        .finally(function () {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Send Message';
        });
    });
  }
});

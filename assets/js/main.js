document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.getElementById('mainNavbar');
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
  const dotItems = document.querySelectorAll('.dot-nav span');
  const newsletterForm = document.getElementById('newsletterForm');
  const newsletterEmail = document.getElementById('newsletterEmail');
  const newsletterFeedback = document.getElementById('newsletterFeedback');

  // Add subtle shadow on scroll
  window.addEventListener('scroll', () => {
    if (!navbar) return;
    navbar.classList.toggle('scrolled', window.scrollY > 12);
  });

  // Update active nav link on click
  navLinks.forEach((link) => {
    link.addEventListener('click', () => {
      if (link.classList.contains('dropdown-toggle')) return;
      navLinks.forEach((item) => item.classList.remove('active'));
      link.classList.add('active');
    });
  });

  // Testimonial dot toggle
  dotItems.forEach((dot) => {
    dot.addEventListener('click', () => {
      dotItems.forEach((d) => d.classList.remove('active'));
      dot.classList.add('active');
    });
  });

  // Newsletter validation feedback
  if (newsletterForm && newsletterEmail && newsletterFeedback) {
    newsletterForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const email = newsletterEmail.value.trim();
      const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      newsletterFeedback.classList.remove('d-none', 'text-warning', 'text-info');
      if (!isValid) {
        newsletterFeedback.textContent = 'Please enter a valid email address.';
        newsletterFeedback.classList.add('text-warning');
        return;
      }

      newsletterFeedback.textContent = 'Thanks for subscribing! We will keep you updated.';
      newsletterFeedback.classList.add('text-info');
      newsletterForm.reset();
    });
  }
});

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

  // Staggered reveal setup for cards, logos, steps & bars
  const staggerGroups = [
    '#clients .client-logo-img',
    '#about .about-mini-card',
    '#services .service-card',
    '#case-studies .case-card',
    '#why-us .why-pill-card',
    '#process .process-step-card',
    '#testimonials .testimonial-card',
    '#insights .insight-card',
    '.site-footer .newsletter-bar'
  ];

  staggerGroups.forEach((selector) => {
    document.querySelectorAll(selector).forEach((el, idx) => {
      el.classList.add('reveal-item');
      el.style.setProperty('--stagger-i', idx);
    });
  });

  // Scroll-reveal animation via IntersectionObserver
  const revealItems = document.querySelectorAll('.reveal, .reveal-item');
  if ('IntersectionObserver' in window && revealItems.length) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    revealItems.forEach((el) => observer.observe(el));
  } else {
    revealItems.forEach((el) => el.classList.add('is-visible'));
  }

  // Case study metric count-up animation
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const metricEls = document.querySelectorAll('#case-studies .case-card .fs-3');
  if (!prefersReducedMotion && 'IntersectionObserver' in window && metricEls.length) {
    const metricObserver = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const raw = el.textContent.trim();
          const match = raw.match(/^(\d+)(.*)$/);
          if (!match) return;

          const target = parseInt(match[1], 10);
          const suffix = match[2] || '';
          const duration = 900;
          const startTime = performance.now();

          const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = `${Math.round(target * eased)}${suffix}`;
            if (progress < 1) {
              requestAnimationFrame(step);
            } else {
              el.textContent = raw;
            }
          };

          requestAnimationFrame(step);
          obs.unobserve(el);
        });
      },
      { threshold: 0.4 }
    );

    metricEls.forEach((el) => metricObserver.observe(el));
  }

  // Scrollspy for navbar active state
  const sections = document.querySelectorAll('main section[id]');
  if ('IntersectionObserver' in window && sections.length && navLinks.length) {
    const spyObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const id = entry.target.getAttribute('id');
          navLinks.forEach((link) => {
            if (link.classList.contains('dropdown-toggle')) return;
            const href = link.getAttribute('href');
            if (href && href.endsWith(`#${id}`)) {
              navLinks.forEach((item) => item.classList.remove('active'));
              link.classList.add('active');
            }
          });
        });
      },
      { rootMargin: '-35% 0px -55% 0px' }
    );

    sections.forEach((sec) => spyObserver.observe(sec));
  }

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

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
    '#why-us .why-feature-card',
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

  // Hero growth stat (+312%) count-up animation
  const heroStatVal = document.querySelector('.hero-stat-card .stat-value[data-target]');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (heroStatVal && !prefersReducedMotion) {
    const target = parseInt(heroStatVal.getAttribute('data-target') || '312', 10);
    const duration = 1000;
    const startTime = performance.now();
    const animateHeroStat = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      heroStatVal.textContent = `+${Math.round(target * eased)}%`;
      if (progress < 1) {
        requestAnimationFrame(animateHeroStat);
      } else {
        heroStatVal.textContent = `+${target}%`;
      }
    };
    requestAnimationFrame(animateHeroStat);
  }

  // Case study metric count-up animation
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

  // Testimonial slide switcher (dots + prev/next buttons)
  const testimonialSlides = document.querySelectorAll('.testimonial-slide[data-slide-panel]');
  const testimonialPrev = document.getElementById('testimonialPrev');
  const testimonialNext = document.getElementById('testimonialNext');
  let currentSlide = 0;

  const goToTestimonialSlide = (index) => {
    if (!testimonialSlides.length) return;
    currentSlide = (index + testimonialSlides.length) % testimonialSlides.length;
    const targetIndex = String(currentSlide);

    dotItems.forEach((d) => {
      d.classList.toggle('active', d.getAttribute('data-slide') === targetIndex);
    });

    testimonialSlides.forEach((panel) => {
      const isMatch = panel.getAttribute('data-slide-panel') === targetIndex;
      panel.classList.toggle('d-none', !isMatch);
      panel.classList.toggle('is-active', isMatch);
      if (isMatch) {
        panel.querySelectorAll('.reveal-item').forEach((item) => item.classList.add('is-visible'));
      }
    });
  };

  dotItems.forEach((dot) => {
    dot.addEventListener('click', () => {
      const idx = parseInt(dot.getAttribute('data-slide') || '0', 10);
      goToTestimonialSlide(idx);
    });
  });

  if (testimonialPrev) {
    testimonialPrev.addEventListener('click', () => goToTestimonialSlide(currentSlide - 1));
  }
  if (testimonialNext) {
    testimonialNext.addEventListener('click', () => goToTestimonialSlide(currentSlide + 1));
  }

  // Proposal modal service pre-selection & form submission
  const proposalModal = document.getElementById('proposalModal');
  const proposalService = document.getElementById('proposalService');
  const proposalForm = document.getElementById('proposalForm');
  const proposalFeedback = document.getElementById('proposalFeedback');

  if (proposalModal && proposalService) {
    proposalModal.addEventListener('show.bs.modal', (event) => {
      const trigger = event.relatedTarget;
      const service = trigger ? trigger.getAttribute('data-service') : '';
      if (service) {
        const hasOption = Array.from(proposalService.options).some((opt) => opt.value === service);
        if (hasOption) proposalService.value = service;
      }
      if (proposalFeedback) {
        proposalFeedback.classList.add('d-none');
      }
    });
  }

  if (proposalForm && proposalFeedback) {
    proposalForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const name = document.getElementById('proposalName').value.trim();
      const email = document.getElementById('proposalEmail').value.trim();
      const phone = document.getElementById('proposalPhone').value.trim();
      const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      proposalFeedback.classList.remove('d-none', 'text-danger', 'text-success');
      if (!name || !isEmailValid || !phone) {
        proposalFeedback.textContent = 'Please fill in your name, a valid email, and your phone number.';
        proposalFeedback.classList.add('text-danger');
        return;
      }

      proposalFeedback.textContent = 'Thank you! Our growth team will reach out within 24 hours.';
      proposalFeedback.classList.add('text-success');
      proposalForm.reset();
    });
  }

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

<?php
$pageTitle = 'Digiyog Technosoft — Digital Marketing & Technology Agency';
require_once __DIR__ . '/includes/header.php';
?>

  <main>
    <!-- 2. Hero Section -->
    <section id="hero" class="hero-section">
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-6">
            <h1 class="hero-title fw-bold mb-3">
              Stop Looking Like <br>
              Every <span class="hero-title-accent">Other Brand.</span>
            </h1>
            <p class="text-dark mb-2 lh-sm" style="font-size: 1.08rem;">
              In a world where attention lasts seconds, <span class="text-highlight-amber">average</span> <br class="d-none d-md-inline">
              marketing gets ignored.
            </p>
            <p class="text-muted mb-3" style="max-width: 470px; font-size: 0.93rem;">
              DigiYog Technosoft helps brands stand out, get discovered, and grow through creative storytelling, smart technology, and performance-driven marketing.
            </p>
            <p class="fw-bold mb-4" style="color: #0B1B36; font-size: 0.92rem;">
              No fluff. No vanity metrics. Just work that works.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <button type="button" class="btn btn-pill btn-dy-yellow fw-bold" data-bs-toggle="modal" data-bs-target="#proposalModal">
                Let's Talk Growth <i class="bi bi-arrow-up-right" style="font-size: 0.8rem;"></i>
              </button>
              <a href="#case-studies" class="btn btn-pill btn-hero-outline fw-bold">
                <i class="bi bi-play-circle"></i> View Our Work
              </a>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-funnel-scene" aria-label="Attract, Engage, Convert, Grow Marketing Funnel">
              <div class="funnel-ambient-glow" aria-hidden="true"></div>

              <!-- Floating Platform Badges -->
              <div class="funnel-badge funnel-badge--gads" title="Google Ads">
                <svg viewBox="0 0 36 36" width="26" height="26" aria-hidden="true">
                  <path d="M23.5 6.5a3.2 3.2 0 0 1 4.4 1.2l5.2 9a3.2 3.2 0 1 1-5.5 3.2l-5.2-9a3.2 3.2 0 0 1 1.1-4.4z" fill="#4285F4"/>
                  <path d="M12.5 6.5a3.2 3.2 0 0 1 4.4 1.2l10.4 18a3.2 3.2 0 1 1-5.5 3.2l-10.4-18a3.2 3.2 0 0 1 1.1-4.4z" fill="#FBBC04"/>
                  <circle cx="9.8" cy="25.8" r="3.4" fill="#34A853"/>
                </svg>
              </div>

              <div class="funnel-badge funnel-badge--ig" title="Instagram">
                <svg viewBox="0 0 36 36" width="26" height="26" aria-hidden="true">
                  <defs>
                    <linearGradient id="igGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                      <stop offset="0%" stop-color="#FEDA75"/>
                      <stop offset="30%" stop-color="#FA7E1E"/>
                      <stop offset="65%" stop-color="#D62976"/>
                      <stop offset="100%" stop-color="#4F5BD5"/>
                    </linearGradient>
                  </defs>
                  <rect x="3" y="3" width="30" height="30" rx="8.5" fill="url(#igGrad)"/>
                  <rect x="8.5" y="8.5" width="19" height="19" rx="5.5" fill="none" stroke="#fff" stroke-width="2.2"/>
                  <circle cx="18" cy="18" r="4.5" fill="none" stroke="#fff" stroke-width="2.2"/>
                  <circle cx="24" cy="12" r="1.4" fill="#fff"/>
                </svg>
              </div>

              <div class="funnel-badge funnel-badge--meta" title="Meta Ads">
                <svg viewBox="0 0 40 28" width="28" height="20" aria-hidden="true">
                  <path d="M11.2 5C6.8 5 4 9.1 4 14c0 4.6 2.6 8.2 6.5 8.2 3.3 0 5.7-2.2 9.5-8.2 3.8 6 6.2 8.2 9.5 8.2 3.9 0 6.5-3.6 6.5-8.2 0-4.9-2.8-9-7.2-9-3.2 0-5.6 2.3-8.8 7-3.2-4.7-5.6-7-8.8-7zm0 3.6c1.9 0 3.6 1.7 6.3 5.5-2.6 3.7-4.3 4.8-6.3 4.8-2.1 0-3.5-1.9-3.5-4.9 0-3.1 1.4-5.4 3.5-5.4zm17.6 0c2.1 0 3.5 2.3 3.5 5.4 0 3-1.4 4.9-3.5 4.9-2 0-3.7-1.1-6.3-4.8 2.7-3.8 4.4-5.5 6.3-5.5z" fill="#0668E1"/>
                </svg>
              </div>

              <div class="funnel-badge funnel-badge--li" title="LinkedIn">
                <svg viewBox="0 0 36 36" width="36" height="36" aria-hidden="true">
                  <rect width="36" height="36" rx="9" fill="#0A66C2"/>
                  <path d="M11.6 14.8v11.4H8V14.8h3.6zm.2-3.4a2.1 2.1 0 1 1-4.1 0 2.1 2.1 0 0 1 4.1 0zM28 19.7v6.5h-3.6v-6c0-1.5-.5-2.5-1.9-2.5-1 0-1.7.7-2 1.4-.1.2-.1.6-.1.9v6.2h-3.6s.1-10 0-11.4h3.6v1.6c.5-.8 1.4-1.9 3.3-1.9 2.4 0 4.3 1.6 4.3 5.2z" fill="#fff"/>
                </svg>
              </div>

              <div class="funnel-badge funnel-badge--yt" title="YouTube">
                <svg viewBox="0 0 44 32" width="44" height="32" aria-hidden="true">
                  <rect width="44" height="32" rx="8.5" fill="#FF0000"/>
                  <path d="M18 10.2l10.2 5.8L18 21.8V10.2z" fill="#fff"/>
                </svg>
              </div>

              <!-- Growth Metric Card -->
              <div class="hero-stat-card">
                <div class="stat-label">Growth</div>
                <div class="stat-value" data-target="312">+312%</div>
                <div class="stat-bars" aria-hidden="true">
                  <span style="height: 28%;"></span>
                  <span style="height: 44%;"></span>
                  <span style="height: 60%;"></span>
                  <span style="height: 78%;"></span>
                  <span style="height: 100%;"></span>
                </div>
              </div>

              <!-- 3D Marketing Funnel Stack -->
              <div class="funnel-stack">
                <div class="funnel-rim" aria-hidden="true"></div>

                <div class="funnel-tier funnel-tier--attract">
                  <div class="funnel-tier-inner">
                    <i class="bi bi-people-fill funnel-tier-icon" aria-hidden="true"></i>
                    <div class="funnel-tier-text">
                      <span class="funnel-tier-title">Attract</span>
                      <span class="funnel-tier-sub">(Right Audience)</span>
                    </div>
                  </div>
                </div>

                <div class="funnel-tier funnel-tier--engage">
                  <div class="funnel-tier-inner">
                    <i class="bi bi-bullseye funnel-tier-icon" aria-hidden="true"></i>
                    <div class="funnel-tier-text">
                      <span class="funnel-tier-title">Engage</span>
                      <span class="funnel-tier-sub">(Quality Leads)</span>
                    </div>
                  </div>
                </div>

                <div class="funnel-tier funnel-tier--convert">
                  <div class="funnel-tier-inner">
                    <i class="bi bi-funnel funnel-tier-icon" aria-hidden="true"></i>
                    <div class="funnel-tier-text">
                      <span class="funnel-tier-title">Convert</span>
                      <span class="funnel-tier-sub">Ideal Customers</span>
                    </div>
                  </div>
                </div>

                <div class="funnel-tier funnel-tier--grow">
                  <div class="funnel-tier-inner">
                    <i class="bi bi-hearts funnel-tier-icon" aria-hidden="true"></i>
                    <div class="funnel-tier-text">
                      <span class="funnel-tier-title">Grow</span>
                      <span class="funnel-tier-sub">Loyal Customers</span>
                    </div>
                  </div>
                </div>

                <div class="funnel-pedestal" aria-hidden="true"></div>
              </div>

              <span class="funnel-sparkle" aria-hidden="true"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Trusted By / Client Logo Strip -->
    <section id="clients" class="py-3 bg-white border-top border-bottom">
      <div class="container reveal">
        <div class="row align-items-center gy-3">
          <div class="col-lg-3 border-end-lg">
            <div class="d-flex align-items-start gap-2">
              <span class="clients-yellow-bar mt-2 flex-shrink-0"></span>
              <p class="fw-bold mb-0 text-center text-lg-start lh-sm" style="color: #0B1B36; font-size: 1.05rem;">
                Trusted By Brands <br class="d-none d-lg-inline">
                That Refuse To <br class="d-none d-lg-inline">
                Stay Invisible.
              </p>
            </div>
          </div>
          <div class="col-lg-9 ps-lg-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <img src="assets/images/logo-nif.png" alt="#nif GLOBAL" class="client-logo-img">
              <img src="assets/images/logo-shriram.png" alt="The Shri Ram Centennial School" class="client-logo-img">
              <img src="assets/images/logo-advaita.png" alt="ADVAITA Co-operative Group Housing" class="client-logo-img">
              <img src="assets/images/logo-drannu.png" alt="DR ANNU Aesthetics" class="client-logo-img">
              <img src="assets/images/logo-nutrihut.png" alt="Nutrihut by Vandana" class="client-logo-img">
              <img src="assets/images/logo-wwood.png" alt="WWOOD by Alakha" class="client-logo-img">
            </div>
            <p class="text-muted small mt-3 mb-0">
              From startups building momentum to established businesses scaling faster, we've helped brands create impact where it matters most.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. About Us Section -->
    <section id="about" class="py-4">
      <div class="container reveal">
        <div class="row align-items-center g-4">
          <div class="col-lg-5">
            <div class="about-visual-wrap">
              <img src="assets/images/about-team.png" alt="DigiYog Technosoft team collaborating" class="img-fluid w-100">
              <div class="about-growth-badge">
                <div class="about-growth-icon" aria-hidden="true">
                  <svg viewBox="0 0 40 36" width="34" height="30">
                    <circle cx="19" cy="19" r="14" fill="#FEF3C7"/>
                    <rect x="7" y="21" width="5" height="9" rx="1.2" fill="#0B1B36"/>
                    <rect x="14.5" y="16" width="5" height="14" rx="1.2" fill="#0B1B36"/>
                    <rect x="22" y="10" width="5" height="20" rx="1.2" fill="#D9A326"/>
                    <path d="M5 19 Q17 16 28 4" fill="none" stroke="#0B1B36" stroke-width="2" stroke-linecap="round"/>
                    <path d="M23.5 3.8 L28.5 3.5 L27.8 8.5" fill="none" stroke="#0B1B36" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <div class="about-growth-text">
                  <span>Strategy + Creativity</span>
                  <span>+ Technology = Growth</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <span class="eyebrow eyebrow-yellow" style="color: #0B1B36;">About Us</span>
            <h2 class="fw-bold mb-4" style="color: #0B1B36;">Built For Brands That Want More Than Just Marketing.</h2>

            <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
              <div class="col">
                <div class="about-mini-card d-flex align-items-center gap-2">
                  <i class="bi bi-megaphone text-dy-blue fs-4 flex-shrink-0"></i>
                  <span>Anyone can run ads.</span>
                </div>
              </div>
              <div class="col">
                <div class="about-mini-card d-flex align-items-center gap-2">
                  <i class="bi bi-pencil text-warning fs-4 flex-shrink-0"></i>
                  <span>Anyone can post content.</span>
                </div>
              </div>
              <div class="col">
                <div class="about-mini-card featured d-flex align-items-start gap-2">
                  <i class="bi bi-trophy text-warning-emphasis fs-4 flex-shrink-0"></i>
                  <span><strong>But building a brand people remember?</strong> <span class="d-block fw-normal">That's different.</span></span>
                </div>
              </div>
            </div>

            <p class="text-muted mb-3">
              At DigiYog Technosoft, we combine creativity, technology, and strategy to help businesses attract attention, build trust, and drive measurable growth.
            </p>
            <div class="about-quote-bar py-1">
              <p class="fw-bold mb-0" style="color: #0B1B36;">
                We don't chase trends. We create digital experiences <br class="d-none d-md-inline">
                that keep brands ahead of them.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. Our Services Section -->
    <section id="services" class="py-4 bg-light">
      <div class="container reveal">
        <div class="row align-items-end mb-4 gy-3">
          <div class="col-lg-6">
            <span class="eyebrow">Our Services</span>
            <h2 class="fw-bold mb-0">
              Everything You Need To Grow <br class="d-none d-md-inline">
              In The <span class="text-dy-blue">Digital World.</span>
            </h2>
          </div>
          <div class="col-lg-6">
            <p class="text-muted mb-0 small">
              A complete suite of digital marketing and technology solutions designed to generate leads, build brand presence, and drive real business growth.
            </p>
          </div>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-6 g-3">
          <div class="col">
            <div class="service-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="service-icon-box"><i class="bi bi-megaphone-fill"></i></div>
                <h3 class="h6 fw-bold mb-2">Performance Marketing</h3>
                <p class="text-muted small mb-3">Data-backed campaigns that generate qualified leads.</p>
              </div>
              <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Performance Marketing" aria-label="Learn more about Performance Marketing"><i class="bi bi-chevron-right small"></i></a>
            </div>
          </div>

          <div class="col">
            <div class="service-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="service-icon-box"><i class="bi bi-search"></i></div>
                <h3 class="h6 fw-bold mb-2">SEO (Search Engine Optimization)</h3>
                <p class="text-muted small mb-3">Improve rankings, increase visibility, and drive organic growth.</p>
              </div>
              <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="SEO Optimization" aria-label="Learn more about SEO"><i class="bi bi-chevron-right small"></i></a>
            </div>
          </div>

          <div class="col">
            <div class="service-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="service-icon-box"><i class="bi bi-code-slash"></i></div>
                <h3 class="h6 fw-bold mb-2">Web App Design &amp; Development</h3>
                <p class="text-muted small mb-3">Fast, scalable, and user-friendly digital experiences.</p>
              </div>
              <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Web App Design & Development" aria-label="Learn more about Web Development"><i class="bi bi-chevron-right small"></i></a>
            </div>
          </div>

          <div class="col">
            <div class="service-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="service-icon-box text-danger bg-danger bg-opacity-10"><i class="bi bi-camera-reels-fill"></i></div>
                <h3 class="h6 fw-bold mb-2">Video Production</h3>
                <p class="text-muted small mb-3">Story-driven videos that engage viewers and convert.</p>
              </div>
              <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Video Production" aria-label="Learn more about Video Production"><i class="bi bi-chevron-right small"></i></a>
            </div>
          </div>

          <div class="col">
            <div class="service-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="service-icon-box"><i class="bi bi-people-fill"></i></div>
                <h3 class="h6 fw-bold mb-2">Social Media Management</h3>
                <p class="text-muted small mb-3">Content, campaigns, and communities that keep your brand relevant.</p>
              </div>
              <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Social Media Management" aria-label="Learn more about Social Media Management"><i class="bi bi-chevron-right small"></i></a>
            </div>
          </div>

          <div class="col">
            <div class="service-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="service-icon-box"><i class="bi bi-palette-fill"></i></div>
                <h3 class="h6 fw-bold mb-2">Graphics &amp; Print Media</h3>
                <p class="text-muted small mb-3">High-impact visuals for digital and print platforms.</p>
              </div>
              <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Graphics & Print Media" aria-label="Learn more about Graphics and Print Media"><i class="bi bi-chevron-right small"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. Featured Case Studies Section -->
    <section id="case-studies" class="py-4 bg-dy-navy text-white">
      <div class="container reveal">
        <div class="row align-items-center g-4">
          <div class="col-lg-4">
            <span class="eyebrow eyebrow-light">Featured Case Studies</span>
            <h2 class="fw-bold mb-3">
              Results You Can Actually <span class="text-dy-yellow">Measure.</span>
            </h2>
            <p class="text-light opacity-75 small mb-4">
              Every project has a goal. More leads. More traffic. More engagement. More growth. Here's how we've helped brands turn creative ideas into measurable success.
            </p>
            <button type="button" class="btn btn-pill btn-dy-yellow" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Full-Funnel Growth">
              View Case Studies <i class="bi bi-chevron-right small"></i>
            </button>
          </div>

          <div class="col-lg-8 position-relative">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 pe-lg-3">
              <div class="col">
                <div class="case-card">
                  <div class="d-flex flex-column justify-content-between">
                    <div class="small fw-bold text-dark lh-sm">The Shri Ram <span class="d-block fw-normal text-muted" style="font-size: 0.72rem;">Universal School</span></div>
                    <div>
                      <div class="fs-3 fw-bold font-display text-dark lh-1 mb-1">150+</div>
                      <div class="small text-muted lh-sm" style="font-size: 0.76rem;">Admissions in One Season</div>
                    </div>
                  </div>
                  <img src="assets/images/case-school.png" alt="School Campus" class="case-thumb">
                </div>
              </div>

              <div class="col">
                <div class="case-card">
                  <div class="d-flex flex-column justify-content-between">
                    <div class="small fw-bold text-dark lh-sm">DR ANNU <span class="d-block fw-normal text-muted" style="font-size: 0.72rem;">Aesthetics</span></div>
                    <div>
                      <div class="fs-3 fw-bold font-display text-dark lh-1 mb-1">3x</div>
                      <div class="small text-muted lh-sm" style="font-size: 0.76rem;">Growth in Patient Enquiries</div>
                    </div>
                  </div>
                  <img src="assets/images/case-dr-annu.png" alt="Healthcare Clinic" class="case-thumb">
                </div>
              </div>

              <div class="col">
                <div class="case-card position-relative">
                  <div class="d-flex flex-column justify-content-between">
                    <div class="small fw-bold text-success lh-sm">Nutrihut <span class="d-block fw-normal text-muted" style="font-size: 0.72rem;">Nutrition</span></div>
                    <div>
                      <div class="fs-3 fw-bold font-display text-dark lh-1 mb-1">60%</div>
                      <div class="small text-muted lh-sm" style="font-size: 0.76rem;">Reduction in Cost Per Lead</div>
                    </div>
                  </div>
                  <img src="assets/images/case-nutrihut.png" alt="Nutrihut Beverages" class="case-thumb">
                </div>
              </div>
            </div>
            <button type="button" class="case-next-btn d-none d-lg-grid" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Full-Funnel Growth" aria-label="Explore more case studies">
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. Why Choose Us Section -->
    <section id="why-us" class="py-5 why-us-section overflow-hidden">
      <div class="why-dots-bg d-none d-lg-block" aria-hidden="true"></div>
      <div class="container position-relative reveal" style="z-index: 2;">
        <div class="row align-items-center g-4">
          <div class="col-lg-4">
            <div class="why-eyebrow-pill mb-3">
              <span class="why-eyebrow-star"><i class="bi bi-star-fill"></i></span>
              <span>WHY CHOOSE US</span>
            </div>
            <h2 class="fw-bold mb-3" style="font-size: clamp(1.85rem, 2.8vw, 2.35rem); line-height: 1.15; color: #0B1B36;">
              Why Brands Partner <br>With <span class="text-dy-blue">Digiyog</span><span class="text-dy-yellow">.</span>
            </h2>
            <p class="text-muted mb-4" style="max-width: 330px; font-size: 0.94rem;">
              Because your brand deserves more than copy-paste marketing.
            </p>

            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
              <button type="button" class="btn btn-pill btn-dy-blue fw-semibold px-4 py-2" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Full-Funnel Growth">
                Grow Your Brand <i class="bi bi-arrow-right small"></i>
              </button>
              <a href="#process" class="why-watch-btn text-decoration-none">
                <span class="why-play-circle"><i class="bi bi-play-fill"></i></span>
                <span>Watch How It Works</span>
              </a>
            </div>

            <div class="why-stats-strip pt-2">
              <div class="why-stat-item">
                <i class="bi bi-bar-chart-line-fill text-primary fs-5"></i>
                <div>
                  <div class="fw-bold text-dark lh-1" style="font-size: 0.92rem;">100+</div>
                  <div class="text-muted" style="font-size: 0.68rem;">Brands Trust Us</div>
                </div>
              </div>
              <div class="why-stat-divider"></div>
              <div class="why-stat-item">
                <i class="bi bi-trophy-fill text-warning fs-5"></i>
                <div>
                  <div class="fw-bold text-dark lh-1" style="font-size: 0.92rem;">5+ Years</div>
                  <div class="text-muted" style="font-size: 0.68rem;">Of Excellence</div>
                </div>
              </div>
              <div class="why-stat-divider"></div>
              <div class="why-stat-item">
                <i class="bi bi-patch-check-fill text-success fs-5"></i>
                <div>
                  <div class="fw-bold text-dark lh-1" style="font-size: 0.92rem;">100%</div>
                  <div class="text-muted" style="font-size: 0.68rem;">Client Satisfaction</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 text-center">
            <div class="why-target-wrap mx-auto">
              <img src="assets/images/why-target.png?v=<?= filemtime(__DIR__ . '/assets/images/why-target.png') ?>" alt="Precision marketing target" class="img-fluid mx-auto d-block why-target-img">
            </div>
          </div>

          <div class="col-lg-5">
            <div class="row row-cols-1 row-cols-sm-2 g-3">
              <div class="col">
                <a href="#footer" class="why-feature-card text-decoration-none" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Performance Marketing">
                  <span class="why-feature-icon why-icon-yellow"><i class="bi bi-rocket-takeoff"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="why-feature-title">Strategy before execution</div>
                    <div class="why-feature-sub">Plan smart, grow faster</div>
                  </div>
                  <span class="why-feature-arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
              </div>
              <div class="col">
                <a href="#footer" class="why-feature-card text-decoration-none" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Full-Funnel Growth">
                  <span class="why-feature-icon why-icon-mint"><i class="bi bi-envelope-open"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="why-feature-title">Transparent communication</div>
                    <div class="why-feature-sub">Stay informed always</div>
                  </div>
                  <span class="why-feature-arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
              </div>
              <div class="col">
                <a href="#footer" class="why-feature-card text-decoration-none" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Graphics & Print Media">
                  <span class="why-feature-icon why-icon-sky"><i class="bi bi-trophy"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="why-feature-title">Creative backed by purpose</div>
                    <div class="why-feature-sub">Ideas that deliver</div>
                  </div>
                  <span class="why-feature-arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
              </div>
              <div class="col">
                <a href="#footer" class="why-feature-card text-decoration-none" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Social Media Management">
                  <span class="why-feature-icon why-icon-purple"><i class="bi bi-star"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="why-feature-title">Fast-moving and adaptable teams</div>
                    <div class="why-feature-sub">Agile. Focused. Ready.</div>
                  </div>
                  <span class="why-feature-arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
              </div>
              <div class="col">
                <a href="#footer" class="why-feature-card text-decoration-none" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="SEO Optimization">
                  <span class="why-feature-icon why-icon-mint"><i class="bi bi-graph-up-arrow"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="why-feature-title">Marketing focused on business growth</div>
                    <div class="why-feature-sub">Results that matter</div>
                  </div>
                  <span class="why-feature-arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
              </div>
              <div class="col">
                <a href="#footer" class="why-feature-card text-decoration-none" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Web App Design & Development">
                  <span class="why-feature-icon why-icon-peach"><i class="bi bi-lightbulb"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="why-feature-title">Solutions tailored to your goals</div>
                    <div class="why-feature-sub">Your goals, our priority</div>
                  </div>
                  <span class="why-feature-arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. Our Process Section -->
    <section id="process" class="py-4 bg-dy-tint overflow-hidden">
      <div class="container process-wrap reveal">
        <div class="mb-4 mb-lg-2">
          <span class="eyebrow">Our Process</span>
          <h2 class="fw-bold mb-1">From Idea To <span class="text-dy-blue">Impact.</span></h2>
          <p class="text-muted small mb-0">Simple. Transparent. Effective.</p>
        </div>

        <div class="process-stage position-relative">
          <!-- Ascending Wave Connector + Rocket (Desktop) -->
          <div class="process-wave-layer d-none d-lg-block" aria-hidden="true">
            <svg viewBox="0 0 1200 344" preserveAspectRatio="none" class="w-100 h-100 overflow-visible">
              <defs>
                <linearGradient id="processWaveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                  <stop offset="0%" stop-color="#93C5FD" stop-opacity="0"/>
                  <stop offset="10%" stop-color="#3B82F6" stop-opacity="1"/>
                  <stop offset="78%" stop-color="#2563EB" stop-opacity="1"/>
                  <stop offset="87%" stop-color="#FACC15" stop-opacity="1"/>
                  <stop offset="100%" stop-color="#F59E0B" stop-opacity="1"/>
                </linearGradient>
              </defs>
              <path d="M -30 296 C 40 296, 76 302, 112 302 C 175 302, 198 312, 234 309 C 275 306, 305 284, 335 284 C 388 284, 418 294, 460 291 C 502 288, 528 266, 558 266 C 612 266, 640 276, 682 273 C 724 270, 750 248, 781 248 C 835 248, 864 258, 906 255 C 948 252, 974 230, 1004 230 C 1072 230, 1130 242, 1158 214 C 1176 196, 1168 112, 1178 34"
                    fill="none" stroke="url(#processWaveGrad)" stroke-width="5.5" stroke-linecap="round"/>
              <!-- Subtle Sparkles near Rocket -->
              <path d="M1146 62 L1148 68 L1154 70 L1148 72 L1146 78 L1144 72 L1138 70 L1144 68 Z" fill="#FACC15" opacity="0.85"/>
              <path d="M1156 32 L1157.5 36 L1161.5 37.5 L1157.5 39 L1156 43 L1154.5 39 L1150.5 37.5 L1154.5 36 Z" fill="#60A5FA" opacity="0.8"/>
            </svg>
            <!-- Colorful Rocket at Top Right -->
            <svg viewBox="0 0 64 64" class="process-rocket-svg" aria-hidden="true">
              <g transform="rotate(18 32 32)">
                <path d="M26 44 L18 52 L22 36 Z" fill="#EF4444" stroke="#1E293B" stroke-width="1.8" stroke-linejoin="round"/>
                <path d="M38 44 L46 52 L42 36 Z" fill="#EF4444" stroke="#1E293B" stroke-width="1.8" stroke-linejoin="round"/>
                <path d="M32 6 C22 16, 20 30, 24 44 L40 44 C44 30, 42 16, 32 6 Z" fill="#1D4ED8" stroke="#1E293B" stroke-width="1.8" stroke-linejoin="round"/>
                <path d="M32 6 C27 12, 24 18, 23 24 L41 24 C40 18, 37 12, 32 6 Z" fill="#3B82F6"/>
                <circle cx="32" cy="27" r="6" fill="#FACC15" stroke="#FFFFFF" stroke-width="2"/>
                <path d="M27 44 L37 44 L32 56 Z" fill="#F59E0B"/>
              </g>
            </svg>
          </div>

          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4 position-relative" style="z-index: 2;">
            <div class="col">
              <div class="process-step-card process-step-1">
                <span class="step-badge">01.</span>
                <div class="step-icon-svg">
                  <svg viewBox="0 0 48 48" width="42" height="42" fill="none" aria-hidden="true">
                    <circle cx="21" cy="21" r="11" fill="#E0EAFF" stroke="#1E293B" stroke-width="2.2"/>
                    <circle cx="21" cy="21" r="7" fill="#FFFFFF" stroke="#60A5FA" stroke-width="1.4"/>
                    <line x1="29.5" y1="29.5" x2="39" y2="39" stroke="#1E293B" stroke-width="3.2" stroke-linecap="round"/>
                    <line x1="31.5" y1="31.5" x2="38.5" y2="38.5" stroke="#60A5FA" stroke-width="1.4" stroke-linecap="round"/>
                  </svg>
                </div>
                <h3 class="h6 fw-bold mb-2">Understand</h3>
                <p class="text-muted small mb-0">We learn your business, audience, and goals.</p>
                <span class="step-node">1</span>
              </div>
            </div>

            <div class="col">
              <div class="process-step-card process-step-2">
                <span class="step-badge">02.</span>
                <div class="step-icon-svg">
                  <svg viewBox="0 0 48 48" width="42" height="42" fill="none" aria-hidden="true">
                    <path d="M15 39 H33 L31 34 H17 Z" fill="#93C5FD" stroke="#1E293B" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M19 34 C19 27, 23 24, 23 20 C20 21, 16 21, 15 18 C14 15, 19 11, 24 9 L26 6 L29 10 C33 12, 34 18, 32 24 C30 28, 30 31, 31 34 Z" fill="#E0EAFF" stroke="#1E293B" stroke-width="2" stroke-linejoin="round"/>
                    <circle cx="22" cy="14" r="1.4" fill="#1E293B"/>
                  </svg>
                </div>
                <h3 class="h6 fw-bold mb-2">Strategize</h3>
                <p class="text-muted small mb-0">We build a custom roadmap for growth.</p>
                <span class="step-node">2</span>
              </div>
            </div>

            <div class="col">
              <div class="process-step-card process-step-3">
                <span class="step-badge">03.</span>
                <div class="step-icon-svg">
                  <svg viewBox="0 0 48 48" width="42" height="42" fill="none" aria-hidden="true">
                    <polygon points="24,8 38,16 24,24 10,16" fill="#E0EAFF" stroke="#1E293B" stroke-width="2" stroke-linejoin="round"/>
                    <polygon points="10,16 24,24 24,40 10,32" fill="#93C5FD" stroke="#1E293B" stroke-width="2" stroke-linejoin="round"/>
                    <polygon points="38,16 24,24 24,40 38,32" fill="#3B82F6" stroke="#1E293B" stroke-width="2" stroke-linejoin="round"/>
                  </svg>
                </div>
                <h3 class="h6 fw-bold mb-2">Create</h3>
                <p class="text-muted small mb-0">Design, content, campaigns, and experiences come to life.</p>
                <span class="step-node">3</span>
              </div>
            </div>

            <div class="col">
              <div class="process-step-card process-step-4">
                <span class="step-badge">04.</span>
                <div class="step-icon-svg">
                  <svg viewBox="0 0 48 48" width="42" height="42" fill="none" aria-hidden="true">
                    <path d="M35 13 C26 13, 19 19, 16 27 L21 32 C29 29, 35 22, 35 13 Z" fill="#E0EAFF" stroke="#1E293B" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M16 27 L10 28 L14 22 Z" fill="#93C5FD" stroke="#1E293B" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M21 32 L20 38 L26 34 Z" fill="#93C5FD" stroke="#1E293B" stroke-width="1.8" stroke-linejoin="round"/>
                    <circle cx="27" cy="21" r="2.6" fill="#60A5FA" stroke="#1E293B" stroke-width="1.6"/>
                    <path d="M14 34 L10 38" stroke="#F59E0B" stroke-width="2.4" stroke-linecap="round"/>
                  </svg>
                </div>
                <h3 class="h6 fw-bold mb-2">Launch</h3>
                <p class="text-muted small mb-0">We execute across the right channels.</p>
                <span class="step-node">4</span>
              </div>
            </div>

            <div class="col">
              <div class="process-step-card process-step-5">
                <span class="step-badge">05.</span>
                <div class="step-icon-svg">
                  <svg viewBox="0 0 48 48" width="42" height="42" fill="none" aria-hidden="true">
                    <circle cx="24" cy="24" r="16" fill="#E0EAFF" stroke="#1E293B" stroke-width="2"/>
                    <rect x="15" y="26" width="4" height="7" rx="1" fill="#60A5FA" stroke="#1E293B" stroke-width="1.4"/>
                    <rect x="22" y="22" width="4" height="11" rx="1" fill="#3B82F6" stroke="#1E293B" stroke-width="1.4"/>
                    <rect x="29" y="18" width="4" height="15" rx="1" fill="#1D4ED8" stroke="#1E293B" stroke-width="1.4"/>
                    <path d="M15 21 L22 16 L26 18 L33 12" stroke="#1E293B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="29,12 33,12 33,16" stroke="#1E293B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <h3 class="h6 fw-bold mb-2">Optimize</h3>
                <p class="text-muted small mb-0">Continuous improvements to maximize results.</p>
                <span class="step-node">5</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 9. Testimonials Section -->
    <section id="testimonials" class="py-4 testimonials-section overflow-hidden">
      <div class="testimonial-dots-bg d-none d-lg-block" aria-hidden="true"></div>
      <div class="container position-relative reveal" style="z-index: 2;">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
          <div>
            <div class="d-flex align-items-center gap-3 mb-2">
              <div class="why-eyebrow-pill">
                <span class="why-eyebrow-star"><i class="bi bi-star-fill"></i></span>
                <span>Testimonials</span>
              </div>
              <span class="testimonial-eyebrow-line d-none d-sm-inline-block"></span>
            </div>
            <h2 class="fw-bold mb-0" style="font-size: clamp(1.75rem, 2.6vw, 2.2rem); color: #0B1B36;">
              Don't Just Take Our
              <span class="text-dy-blue position-relative d-inline-block">
                Word
                <svg viewBox="0 0 110 14" class="word-underline-svg" aria-hidden="true">
                  <path d="M2 10 Q55 2 108 7" fill="none" stroke="#FACC15" stroke-width="4" stroke-linecap="round"/>
                </svg>
              </span>
              For It.
            </h2>
          </div>

          <div class="d-flex align-items-center gap-2">
            <button type="button" class="testimonial-nav-btn testimonial-prev" id="testimonialPrev" aria-label="Previous testimonials">
              <i class="bi bi-arrow-left"></i>
            </button>
            <button type="button" class="testimonial-nav-btn testimonial-next" id="testimonialNext" aria-label="Next testimonials">
              <i class="bi bi-arrow-right"></i>
            </button>
          </div>
        </div>

        <div class="testimonial-slides">
          <!-- Slide 0 -->
          <div class="row row-cols-1 row-cols-md-3 g-4 testimonial-slide is-active" data-slide-panel="0">
            <div class="col">
              <div class="testimonial-card testimonial-accent-blue d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "Digiyog helped us rethink our entire digital presence."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <img src="assets/images/avatar-neha.png" alt="Neha Sharma" class="avatar-circle avatar-ring-blue object-fit-cover">
                  <div>
                    <div class="fw-bold small text-dark">Neha Sharma</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Marketing Head, NIF Global</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="testimonial-card testimonial-accent-mint d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "The team combines creativity with performance better than any agency we've worked with."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <img src="assets/images/avatar-rohit.png" alt="Rohit Mehta" class="avatar-circle avatar-ring-mint object-fit-cover">
                  <div>
                    <div class="fw-bold small text-dark">Rohit Mehta</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Founder, Advaita School</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="testimonial-card testimonial-accent-yellow d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "Their ideas don't just look good—they deliver results."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <img src="assets/images/avatar-priya.png" alt="Dr. Priya Singh" class="avatar-circle avatar-ring-yellow object-fit-cover">
                  <div>
                    <div class="fw-bold small text-dark">Dr. Priya Singh</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Founder, Dr. Annu Aesthetics</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 1 -->
          <div class="row row-cols-1 row-cols-md-3 g-4 testimonial-slide d-none" data-slide-panel="1">
            <div class="col">
              <div class="testimonial-card testimonial-accent-blue d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "Our cost per lead dropped by 60% within the first two months of working with Digiyog."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <span class="avatar-initials avatar-ring-blue bg-primary bg-opacity-10 text-primary">VK</span>
                  <div>
                    <div class="fw-bold small text-dark">Vandana Kapoor</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Founder, Nutrihut</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="testimonial-card testimonial-accent-mint d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "From brand storytelling to high-converting campaigns, they delivered on every metric."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <span class="avatar-initials avatar-ring-mint bg-success bg-opacity-10 text-success">AM</span>
                  <div>
                    <div class="fw-bold small text-dark">Arjun Malhotra</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Director, WWOOD by Alakha</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="testimonial-card testimonial-accent-yellow d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "We saw 150+ admissions in a single season thanks to their targeted digital funnel."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <span class="avatar-initials avatar-ring-yellow bg-warning bg-opacity-25 text-warning-emphasis">MN</span>
                  <div>
                    <div class="fw-bold small text-dark">Meera Nair</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Admissions Lead, Shri Ram School</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="row row-cols-1 row-cols-md-3 g-4 testimonial-slide d-none" data-slide-panel="2">
            <div class="col">
              <div class="testimonial-card testimonial-accent-blue d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "Their web and SEO team rebuilt our site for speed and doubled our organic traffic."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <span class="avatar-initials avatar-ring-blue bg-primary bg-opacity-10 text-primary">KV</span>
                  <div>
                    <div class="fw-bold small text-dark">Karan Verma</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Co-Founder, UrbanCraft Living</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="testimonial-card testimonial-accent-mint d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "Fast communication, clear reporting, and creative that actually converts."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <span class="avatar-initials avatar-ring-mint bg-success bg-opacity-10 text-success">AJ</span>
                  <div>
                    <div class="fw-bold small text-dark">Ananya Joshi</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">Brand Manager, Aura Wellness</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class="testimonial-card testimonial-accent-yellow d-flex flex-column justify-content-between">
                <span class="testimonial-watermark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                <div>
                  <div class="quote-badge"><i class="bi bi-quote"></i></div>
                  <p class="text-dark mb-4" style="font-size: 0.92rem; line-height: 1.55;">
                    "A rare agency that treats your growth targets like their own."
                  </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <span class="avatar-initials avatar-ring-yellow bg-warning bg-opacity-25 text-warning-emphasis">SR</span>
                  <div>
                    <div class="fw-bold small text-dark">Siddharth Rao</div>
                    <div class="text-muted mb-1" style="font-size: 0.74rem;">CEO, FinBridge Advisors</div>
                    <div class="text-warning small">
                      <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="dot-nav text-center mt-4" aria-label="Testimonial slides">
          <span class="active" data-slide="0"></span>
          <span data-slide="1"></span>
          <span data-slide="2"></span>
        </div>
      </div>
    </section>

    <!-- 10. Insights & Ideas Section -->
    <section id="insights" class="py-4 bg-light">
      <div class="container reveal">
        <div class="row align-items-start g-4">
          <div class="col-lg-4">
            <span class="eyebrow">Insights &amp; Ideas</span>
            <h2 class="fw-bold mb-3">What's Working In Digital Right Now?</h2>
            <p class="text-muted small mb-3">
              Stay updated with marketing insights, growth strategies, industry trends, and practical tips to help your brand stay ahead.
            </p>
            <p class="fw-semibold small text-dark mb-4">
              Because the digital world doesn't slow down—and neither should your business.
            </p>
            <button type="button" class="btn btn-pill btn-dy-blue" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Full-Funnel Growth">
              Explore Articles <i class="bi bi-chevron-right small"></i>
            </button>
          </div>

          <div class="col-lg-8">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
              <div class="col">
                <article class="insight-card d-flex flex-column justify-content-between">
                  <div>
                    <img src="assets/images/insight-meta.png" alt="Meta Ads Analytics" class="insight-thumb">
                    <div class="p-3">
                      <span class="tag-yellow mb-2">Performance Marketing</span>
                      <h3 class="h6 fw-bold mb-0">How to Generate High-Quality Leads with Meta Ads</h3>
                    </div>
                  </div>
                  <div class="px-3 pb-3 d-flex align-items-center justify-content-between text-muted small">
                    <span><i class="bi bi-calendar3 me-1"></i> May 28, 2025</span>
                    <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Performance Marketing" aria-label="Read article"><i class="bi bi-arrow-up-right small"></i></a>
                  </div>
                </article>
              </div>

              <div class="col">
                <article class="insight-card d-flex flex-column justify-content-between">
                  <div>
                    <img src="assets/images/insight-seo.png" alt="Local SEO Strategy" class="insight-thumb">
                    <div class="p-3">
                      <span class="tag-yellow mb-2">SEO</span>
                      <h3 class="h6 fw-bold mb-0">Local SEO: The Growth Engine for Business in 2025</h3>
                    </div>
                  </div>
                  <div class="px-3 pb-3 d-flex align-items-center justify-content-between text-muted small">
                    <span><i class="bi bi-calendar3 me-1"></i> May 25, 2025</span>
                    <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="SEO Optimization" aria-label="Read article"><i class="bi bi-arrow-up-right small"></i></a>
                  </div>
                </article>
              </div>

              <div class="col">
                <article class="insight-card d-flex flex-column justify-content-between">
                  <div>
                    <img src="assets/images/insight-video.png" alt="Video Production Studio" class="insight-thumb">
                    <div class="p-3">
                      <span class="tag-yellow mb-2">Video Marketing</span>
                      <h3 class="h6 fw-bold mb-0">Why Video Content Gets More Leads and Engagement</h3>
                    </div>
                  </div>
                  <div class="px-3 pb-3 d-flex align-items-center justify-content-between text-muted small">
                    <span><i class="bi bi-calendar3 me-1"></i> May 20, 2025</span>
                    <a href="#footer" class="card-arrow-btn" data-bs-toggle="modal" data-bs-target="#proposalModal" data-service="Video Production" aria-label="Read article"><i class="bi bi-arrow-up-right small"></i></a>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php
$pageTitle = 'Drivrr Group — Irish Software for Transport, Trades & Business';
$pageDescription = 'Drivrr Group is an Irish software group building practical, self-serve platforms for driver recruitment, fleet compliance, workshops, trades, invoicing, and hospitality.';
$canonicalPath = '/';
$includeOrgSchema = true;

$products = [
  [
    'name' => 'Drivrr.ie',
    'url' => 'https://drivrr.ie',
    'logo' => '/assets/logos/drivrr-ie.png',
    'sector' => 'transport',
    'sector_label' => 'Driver Recruitment',
    'description' => "Ireland's dedicated HGV, bus & commercial driver job board connecting transport employers with qualified drivers.",
    'cta' => 'Visit drivrr.ie',
    'badge' => null,
  ],
  [
    'name' => 'Drivrr.eu',
    'url' => 'https://drivrr.eu',
    'logo' => '/assets/logos/drivrr-eu.png',
    'sector' => 'transport',
    'sector_label' => 'European Recruitment',
    'description' => 'European commercial driving jobs across the EU for hauliers, logistics operators, and professional drivers.',
    'cta' => 'Visit drivrr.eu',
    'badge' => null,
  ],
  [
    'name' => 'TransportManager.ie',
    'url' => 'https://transportmanager.ie',
    'logo' => '/assets/logos/transportmanager.png',
    'sector' => 'transport',
    'sector_label' => 'Fleet Compliance',
    'description' => 'Fleet compliance, maintenance & transport management software built for Irish and EU haulage and coach operators.',
    'cta' => 'Visit transportmanager.ie',
    'badge' => null,
  ],
  [
    'name' => 'Walkaround.ie',
    'url' => 'https://walkaround.ie',
    'logo' => '/assets/logos/walkaround.png',
    'sector' => 'transport',
    'sector_label' => 'Daily Vehicle Checks',
    'description' => 'Digital daily vehicle walkaround checks & defect reporting for drivers, mechanics, and fleet managers.',
    'cta' => 'Visit walkaround.ie',
    'badge' => null,
  ],
  [
    'name' => 'ServiceManager.ie',
    'url' => 'https://servicemanager.ie',
    'logo' => '/assets/logos/servicemanager.png',
    'sector' => 'transport',
    'sector_label' => 'Garage & Workshop',
    'description' => 'Irish garage & workshop management software — drag-and-drop bay calendar, online bookings, Red/Amber/Green eVHC with photos, Customer Portal, owner profit & tech productivity dashboard, and Irish VAT invoicing (13.5% / 23% / 0%).',
    'cta' => 'Visit servicemanager.ie',
    'badge' => null,
  ],
  [
    'name' => 'VATInvoicing.com',
    'url' => 'https://vatinvoicing.com',
    'logo' => '/assets/logos/vatinvoicing.png',
    'sector' => 'business',
    'sector_label' => 'Invoicing & Billing',
    'description' => 'Simple invoicing & billing software for Irish & EU businesses with clean VAT-ready PDFs and fast setup.',
    'cta' => 'Visit vatinvoicing.com',
    'badge' => null,
  ],
  [
    'name' => 'OfficeManager.ie',
    'url' => 'https://officemanager.ie',
    'logo' => '/assets/logos/officemanager.png',
    'sector' => 'business',
    'sector_label' => 'Trade Operations',
    'description' => 'Operations & office management for trade and service teams covering customers, quotes, jobs, and day-to-day admin.',
    'cta' => 'Visit officemanager.ie',
    'badge' => null,
  ],
  [
    'name' => 'JobSheet.ie',
    'url' => 'https://jobsheet.ie',
    'logo' => '/assets/logos/jobsheet.png',
    'sector' => 'business',
    'sector_label' => 'Field Service',
    'description' => 'Digital job sheets, scheduling & field proof of work with photos, signatures, and instant PDF sign-off.',
    'cta' => 'Visit jobsheet.ie',
    'badge' => null,
  ],
  [
    'name' => 'OrderOnline.ie',
    'url' => 'https://orderonline.ie',
    'logo' => '/assets/logos/orderonline.png',
    'sector' => 'hospitality',
    'sector_label' => 'Hospitality',
    'description' => 'Commission-free online ordering for Irish hospitality, helping takeaways, cafes, and restaurants keep every order direct.',
    'cta' => 'Visit orderonline.ie',
    'badge' => 'Launching Soon',
  ],
  [
    'name' => 'Squadrr',
    'url' => 'https://squadrr.com',
    'logo' => '/assets/logos/squadrr.png',
    'sector' => 'sports',
    'sector_label' => 'Sports Tech',
    'description' => 'League and club sports platform with automated fixtures, conflict-free referee assigning, split digital match cards, and direct-to-club payouts.',
    'cta' => 'Visit squadrr.com',
    'badge' => null,
  ],
];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<main>
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <div class="hero-eyebrow">
          <span class="eyebrow-dot" aria-hidden="true"></span>
          <span>Irish Software Group &middot; Serving Ireland &amp; Europe</span>
        </div>
        <h1>Practical software built for <span class="accent">real-world operators</span>.</h1>
        <p class="hero-lead">
          Drivrr Group builds focused, self-serve digital platforms for transport fleets, commercial driver recruitment, workshops, trade teams, invoicing, and hospitality — designed in Ireland with straightforward pricing and zero bloat.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="#products">Explore Our Products</a>
          <a class="btn btn-secondary-dark" href="#contact">Get in Touch</a>
        </div>
      </div>

      <aside class="hero-award-card" aria-label="Industry recognition">
        <div class="award-label">Award-Winning Technology</div>
        <div class="award-logo-box">
          <img src="/assets/logos/ilt-awards.png" alt="The Irish Logistics &amp; Transport Awards" width="210" height="68">
        </div>
        <h2>Irish Logistics &amp; Transport Awards 2026</h2>
        <p>Winner — <strong>Best Use of Technology</strong>, recognising practical software innovation across the Irish transport sector.</p>
        <div class="hero-stats">
          <div class="stat-item">
            <strong>10</strong>
            <span>Focused Products</span>
          </div>
          <div class="stat-item">
            <strong>IE &amp; EU</strong>
            <span>Markets Served</span>
          </div>
          <div class="stat-item">
            <strong>100%</strong>
            <span>Self-Serve Online</span>
          </div>
        </div>
      </aside>
    </div>
  </section>

  <section id="products" class="section section-slate">
    <div class="container">
      <div class="section-header">
        <span class="section-kicker">Our Portfolio</span>
        <h2>Ten focused platforms under one Irish group</h2>
        <p>Each product solves one operational job cleanly — from hiring HGV drivers and logging daily vehicle walkarounds to running workshops, trade job sheets, VAT invoicing, commission-free hospitality ordering, and grassroots league and club sport.</p>
      </div>

      <div class="filter-bar" role="group" aria-label="Filter products by sector">
        <button type="button" class="filter-pill is-active" data-filter="all" aria-pressed="true">All Products (10)</button>
        <button type="button" class="filter-pill" data-filter="transport" aria-pressed="false">Transport, Fleet &amp; Workshop (5)</button>
        <button type="button" class="filter-pill" data-filter="business" aria-pressed="false">Trades &amp; Invoicing (3)</button>
        <button type="button" class="filter-pill" data-filter="hospitality" aria-pressed="false">Hospitality (1)</button>
        <button type="button" class="filter-pill" data-filter="sports" aria-pressed="false">Sports (1)</button>
      </div>

      <div class="product-grid">
        <?php foreach ($products as $p): ?>
        <article class="product-card" data-sector="<?php echo htmlspecialchars($p['sector'], ENT_QUOTES, 'UTF-8'); ?>">
          <div class="product-card-top">
            <span class="sector-tag"><?php echo htmlspecialchars($p['sector_label'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php if (!empty($p['badge'])): ?>
              <span class="status-badge"><?php echo htmlspecialchars($p['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
          </div>

          <a href="<?php echo htmlspecialchars($p['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="logo-stage" aria-label="<?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?>">
            <img src="<?php echo htmlspecialchars($p['logo'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?> official logo" loading="lazy">
          </a>

          <h3><?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
          <p><?php echo htmlspecialchars($p['description'], ENT_QUOTES, 'UTF-8'); ?></p>

          <a class="product-link" href="<?php echo htmlspecialchars($p['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
            <span><?php echo htmlspecialchars($p['cta'], ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="arrow" aria-hidden="true">&rarr;</span>
          </a>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="about" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-kicker">About Drivrr Group</span>
        <h2>Built in Ireland for businesses that keep the country moving</h2>
        <p>Founded by Ken Moloney, Drivrr Group builds fast, dependable web and mobile tools for transport managers, garage owners, trade contractors, and hospitality operators who want software that simply works from day one.</p>
      </div>

      <div class="pillars-grid">
        <div class="pillar-card">
          <div class="pillar-accent" aria-hidden="true"></div>
          <h3>Purpose-Built, Never Bloated</h3>
          <p>Every platform focuses on the exact workflows teams use every day — compliance checks, job cards, driver hiring, invoicing, and direct orders — without enterprise complexity.</p>
        </div>
        <div class="pillar-card">
          <div class="pillar-accent copper" aria-hidden="true"></div>
          <h3>Transparent &amp; Self-Serve</h3>
          <p>Sign up online in minutes with clear, straightforward pricing. No lengthy onboarding hoops, no hidden commissions, and no unnecessary sales friction.</p>
        </div>
        <div class="pillar-card">
          <div class="pillar-accent" aria-hidden="true"></div>
          <h3>Irish &amp; European Standards</h3>
          <p>Engineered around Irish and EU compliance, VAT rules, GDPR privacy principles, and real-world transport and trade requirements.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="books" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-kicker">Drivrr Group Books</span>
        <h2>Practical transport log books and Miles Transport Adventures</h2>
        <p>Printed record books for drivers, fleets and transport managers, plus children's stories that bring the world of transport to life.</p>
      </div>
      <h3 class="books-group-title">Transport &amp; Fleet Books</h3>
      <div class="book-grid">
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHYD6R47" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HHYD6R47.jpg" alt="Transport Manager Compliance Planner cover" loading="lazy"></div>
            <h4>Transport Manager Compliance Planner</h4>
            <p>Fleet, driver, maintenance &amp; compliance record for transport operators.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHY8WXRM" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HHY8WXRM.jpg" alt="HGV Daily Walkaround Check Book cover" loading="lazy"></div>
            <h4>HGV Daily Walkaround Check Book</h4>
            <p>Driver vehicle inspection &amp; defect record for rigid and articulated HGVs.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HJ8PQW59" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HJ8PQW59.jpg" alt="PSV Daily Walkaround Check Book cover" loading="lazy"></div>
            <h4>PSV Daily Walkaround Check Book</h4>
            <p>Vehicle inspection &amp; defect record for bus and coach drivers.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HJXRY98Y" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HJXRY98Y.jpg" alt="Van Daily Walkaround Check Book cover" loading="lazy"></div>
            <h4>Van Daily Walkaround Check Book</h4>
            <p>Inspection &amp; defect record for vans and light commercial vehicles.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HSLX41N9" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HSLX41N9.jpg" alt="Lift Truck Pre-Use Check &amp; Defect Record cover" loading="lazy"></div>
            <h4>Lift Truck Pre-Use Check &amp; Defect Record</h4>
            <p>Weekly inspection sheets for forklift operators and supervisors.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHS49YZQ" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HHS49YZQ.jpg" alt="Professional Driver Daily Log Book cover" loading="lazy"></div>
            <h4>Professional Driver Daily Log Book</h4>
            <p>Daily driving, duty, break, mileage &amp; work record.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHYHLVQ5" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HHYHLVQ5.jpg" alt="Delivery &amp; Collection Log Book cover" loading="lazy"></div>
            <h4>Delivery &amp; Collection Log Book</h4>
            <p>Delivery, collection, mileage &amp; job record for professional drivers.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHYC35FP" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HHYC35FP.jpg" alt="Driver Expense &amp; Mileage Log Book cover" loading="lazy"></div>
            <h4>Driver Expense &amp; Mileage Log Book</h4>
            <p>Mileage, fuel, tolls, parking &amp; work expense record.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHYF67MK" target="_blank" rel="noopener">
            <div class="book-cover t"><img src="/assets/books/B0HHYF67MK.jpg" alt="Driver Training &amp; CPC Record Book cover" loading="lazy"></div>
            <h4>Driver Training &amp; CPC Record Book</h4>
            <p>Training, qualifications, licence &amp; certificate record.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
      </div>
      <h3 class="books-group-title">Miles Transport Adventures — Children's Series</h3>
      <div class="book-grid">
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HHX7B778" target="_blank" rel="noopener">
            <div class="book-cover m"><img src="/assets/books/B0HHX7B778.jpg" alt="Miles and the Big Delivery cover" loading="lazy"></div>
            <h4>Miles and the Big Delivery</h4>
            <p>A transport adventure for little drivers.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HKHVQTVD" target="_blank" rel="noopener">
            <div class="book-cover m"><img src="/assets/books/B0HKHVQTVD.jpg" alt="Miles and the Missing Parcel cover" loading="lazy"></div>
            <h4>Miles and the Missing Parcel</h4>
            <p>A transport adventure for little drivers.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HMFV74GK" target="_blank" rel="noopener">
            <div class="book-cover m"><img src="/assets/books/B0HMFV74GK.jpg" alt="Miles and the Stormy Delivery cover" loading="lazy"></div>
            <h4>Miles and the Stormy Delivery</h4>
            <p>A story about teamwork, safety and making a difference.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HL4T8VBL" target="_blank" rel="noopener">
            <div class="book-cover m"><img src="/assets/books/B0HL4T8VBL.jpg" alt="Miles and the Midnight Mystery cover" loading="lazy"></div>
            <h4>Miles and the Midnight Mystery</h4>
            <p>A story about curiosity, kindness and teamwork.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
          <a class="book-card" href="https://www.amazon.co.uk/dp/B0HL8RKDCS" target="_blank" rel="noopener">
            <div class="book-cover m"><img src="/assets/books/B0HL8RKDCS.jpg" alt="Miles and the Great Island Journey cover" loading="lazy"></div>
            <h4>Miles and the Great Island Journey</h4>
            <p>A story about courage, friendship and new journeys.</p>
            <span class="book-link">View on Amazon &rarr;</span>
          </a>
      </div>
      <p class="books-all" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;"><a class="btn btn-outline" href="https://www.amazon.co.uk/s?k=%22Drivrr+Group%22&amp;i=stripbooks" target="_blank" rel="noopener">Browse all Drivrr Group books on Amazon</a><a class="btn btn-outline" href="https://www.youtube.com/@MilesTransportAdventures" target="_blank" rel="noopener">Watch Miles on YouTube &rarr;</a></p>
    </div>
  </section>

  <section id="recognition" class="section section-slate">
    <div class="container">
      <div class="recognition-panel">
        <div class="recognition-badge">
          <img src="/assets/logos/ilt-awards.png" alt="Irish Logistics &amp; Transport Awards 2026 Official Logo" width="234" height="76" loading="lazy">
        </div>
        <div class="recognition-copy">
          <span class="section-kicker">Industry Recognition</span>
          <h2>Irish Logistics &amp; Transport Awards 2026 — Best Use of Technology Winner</h2>
          <p>Recognised at the 2026 Irish Logistics &amp; Transport Awards for delivering practical, accessible digital technology that helps Irish transport operators recruit drivers, stay compliant, and reduce daily paperwork.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="section">
    <div class="container">
      <div class="contact-panel">
        <div class="contact-copy">
          <span class="section-kicker">Contact Drivrr Group</span>
          <h2>Questions, partnerships, or press enquiries?</h2>
          <p>Reach the Drivrr Group team directly by email. For product sign-ups and support, you can also go straight to any of our platforms above.</p>
        </div>
        <div class="contact-actions">
          <a class="btn btn-dark" href="mailto:hello@drivrr.ie">Email hello@drivrr.ie</a>
          <button type="button" class="btn btn-outline" data-copy-email="hello@drivrr.ie">Copy Email</button>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

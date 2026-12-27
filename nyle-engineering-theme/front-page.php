<?php
get_header();

$courses = get_posts(['post_type' => 'nyle_course', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'ASC']);
$internships = get_posts(['post_type' => 'nyle_internship', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'ASC']);
$employees = get_posts(['post_type' => 'nyle_employee', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'ASC']);
$jobs = get_posts(['post_type' => 'nyle_job', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'ASC']);

$logo_url = get_template_directory_uri() . '/assets/images/nyle-logo.jpg';
?>
<main id="top">
<div class="hero"><div class="wrap">
  <div class="hero-copy">
    <p class="eyebrow hero-anim" style="--delay:40ms"><span class="eyebrow-dot" aria-hidden="true"></span>Industrial Training &bull; EPC Internships &bull; Engineering Services</p>
    <h1 class="hero-anim" style="--delay:110ms">Plant Engineering Training in Piping, Civil &amp; Structural, Electrical &amp; Instrumentation Design</h1>
    <p class="hero-lead hero-anim" style="--delay:180ms">Job-ready industrial engineering training, live project internships, and career pathways from Nyle Engineering Solutions — covering Piping (SP3D, AVEVA E3D &amp; Plant 3D), Civil &amp; Structural design, Electrical systems, and Instrumentation &amp; P&amp;ID workflows.</p>
    <div class="cta hero-anim" style="--delay:250ms">
      <a class="btn" href="#courses">Explore courses <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
      <a class="btn ghost" href="#internships">Apply for internship</a>
    </div>
    <div class="badges hero-anim" style="--delay:320ms">
      <span>Piping (SP3D &amp; E3D)</span>
      <span>Civil &amp; Structural</span>
      <span>Electrical &amp; Instrumentation</span>
      <span>Live Internships</span>
    </div>
  </div>

  <div class="card hero-card-anim" id="enquire">
    <h2 id="formHeading">Get course or training details</h2>
    <p class="sub">Submit your mobile number and details — our admin receives an instant alert and contacts you shortly.</p>

    <div class="type-tabs" role="tablist" aria-label="Enquiry type">
      <button type="button" class="type-tab active" data-type="course">Course</button>
      <button type="button" class="type-tab" data-type="internship">Internship</button>
      <button type="button" class="type-tab" data-type="career">Job / Career</button>
    </div>

    <form id="enquiryForm" novalidate>
      <input type="hidden" id="enquiryType" value="course">
      <label for="fName">Full Name</label>
      <input id="fName" name="name" required autocomplete="name" placeholder="Enter your full name">

      <label for="fMobile">Mobile Number</label>
      <input id="fMobile" name="mobile" type="tel" required autocomplete="tel" placeholder="+91 98XXXXXXXX">

      <label for="fEmail">Email Address</label>
      <input id="fEmail" name="email" type="email" autocomplete="email" placeholder="you@example.com">

      <label for="fProgram" id="programLabel">Course / Training Program</label>
      <select id="fProgram" name="program_or_role">
        <?php foreach ($courses as $c) : ?>
          <option value="<?php echo esc_attr($c->post_title); ?>"><?php echo esc_html($c->post_title); ?></option>
        <?php endforeach; ?>
        <option value="Other / General">Other / General</option>
      </select>

      <label for="fMessage">Message (Optional)</label>
      <textarea id="fMessage" name="message" placeholder="Preferred batch timing, college/experience, or questions"></textarea>

      <button class="btn submit" type="submit" id="submitBtn">Send enquiry</button>
      <p id="formMsg" role="status" aria-live="polite"></p>
    </form>
  </div>
</div></div>

<div class="facts"><div class="wrap">
  <div class="fact-tile tone-crimson" data-reveal style="--stagger:0">
    <em class="fact-num" data-count="4" data-suffix="">4</em>
    <strong>Core Engineering Disciplines</strong>
    <span>Piping (SP3D &amp; E3D), Civil &amp; Structural, Electrical &amp; Instrumentation</span>
  </div>
  <div class="fact-tile tone-ice" data-reveal style="--stagger:1">
    <em class="fact-num" data-count="8" data-suffix="">8</em>
    <strong>Structured Plant Modules</strong>
    <span>From P&amp;ID interpretation to 3D clash review &amp; isometrics</span>
  </div>
  <div class="fact-tile tone-blush" data-reveal style="--stagger:2">
    <em class="fact-num" data-count="<?php echo esc_attr(max(6, count($courses))); ?>" data-suffix="+"><?php echo esc_html(max(6, count($courses))); ?>+</em>
    <strong>Job-Ready Programs</strong>
    <span>Classroom &amp; live online batches built around EPC standards</span>
  </div>
  <div class="fact-tile tone-navy" data-reveal style="--stagger:3">
    <em class="fact-num" data-count="100" data-suffix="%">100%</em>
    <strong>Live Project &amp; EPC Focus</strong>
    <span>Hands-on internships, portfolio reviews &amp; engineering services</span>
  </div>
</div></div>

<section id="courses"><div class="wrap">
  <div class="section-head" data-reveal>
    <div>
      <span class="section-kicker">Industrial Training</span>
      <h2 class="t">Plant engineering training courses</h2>
      <p class="lead">Search or browse courses in piping designing, electrical designing, instrumentation designing, and civil &amp; structural design — including SP3D training, AVEVA E3D training, AutoCAD Plant 3D training, P&amp;ID training, Tekla training, and STAAD.Pro training.</p>
    </div>
    <div class="search-box">
      <input id="catalogSearch" type="search" placeholder="Search SP3D, E3D, piping, civil, electrical..." aria-label="Search courses and programs">
    </div>
  </div>
  <div id="coursesGrid" class="cards-grid">
    <?php foreach ($courses as $idx => $c) :
      $cat = get_post_meta($c->ID, '_nyle_category', true) ?: 'Engineering';
      $dur = get_post_meta($c->ID, '_nyle_duration', true) ?: '6 Weeks';
      $mode = get_post_meta($c->ID, '_nyle_mode', true) ?: 'Classroom & Live Online';
      $lvl = get_post_meta($c->ID, '_nyle_level', true) ?: 'All Levels';
    ?>
      <article class="program-card" data-reveal style="--stagger:<?php echo esc_attr($idx % 4); ?>">
        <div>
          <div class="meta">
            <span class="tag accent"><?php echo esc_html($cat); ?></span>
            <span class="tag"><?php echo esc_html($dur); ?></span>
            <span class="tag"><?php echo esc_html($mode); ?></span>
          </div>
          <h3><a href="<?php echo esc_url(get_permalink($c)); ?>"><?php echo esc_html($c->post_title); ?></a></h3>
          <p><?php echo esc_html(nyle_summary($c)); ?></p>
        </div>
        <div class="program-actions">
          <span>Level: <?php echo esc_html($lvl); ?></span>
          <a class="btn sm" href="#enquire" data-prefill-type="course" data-prefill-program="<?php echo esc_attr($c->post_title); ?>">Enquire</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="alt" id="about"><div class="wrap two">
  <div data-reveal>
    <div class="about-brand">
      <img src="<?php echo esc_url($logo_url); ?>" alt="Nyle Engineering Solutions logo" width="110" height="74" loading="lazy">
      <div><strong>Nyle Engineering Solutions</strong><br><small style="color:var(--muted)">Training &bull; Internships &bull; Engineering Services</small></div>
    </div>
    <span class="section-kicker">Multidisciplinary Approach</span>
    <h2 class="t">Multi-discipline industrial engineering training</h2>
    <p><strong>Nyle Engineering Solutions</strong> trains mechanical, civil, electrical, instrumentation, and chemical engineers on real-world EPC plant engineering workflows — uniting all core project disciplines in one integrated curriculum.</p>
    <p>In <strong>piping designing</strong>, trainees learn equipment layout, pipeline routing, ASME codes, SP3D, AVEVA E3D, and AutoCAD Plant 3D. Under <strong>Civil &amp; Structural</strong>, you master steel pipe racks, equipment foundations, platforms, and structural coordination. Civil &amp; structural training also includes Tekla and STAAD.Pro.</p>
    <p>In <strong>electrical designing</strong> and <strong>instrumentation designing</strong>, you cover P&amp;IDs, instrument hook-ups, control loops, cable tray routing, earthing layouts, and deliverables used across oil &amp; gas, power, and process industries.</p>
  </div>
  <div class="plant" aria-hidden="true" data-reveal style="--stagger:1">
    <svg viewBox="0 0 480 300" xmlns="http://www.w3.org/2000/svg">
      <rect x="0" y="0" width="480" height="300" fill="#10141c"/>
      <g fill="none" stroke="#3a4152" stroke-width="1"><path d="M0 250H480M0 200H480M0 150H480M0 100H480M0 50H480"/><path d="M60 0V300M140 0V300M220 0V300M300 0V300M380 0V300M460 0V300"/></g>
      <rect x="40" y="110" width="80" height="140" rx="12" fill="#1f2635" stroke="#e5384f" stroke-width="3"/>
      <rect x="360" y="140" width="80" height="110" rx="10" fill="#1f2635" stroke="#e5384f" stroke-width="3"/>
      <path d="M120 140H240V80H360" fill="none" stroke="#475569" stroke-width="6" stroke-linejoin="round"/>
      <path class="pipe-flow" d="M120 140H240V80H360" fill="none" stroke="#f2f4f8" stroke-width="4" stroke-linejoin="round"/>
      <path d="M200 250V180H300V250" fill="none" stroke="#a9b0bf" stroke-width="5"/>
      <circle class="node-pulse" cx="240" cy="110" r="7" fill="#e5384f"/><circle class="node-pulse" cx="300" cy="80" r="7" fill="#e5384f" style="animation-delay:0.9s"/>
      <path d="M180 250H320" stroke="#a9b0bf" stroke-width="5"/>
    </svg>
  </div>
</div></section>

<div class="tools-strip" aria-label="Industrial software, codes and deliverables">
  <div class="wrap tools-head" data-reveal>
    <span class="section-kicker">Industry Stack &amp; Standards</span>
    <p class="tools-sub">Tools, international codes, and EPC deliverables taught across training &amp; applied in project services</p>
  </div>
  <div class="tools-marquee">
    <div class="tools-track">
      <div class="tools-group">
        <span class="tool-chip"><b>SP3D</b> SmartPlant 3D</span>
        <span class="tool-chip"><b>AVEVA E3D</b> Everything3D</span>
        <span class="tool-chip"><b>Plant 3D</b> AutoCAD Piping</span>
        <span class="tool-chip"><b>AutoCAD P&amp;ID</b> Intelligent Diagrams</span>
        <span class="tool-chip"><b>ASME B31.3</b> Process Piping</span>
        <span class="tool-chip"><b>ASME B31.4 / B31.8</b> Pipelines</span>
        <span class="tool-chip"><b>Tekla</b> Structural Modelling</span>
        <span class="tool-chip"><b>STAAD.Pro</b> Structural Analysis</span>
        <span class="tool-chip"><b>Pipe Racks</b> Steel &amp; Foundations</span>
        <span class="tool-chip"><b>E&amp;I</b> Cable Trays &amp; Loops</span>
        <span class="tool-chip"><b>MTO &amp; BOM</b> Isometrics &amp; GA</span>
      </div>
      <div class="tools-group" aria-hidden="true">
        <span class="tool-chip"><b>SP3D</b> SmartPlant 3D</span>
        <span class="tool-chip"><b>AVEVA E3D</b> Everything3D</span>
        <span class="tool-chip"><b>Plant 3D</b> AutoCAD Piping</span>
        <span class="tool-chip"><b>AutoCAD P&amp;ID</b> Intelligent Diagrams</span>
        <span class="tool-chip"><b>ASME B31.3</b> Process Piping</span>
        <span class="tool-chip"><b>ASME B31.4 / B31.8</b> Pipelines</span>
        <span class="tool-chip"><b>Tekla</b> Structural Modelling</span>
        <span class="tool-chip"><b>STAAD.Pro</b> Structural Analysis</span>
        <span class="tool-chip"><b>Pipe Racks</b> Steel &amp; Foundations</span>
        <span class="tool-chip"><b>E&amp;I</b> Cable Trays &amp; Loops</span>
        <span class="tool-chip"><b>MTO &amp; BOM</b> Isometrics &amp; GA</span>
      </div>
    </div>
  </div>
</div>

<section id="curriculum"><div class="wrap">
  <div data-reveal>
    <span class="section-kicker">Hands-On Syllabus</span>
    <h2 class="t">Core training modules: SP3D, E3D &amp; multi-discipline syllabus</h2>
    <p class="lead">Structured hands-on modules across Piping, Civil &amp; Structural, Electrical &amp; Instrumentation, and 3D plant modelling (SP3D &amp; AVEVA E3D).</p>
  </div>
  <div class="mods" data-reveal style="--stagger:1">
    <details open><summary>Module 1: Industrial plant engineering &amp; multidisciplinary workflows</summary><ul><li>Overview of Piping, Civil &amp; Structural, Electrical, and Instrumentation roles in EPC projects</li><li>Process Flow Diagrams (PFDs), P&amp;IDs, and plot plan interpretation</li><li>Introduction to 3D plant modelling environments (SP3D, AVEVA E3D &amp; AutoCAD Plant 3D)</li></ul></details>
    <details><summary>Module 2: Project environment, specifications &amp; codes</summary><ul><li>Piping specifications, material classes, and ASME B31.3 / B31.4 / B31.8 overview</li><li>Civil &amp; structural grid setup, coordinate systems, and reference data</li><li>Electrical &amp; instrumentation tagging rules and standards</li></ul></details>
    <details><summary>Module 3: Equipment modelling &amp; foundation coordination</summary><ul><li>Industrial equipment placement, nozzles, and maintenance clearance</li><li>Equipment foundations, pedestals, and civil interface checks</li><li>Preparing equipment layout drawings</li></ul></details>
    <details><summary>Module 4: Piping &amp; pipeline design and routing</summary><ul><li>Pipes, fittings, valves, flanges, and inline components</li><li>Process &amp; cross-country pipeline routing and elevation control</li><li>Pump, compressor, and vessel piping arrangement practices</li></ul></details>
    <details><summary>Module 5: Civil &amp; structural modelling (pipe racks &amp; supports)</summary><ul><li>Steel pipe racks, platforms, ladders, and handrails</li><li>Pipe supports, shoe/guide/anchor coordination with structural beams</li><li>Concrete foundations and structural GA deliverables</li></ul></details>
    <details><summary>Module 6: Electrical &amp; instrumentation (E&amp;I) plant integration</summary><ul><li>Cable tray routing, conduit layout, and substation/MCC room coordination</li><li>Instrument placement on pipelines, control loops, and junction boxes</li><li>Single-line diagrams, loop diagrams, and AutoCAD P&amp;ID drafting</li></ul></details>
    <details><summary>Module 7: Clash review, drawings &amp; engineering deliverables</summary><ul><li>Interdisciplinary clash checks across Piping, Civil, Electrical &amp; Instrumentation</li><li>Generating Piping Isometrics, Orthographic GA drawings, and MTOs</li><li>Cable schedules, instrument index, and structural BOM reports</li></ul></details>
    <details><summary>Module 8: Capstone multi-discipline industrial project</summary><ul><li>Developing a complete sample industrial plant model</li><li>Integrating piping, pipe racks, cable trays, and instrumentation</li><li>Final model review and internship portfolio presentation</li></ul></details>
  </div>
</div></section>

<section class="alt" id="internships"><div class="wrap">
  <div data-reveal>
    <span class="section-kicker">Practical Experience</span>
    <h2 class="t">Industrial engineering internships</h2>
    <p class="lead">Gain real project experience across Piping, Civil &amp; Structural, and Electrical &amp; Instrumentation with certificate and mentor evaluation.</p>
  </div>
  <div id="internshipsGrid" class="cards-grid">
    <?php foreach ($internships as $idx => $i) :
      $dept = get_post_meta($i->ID, '_nyle_department', true) ?: 'Engineering';
      $dur = get_post_meta($i->ID, '_nyle_duration', true) ?: '3 Months';
      $mode = get_post_meta($i->ID, '_nyle_mode', true) ?: 'On-site / Hybrid';
      $elig = get_post_meta($i->ID, '_nyle_eligibility', true) ?: 'Engineering students & graduates';
    ?>
      <article class="program-card" data-reveal style="--stagger:<?php echo esc_attr($idx % 3); ?>">
        <div>
          <div class="meta">
            <span class="tag accent"><?php echo esc_html($dept); ?></span>
            <span class="tag"><?php echo esc_html($dur); ?></span>
            <span class="tag"><?php echo esc_html($mode); ?></span>
          </div>
          <h3><a href="<?php echo esc_url(get_permalink($i)); ?>"><?php echo esc_html($i->post_title); ?></a></h3>
          <p><?php echo esc_html(nyle_summary($i)); ?></p>
          <p><strong>Eligibility:</strong> <?php echo esc_html($elig); ?></p>
        </div>
        <div class="program-actions">
          <span>Certificate &amp; Live Project</span>
          <a class="btn sm" href="#enquire" data-prefill-type="internship" data-prefill-program="<?php echo esc_attr($i->post_title); ?>">Apply now</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="team"><div class="wrap">
  <div data-reveal>
    <span class="section-kicker">Mentors &amp; Leads</span>
    <h2 class="t">Our engineering team &amp; trainers</h2>
    <p class="lead">Experienced Piping, Civil &amp; Structural, and Electrical &amp; Instrumentation specialists guiding trainees, interns, and project teams.</p>
  </div>
  <div id="teamGrid" class="grid3">
    <?php foreach ($employees as $idx => $e) :
      $role = get_post_meta($e->ID, '_nyle_role', true) ?: 'Engineering Specialist';
      $dept = get_post_meta($e->ID, '_nyle_department', true) ?: 'Engineering';
      $exp = get_post_meta($e->ID, '_nyle_exp', true) ?: '5+ yrs exp';
    ?>
      <article class="card" data-reveal style="--stagger:<?php echo esc_attr($idx % 3); ?>">
        <div class="meta" style="margin-bottom:10px">
          <span class="tag accent"><?php echo esc_html($dept); ?></span>
          <span class="tag"><?php echo esc_html($exp); ?></span>
        </div>
        <h3><?php echo esc_html($e->post_title); ?></h3>
        <p style="font-weight:600;color:var(--ink);margin-bottom:8px"><?php echo esc_html($role); ?></p>
        <p><?php echo esc_html(nyle_summary($e)); ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="alt" id="careers"><div class="wrap">
  <div data-reveal>
    <span class="section-kicker">Career Outcomes</span>
    <h2 class="t">Careers &amp; job opportunities</h2>
    <p class="lead">Roles our industrial training prepares you for — plus open positions inside Nyle Engineering Solutions.</p>
  </div>
  <div class="roles" data-reveal style="--stagger:1">
    <span>SP3D &amp; E3D Designer</span>
    <span>Piping &amp; Pipeline Engineer</span>
    <span>Civil &amp; Structural Engineer</span>
    <span>Electrical Plant Engineer</span>
    <span>Instrumentation &amp; P&amp;ID Engineer</span>
  </div>
  <div id="jobsGrid" class="cards-grid">
    <?php foreach ($jobs as $idx => $j) :
      $dept = get_post_meta($j->ID, '_nyle_department', true) ?: 'Engineering';
      $jtype = get_post_meta($j->ID, '_nyle_type', true) ?: 'Full-time';
      $exp = get_post_meta($j->ID, '_nyle_exp', true) ?: '0–2 Years';
      $loc = get_post_meta($j->ID, '_nyle_location', true) ?: 'On-site / Hybrid';
    ?>
      <article class="program-card" data-reveal style="--stagger:<?php echo esc_attr($idx % 3); ?>">
        <div>
          <div class="meta">
            <span class="tag accent"><?php echo esc_html($dept); ?></span>
            <span class="tag"><?php echo esc_html($jtype); ?></span>
            <span class="tag"><?php echo esc_html($exp); ?></span>
          </div>
          <h3><a href="<?php echo esc_url(get_permalink($j)); ?>"><?php echo esc_html($j->post_title); ?></a></h3>
          <p><?php echo esc_html(nyle_summary($j)); ?></p>
          <p><strong>Location:</strong> <?php echo esc_html($loc); ?></p>
        </div>
        <div class="program-actions">
          <span>Direct Company Role</span>
          <a class="btn sm" href="#enquire" data-prefill-type="career" data-prefill-program="<?php echo esc_attr($j->post_title); ?>">Apply for role</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="services"><div class="wrap">
  <div class="section-head" data-reveal>
    <div>
      <span class="section-kicker">EPC &amp; CAD Solutions</span>
      <h2 class="t">Engineering services</h2>
      <p class="lead">Alongside industrial training and internships, Nyle Engineering Solutions delivers multi-discipline EPC engineering and CAD drafting services.</p>
    </div>
    <a class="btn sm" href="#enquire" data-prefill-type="course" data-prefill-program="Other / General">Request service quote</a>
  </div>
  <div class="grid4">
    <div class="card" data-reveal style="--stagger:0"><h3>Piping &amp; 3D Plant Modelling</h3><p>3D plant modelling, equipment layout, pipe routing, clash checks, and isometrics using SP3D, AVEVA E3D, and AutoCAD Plant 3D.</p></div>
    <div class="card" data-reveal style="--stagger:1"><h3>Civil &amp; Structural Detailing</h3><p>Steel pipe racks, equipment foundations, industrial platforms, structural GA drawings, and BOM deliverables.</p></div>
    <div class="card" data-reveal style="--stagger:2"><h3>Electrical &amp; Instrumentation</h3><p>Single-line diagrams, cable tray routing, P&amp;ID drafting, loop diagrams, instrument indices, and cable schedules.</p></div>
    <div class="card" data-reveal style="--stagger:3"><h3>As-Built &amp; CAD Documentation</h3><p>P&amp;ID markups, GA &amp; orthographic drawings, MTO preparation, and corporate technical upskilling support.</p></div>
  </div>
</div></section>

<section class="alt" id="faq"><div class="wrap">
  <div data-reveal>
    <span class="section-kicker">Questions &amp; Answers</span>
    <h2 class="t">Frequently asked questions</h2>
  </div>
  <div class="mods" style="margin-top:28px;--stagger:1" data-reveal>
    <details open><summary>What disciplines are covered in Nyle Engineering Solutions training?</summary><p>We provide industrial training across Piping Engineering (including SP3D, AVEVA E3D, and AutoCAD Plant 3D), Civil &amp; Structural Design, Electrical Systems, and Instrumentation &amp; Control (including AutoCAD P&amp;ID).</p></details>
    <details><summary>Do you offer SP3D, E3D, Plant 3D and P&amp;ID training?</summary><p>Yes. Both SP3D (SmartPlant 3D) and AVEVA E3D (Everything3D) are dedicated 8-week courses covering equipment, piping, structural pipe racks, cable trays, and isometric deliverables. AutoCAD Plant 3D and P&amp;ID drafting are taught together in a separate course.</p></details>
    <details><summary>Do you offer Tekla and STAAD.Pro training?</summary><p>Yes. We teach both Tekla and STAAD.Pro as part of our civil &amp; structural training. Send us an enquiry for batch details.</p></details>
    <details><summary>Are courses taught online or in the classroom?</summary><p>Courses run as classroom and live online batches. Each course page lists its duration, mode, and level.</p></details>
    <details><summary>Who can apply for an internship?</summary><p>Engineering students, graduates, and diploma holders can apply. Each internship lists the branches it accepts, its duration, and whether it is on-site or hybrid.</p></details>
  </div>
</div></section>

<div class="band" id="contact"><div class="wrap" data-reveal>
  <div><h2>Ready to start your industrial engineering career or project?</h2><p>Talk to our team about Piping, Civil &amp; Structural, Electrical, Instrumentation training, internships, or services.</p></div>
  <a class="btn" href="#enquire">Enquire now <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
</div></div>
</main>
<?php get_footer(); ?>

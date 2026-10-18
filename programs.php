<?php
$page_key   = 'programs';
$page_title = 'Ministry Programs & Classes';
$page_desc  = 'Marriage enrichment, family support, the Supporting Youths Initiative, DIY special classes, and leadership training for ministers from Healing My-Marriage International in Rivers State, Nigeria.';
$page_path  = 'programs.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'Programs for Marriages, Families &amp; Leaders';
$hero_sub   = 'Transformational tracks and 5 Do-It-Yourself (DIY) special classes rooted in biblical truth and shaped for real life.';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- TRACK 1: MARRIAGE ENRICHMENT -->
<section class="section pt-5" aria-labelledby="enrichmentTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <span class="badge-hmi mb-2">Track 01 &bull; Couples</span>
        <p class="eyebrow">Marriage Enrichment</p>
        <h2 id="enrichmentTitle">Strengthen your marital bond through workshops and resources</h2>
        <p class="lead">Focused on communication, trust and faith &mdash; designed for couples at every stage of their journey together.</p>
        
        <ul class="checklist mt-4">
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Communication and conflict skills:</strong> Learning how to speak with grace, listen deeply, and resolve misunderstandings without contempt.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Trust, forgiveness and rebuilding:</strong> Restoring broken confidence and healing past emotional wounds through biblical forgiveness.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Praying and growing together:</strong> Developing shared spiritual disciplines that anchor the family vertically in Christ.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Teaching resources to take home:</strong> Curated study guides and ministry books you can revisit as a couple.</span></li>
        </ul>
        
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a class="btn btn-hmi-green" href="<?= h(url('counseling.php#request')) ?>"><i class="bi bi-calendar-check me-1"></i> Book Counseling Session</a>
          <a class="btn btn-outline-forest" href="<?= h(url('contact.php?subject=' . rawurlencode('Inquiry: Marriage Enrichment Workshop'))) ?>#message">Inquire for Your Church</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
          <img src="<?= h(asset('img/live/marriage-counselling.jpg')) ?>" alt="Marriage Enrichment Workshop" class="object-fit-cover w-100 h-100" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRACK 2: FAMILY SUPPORT -->
<section class="section section-cream2" aria-labelledby="familySupportTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 order-lg-2 reveal">
        <span class="badge-hmi mb-2">Track 02 &bull; Homes</span>
        <p class="eyebrow">Family Support</p>
        <h2 id="familySupportTitle">Find comfort and guidance for the entire family</h2>
        <p class="lead">Comprehensive programs tailored for the whole household, fostering unity, moral resilience, and spiritual growth.</p>
        
        <ul class="checklist mt-4">
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Guidance for parents and children:</strong> Biblical parenting strategies that foster respect and open communication across generations.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Extended family and in-law dynamics:</strong> Navigating complex relational boundaries while honouring both spouses and families.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Support in seasons of transition:</strong> Practical care during bereavement, relocation, job changes, or health trials.</span></li>
        </ul>
        
        <div class="mt-4">
          <a class="btn btn-hmi-red" href="<?= h(url('counseling.php#request')) ?>"><i class="bi bi-people-fill me-1"></i> Talk to Us About Your Family</a>
        </div>
      </div>
      <div class="col-lg-6 order-lg-1 reveal">
        <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
          <img src="<?= h(asset('img/live/famlead.jpg')) ?>" alt="Family Support and Leadership" class="object-fit-cover w-100 h-100" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRACK 3: SUPPORTING YOUTHS INITIATIVE -->
<section class="section" aria-labelledby="youthTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <span class="badge-hmi mb-2">Track 03 &bull; Next Generation</span>
        <p class="eyebrow">Supporting Youths Initiative</p>
        <h2 id="youthTitle">Building tomorrow's leaders with character and faith</h2>
        <p class="lead">We invest deeply in young people so the next generation enters adulthood with godly foundations, emotional maturity, and clear moral vision.</p>
        
        <ul class="checklist mt-4">
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Pre-marital readiness:</strong> Equipping youth and young adults to understand eligibility, character, and godly courtship.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Mentorship &amp; life skills:</strong> Career encouragement, spiritual accountability, and emotional intelligence.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Preventing family dysfunction:</strong> Breaking cycles of trauma and violence before marriage begins.</span></li>
        </ul>
        
        <div class="mt-4">
          <a class="btn btn-hmi-green" href="<?= h(url('contact.php?subject=' . rawurlencode('Inquiry: Supporting Youths Initiative'))) ?>#message">Partner or Enquire</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
          <img src="<?= h(asset('img/live/jhj.jpg')) ?>" alt="Supporting Youths Initiative" class="object-fit-cover w-100 h-100" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TRACK 4: MINISTERS LEADERSHIP -->
<section class="section section-cream2" aria-labelledby="ministersTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 order-lg-2 reveal">
        <span class="badge-hmi mb-2">Track 04 &bull; Church Leaders</span>
        <p class="eyebrow">Leadership for Ministers</p>
        <h2 id="ministersTitle">Marriage and family leadership for pastors and church workers</h2>
        <p class="lead">Equipping ministers with pastoral counseling skills, conflict mediation frameworks, and strategies to protect their own marital health.</p>
        
        <ul class="checklist mt-4">
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Counseling skills for ministry:</strong> Practical eclecticism and biblical principles for pastoral care teams.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Caring for congregation couples:</strong> How to set up effective marriage committees and family circle classes.</span></li>
          <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Sustaining the minister's own marriage:</strong> Navigating high-stress ministerial burdens without neglecting home.</span></li>
        </ul>
        
        <div class="mt-4">
          <a class="btn btn-hmi-green" href="<?= h(url('contact.php?subject=' . rawurlencode('Ministers Leadership Training Inquiry'))) ?>#message">Invite HMI for Leadership Training</a>
        </div>
      </div>
      <div class="col-lg-6 order-lg-1 reveal">
        <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
          <img src="<?= h(asset('img/live/heart.webp')) ?>" alt="Ministers Leadership Training" class="object-fit-cover w-100 h-100" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5 DO-IT-YOURSELF (DIY) SPECIAL CLASSES -->
<section class="section section-white" aria-labelledby="diySectionTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">5 DIY Special Classes</p>
      <h2 id="diySectionTitle">Do-It-Yourself Specialized Training Classes</h2>
      <p class="lead">Hands-on, biblically sound programs designed for singles, couples, single parents, parents, and community ministers.</p>
    </div>

    <div class="row g-4 justify-content-center">
      
      <!-- CLASS 1 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">Class 01</span>
            <span class="badge bg-forest-subtle text-forest small">For Singles</span>
          </div>
          <h3 class="h5 mb-2 text-forest-900" style="font-family:var(--font-display);">I Want to Marry (IWTM)</h3>
          <p class="small text-muted mb-4 flex-grow-1">
            This class covers the why, how, what, and who of marriage. It helps singles confront fears and uncertainties about eligibility, choosing the right partner, and preparing for family life. Participants will be equipped to make informed decisions about marriage.
          </p>
          <a class="btn btn-sm btn-outline-forest w-100 mt-auto" href="<?= h(url('contact.php?subject=' . rawurlencode('Class Registration: I Want to Marry (IWTM)'))) ?>#message">
            Enroll in IWTM
          </a>
        </div>
      </div>

      <!-- CLASS 2 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">Class 02</span>
            <span class="badge bg-forest-subtle text-forest small">For Married Couples</span>
          </div>
          <h3 class="h5 mb-2 text-forest-900" style="font-family:var(--font-display);">Healing My Marriage</h3>
          <p class="small text-muted mb-4 flex-grow-1">
            Marriage requires nurturing and protection, and there will be times of misunderstanding or crisis. This class offers strategies to manage marital crises, prevent future issues, and foster a healthy relationship. Participants also learn to positively engage with in-laws.
          </p>
          <a class="btn btn-sm btn-outline-forest w-100 mt-auto" href="<?= h(url('counseling.php#request')) ?>">
            Book Counseling / Class
          </a>
        </div>
      </div>

      <!-- CLASS 3 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">Class 03</span>
            <span class="badge bg-forest-subtle text-forest small">Support Track</span>
          </div>
          <h3 class="h5 mb-2 text-forest-900" style="font-family:var(--font-display);">Single But Strong</h3>
          <p class="small text-muted mb-4 flex-grow-1">
            This program provides support to single parents, divorced individuals, and young widows/widowers. It offers guidance on living a purposeful, dignified life and prepares those who wish to remarry with emotional and spiritual readiness.
          </p>
          <a class="btn btn-sm btn-outline-forest w-100 mt-auto" href="<?= h(url('contact.php?subject=' . rawurlencode('Class Registration: Single But Strong'))) ?>#message">
            Enroll in Single But Strong
          </a>
        </div>
      </div>

      <!-- CLASS 4 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">Class 04</span>
            <span class="badge bg-forest-subtle text-forest small">Parenting &amp; Childcare</span>
          </div>
          <h3 class="h5 mb-2 text-forest-900" style="font-family:var(--font-display);">Logics of Parenting</h3>
          <p class="small text-muted mb-4 flex-grow-1">
            This course equips parents and caregivers with biblical parenting skills, helping them raise children with strong moral and spiritual foundations to become productive, God-fearing leaders for kingdom and society.
          </p>
          <a class="btn btn-sm btn-outline-forest w-100 mt-auto" href="<?= h(url('contact.php?subject=' . rawurlencode('Class Registration: Logics of Parenting'))) ?>#message">
            Enroll in Parenting Class
          </a>
        </div>
      </div>

      <!-- CLASS 5 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">Class 05</span>
            <span class="badge bg-forest-subtle text-forest small">For Ministers &amp; Leaders</span>
          </div>
          <h3 class="h5 mb-2 text-forest-900" style="font-family:var(--font-display);">Marriage Leadership</h3>
          <p class="small text-muted mb-4 flex-grow-1">
            This class is tailored to community leaders, marriage committee members, and ministers, helping them develop the skills needed to counsel and lead others in marriage and family matters effectively and non-judgmentally.
          </p>
          <a class="btn btn-sm btn-outline-forest w-100 mt-auto" href="<?= h(url('contact.php?subject=' . rawurlencode('Class Registration: Marriage Leadership'))) ?>#message">
            Enroll in Leadership Class
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CALL TO ACTION BAND -->
<section class="section section-forest text-center cta-band" aria-labelledby="programsCtaTitle">
  <div class="container">
    <p class="eyebrow eyebrow-light justify-content-center">Take the Next Step</p>
    <h2 id="programsCtaTitle" class="text-white">Ready to Strengthen Your Relationship?</h2>
    <p class="mx-auto lead" style="color:#cfe3d9; max-width: 650px;">
      Whether you are single, married, a parent, or in church leadership, our team is ready to walk with you through God’s divine principles.
    </p>
    <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
      <a class="btn btn-hmi-red btn-lg" href="<?= h(url('counseling.php#request')) ?>">Book a Counseling Session</a>
      <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('contact.php')) ?>">Contact Us for Inquiries</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
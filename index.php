<?php
$page_key   = 'home';
$page_title = 'Home';
$page_desc  = 'Biblical marriage counseling, enrichment and family support in Rivers State, Nigeria. Reposition, refix and rekindle your marriage with Healing My-Marriage International.';
$page_path  = 'index.php';
require __DIR__ . '/includes/header.php';

$posts    = array_slice(get_posts(), 0, 5);
$events   = array_slice(get_events(true), 0, 3);
$products = get_products();

// #09a95b
// #01a7d8
// #ec3237
?>

<?php $liveBroadcast = get_current_live(); ?>
<?php if ($liveBroadcast): ?>
  <div class="live-announcement-strip d-flex justify-content-center align-items-center gap-3 flex-wrap">
    <span><span class="live-dot-pulse me-1"></span> <strong>BROADCASTING LIVE NOW:</strong> <?= h($liveBroadcast['title']) ?> (<?= h(livestream_platform_label($liveBroadcast['platform'])) ?>)</span>
    <a href="<?= h(url('live.php')) ?>" class="btn btn-sm btn-light text-danger fw-bold rounded-pill px-3 py-1 shadow-sm">
      <i class="bi bi-play-circle-fill me-1"></i> Watch Live Broadcast
    </a>
  </div>
<?php endif; ?>

<!-- HERO SLIDER SECTION -->
<section class="hero hero-slider p-0" aria-labelledby="heroTitle">
  <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="7500" data-bs-pause="hover">
    <!-- Carousel Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1: Reposition, Refix, Rekindle"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2: Supporting Youths Initiative"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3: Marriage & Family Leadership for Ministers"></button>
    </div>

    <div class="carousel-inner">
      <!-- SLIDE 1: Welcome & Reposition, Refix, Rekindle -->
      <div class="carousel-item active">
        <img class="hero-bg" src="<?= h(asset('img/live/banner1.jpg')) ?>" alt="Couples restoration background" aria-hidden="true">
        <div class="hero-scrim" aria-hidden="true"></div>
        <div class="container position-relative py-5">
          <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7">
              <p class="eyebrow eyebrow-light">Welcome to Healing My-Marriage International</p>
              <h1 id="heroTitle">Reposition. Refix. <em>Rekindle</em> your marriage.</h1>
              <p class="lead mt-3">Discover the power of biblical values in your marriage and family. We walk with couples through every season &mdash; counseling, teaching and a community that prays. Because strong marriages build strong nations.</p>
              <div class="cta-row">
                <a class="btn btn-hmi-red btn-lg" href="<?= h(url('counseling.php#request')) ?>">Get counseled</a>
                <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('about.php')) ?>">Who we are</a>
              </div>
              <p class="hero-note"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i> Every request is handled in confidence.</p>
            </div>
            <div class="col-lg-5 d-none d-md-block text-center">
              <!-- Cycle illustration built from the logo vocabulary -->
              <!-- <svg class="cycle" viewBox="0 0 440 440" role="img" aria-label="A ring of three steps, Reposition, Refix and Rekindle, around the ministry logo">
                <defs>
                  <path id="arcA" d="M246 72.3 A150 150 0 0 1 361 271.3"/>
                  <path id="arcB" d="M105.1 316.4 A150 150 0 0 0 334.9 316.4"/>
                  <path id="arcC" d="M79 271.3 A150 150 0 0 1 194 72.3"/>
                  <clipPath id="coreLogoClip">
                    <circle cx="220" cy="220" r="78"/>
                  </clipPath>
                  <filter id="coreShadow" x="-20%" y="-20%" width="140%" height="140%">
                    <feDropShadow dx="0" dy="5" stdDeviation="7" flood-color="rgba(0,0,0,0.3)"/>
                  </filter>
                </defs>
                <circle class="ring-bg" cx="220" cy="220" r="205"/>
                <path class="arc arc-a" d="M246 72.3 A150 150 0 0 1 361 271.3"/>
                <path class="arc arc-b" d="M105.1 316.4 A150 150 0 0 0 334.9 316.4"/>
                <path class="arc arc-c" d="M79 271.3 A150 150 0 0 1 194 72.3"/>
                <text><textPath href="#arcA" startOffset="50%" text-anchor="middle">REPOSITION</textPath></text>
                <text><textPath href="#arcB" startOffset="50%" text-anchor="middle" dy="5">REFIX</textPath></text>
                <text><textPath href="#arcC" startOffset="50%" text-anchor="middle">REKINDLE</textPath></text>
                
                Orbit accent ring
                <circle class="core-halo" cx="220" cy="220" r="92"/>
                
                Core badge circle with drop shadow
                <circle class="core" cx="220" cy="220" r="82" filter="url(#coreShadow)"/>
                
                Ministry Emblem Logo
                <image class="cycle-logo" href="<?= h(asset('img/icon-512.png')) ?>" xlink:href="<?= h(asset('img/icon-512.png')) ?>" x="150" y="150" width="140" height="140" clip-path="url(#coreLogoClip)" preserveAspectRatio="xMidYMid meet"/>
              </svg> -->
              <img src="<?= h(asset('img/live/three.png')) ?>" class="img-fluid rounded-4"  aria-hidden="true" alt="">
              
            </div>
          </div>
        </div>
      </div>

      <!-- SLIDE 2: Supporting Youths Initiative -->
      <div class="carousel-item">
        <img class="hero-bg" src="<?= h(asset('img/live/banner2.jpg')) ?>" alt="Youths initiative background" aria-hidden="true">
        <div class="hero-scrim" aria-hidden="true"></div>
        <div class="container position-relative py-5">
          <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7">
              <p class="eyebrow eyebrow-light">Healing My-Marriage Outreach</p>
              <h2>Supporting Youths <em>Initiative</em></h2>
              <p class="lead mt-3">Building tomorrow's leaders by investing in young people today. We provide character development, spiritual grounding, and vital preparation for future relationships and godly homes.</p>
              <div class="cta-row">
                <a class="btn btn-hmi-green btn-lg" href="<?= h(url('programs.php#youth')) ?>">Explore Youth Initiative</a>
                <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('counseling.php#request')) ?>">Get counseled</a>
              </div>
              <p class="hero-note"><i class="bi bi-star-fill text-gold" aria-hidden="true"></i> Empowering the next generation with faith, integrity and purpose.</p>
            </div>
            <div class="col-lg-5 d-none d-md-block">
              <div class="hero-feature-card">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <div class="icon-chip green m-0"><i class="bi bi-mortarboard-fill"></i></div>
                  <div>
                    <h3 class="h5 text-white mb-0">Building Tomorrow's Leaders</h3>
                    <small class="text-gold-lt fw-semibold">Supporting Youths Initiative</small>
                  </div>
                </div>
                <p class="small text-white-85 mb-3">Equipping youth and singles with biblical clarity to make wise relationship choices and build fulfilling, God-honoring lives.</p>
                <div class="border-top border-white-50 pt-3 d-flex justify-content-between align-items-center">
                  <span class="badge bg-gold text-forest-950 fw-bold px-3 py-2 rounded-pill">Character &bull; Faith &bull; Future</span>
                  <a href="<?= h(url('programs.php#youth')) ?>" class="text-gold-lt text-decoration-none small fw-semibold">Learn more &rarr;</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- SLIDE 3: Marriage & Family Leadership for Ministers -->
      <div class="carousel-item">
        <img class="hero-bg" src="<?= h(asset('img/live/banner3.jpg')) ?>" alt="Leadership for ministers background" aria-hidden="true">
        <div class="hero-scrim" aria-hidden="true"></div>
        <div class="container position-relative py-5">
          <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-7">
              <p class="eyebrow eyebrow-light">Pastoral & Leadership Development</p>
              <h2>Marriage & Family Leadership for <em>Ministers</em></h2>
              <p class="lead mt-3">Leadership with love and biblical wisdom. Equipping pastors, ministry leaders, and marriage mentors with proven practical and theological tools to guide couples and shepherd families.</p>
              <div class="cta-row">
                <a class="btn btn-gold btn-lg fw-bold" href="<?= h(url('programs.php#ministers')) ?>">Ministers&rsquo; Track</a>
                <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('contact.php')) ?>">Contact Leadership</a>
              </div>
              <p class="hero-note"><i class="bi bi-award-fill text-gold" aria-hidden="true"></i> Strengthening the leaders who strengthen God's church and people.</p>
            </div>
            <div class="col-lg-5 d-none d-md-block">
              <div class="hero-feature-card">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <div class="icon-chip m-0"><i class="bi bi-book-half"></i></div>
                  <div>
                    <h3 class="h5 text-white mb-0">Leadership with Love</h3>
                    <small class="text-gold-lt fw-semibold">Biblical & Practical Wisdom</small>
                  </div>
                </div>
                <p class="small text-white-85 mb-3">Practical mentorship, clinical case insights, and biblical counsel frameworks for pastors and counselors in frontline family ministry.</p>
                <div class="border-top border-white-50 pt-3 d-flex justify-content-between align-items-center">
                  <span class="badge bg-gold text-forest-950 fw-bold px-3 py-2 rounded-pill">Pastoral Track</span>
                  <a href="<?= h(url('programs.php#ministers')) ?>" class="text-gold-lt text-decoration-none small fw-semibold">Explore curriculum &rarr;</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev hero-carousel-control ms-3" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
      <i class="bi bi-chevron-left text-white fs-4"></i>
    </button>
    <button class="carousel-control-next hero-carousel-control me-3" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
      <i class="bi bi-chevron-right text-white fs-4"></i>
    </button>
  </div>

  <!-- Trust ribbon (anchored across all slides) -->
  <div class="trust-ribbon" aria-hidden="true">
    <div class="container">
      <span><i class="bi bi-check2"></i> Non-denominational</span>
      <span><i class="bi bi-check2"></i> Fully confidential</span>
      <span><i class="bi bi-check2"></i> Biblically grounded</span>
      <span><i class="bi bi-check2"></i> Rivers State, Nigeria</span>
    </div>
  </div>
</section>

<!-- THREE ASSURANCES (VALUE PROPOSITIONS) -->
<section class="section section-cream2" aria-labelledby="assureTitle">
  <div class="container">
    <h2 id="assureTitle" class="visually-hidden">Why couples trust us</h2>
    <div class="assurances">
      <article class="assure reveal">
        <div class="icon-chip"><i class="bi bi-chat-heart-fill" aria-hidden="true"></i></div>
        <h3>Personalized Counselling</h3>
        <p>Tailored sessions to address your unique relationship challenges.</p>
      </article>
      <article class="assure reveal">
        <div class="icon-chip green"><i class="bi bi-people-fill" aria-hidden="true"></i></div>
        <h3>Experienced Counsellors</h3>
        <p>Meet our team of qualified professionals dedicated to your relationship&rsquo;s success.</p>
      </article>
      <article class="assure reveal">
        <div class="icon-chip red"><i class="bi bi-award-fill" aria-hidden="true"></i></div>
        <h3>Proven Methods</h3>
        <p>Utilizing effective techniques to foster understanding and connection.</p>
      </article>
    </div>
  </div>
</section>

<!-- THE THREE STEPS FRAMEWORK -->
<section class="section" aria-labelledby="stepsTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">How restoration happens</p>
      <h2 id="stepsTitle">A clear path back to each other</h2>
      <p class="lead">Healing rarely happens by accident. Three steps, each one rooted in Scripture and made practical for ordinary days.</p>
    </div>
    <div class="steps">
      <article class="step reveal">
        <span class="step-num" aria-hidden="true">I</span>
        <div class="chip"><i class="bi bi-compass-fill" aria-hidden="true"></i></div>
        <h3>Reposition</h3>
        <p>Return to God's design for marriage and see your spouse, your home and your calling from the right place.</p>
      </article>
      <article class="step reveal">
        <span class="step-num" aria-hidden="true">II</span>
        <div class="chip"><i class="bi bi-tools" aria-hidden="true"></i></div>
        <h3>Refix</h3>
        <p>Name what is broken and repair it with honest conversation, forgiveness and tools you can use on ordinary days.</p>
      </article>
      <article class="step reveal">
        <span class="step-num" aria-hidden="true">III</span>
        <div class="chip"><i class="bi bi-heart-fill" aria-hidden="true"></i></div>
        <h3>Rekindle</h3>
        <p>Rebuild warmth, trust and joy, so that your marriage is a living testimony to those around you.</p>
      </article>
    </div>
  </div>
</section>

<!-- WELCOME & FOUNDER SECTION -->
<section class="section section-cream2" aria-labelledby="founderTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal">
        <figure class="founder-photo position-relative">
          <img src="<?= h(asset('img/live/dfgdf.jpg')) ?>" alt="Rev. Ogboo Akujuobi, PhD, founder of Healing My-Marriage International" loading="lazy">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <a href="<?= h(youtube_url()) ?>" target="_blank" rel="noopener" class="btn-video-play-pulse" title="Watch on YouTube" aria-label="Watch video on YouTube">
            <i class="bi bi-play-fill"></i>
          </a>
          <figcaption class="years">
            <span class="n">30+</span>
            <span class="l">Years of experience</span>
          </figcaption>
        </figure>
      </div>
      <div class="col-lg-7 reveal">
        <p class="eyebrow">Welcome</p>
        <h2 id="founderTitle">Let&rsquo;s Build Stronger Marriages, Together</h2>
        <p class="lead fw-semibold text-forest-950 mb-3">HMI is a Marriage/Family matters solutions Hub. We are building nations out of marriages.</p>
        <blockquote class="founder-quote">Why are we doing what we do? When I see cracked marriage. When I see broken home and unhappy couple with children in disarray my heart bleeds. I know the devastation and frustration people suffer from difficult and unbeneficial marriage. I know the seemingly lifelong consequences on the products of that union, and how such will be lost from happiness and fulfillment all through their life, and how the same narrative may continue in the next generation, if they were not rescued. I know this too well because I was involved. Don’t underestimate the ramifications of family disorder.</blockquote>
        <p class="founder-name">Rev. Ogboo Akujuobi, PhD</p>
        <p class="founder-role">Founder & Serving Overseer</p>

        <div class="mt-4 pt-3 border-top">
          <h3 class="h6 text-forest-950 text-uppercase fw-bold letter-spacing-1 mb-3">Why Choose Our Counseling Services?</h3>
          <div class="why-choose">
            <div><strong>Expert Guidance</strong><span>Professional counselors with years of experience.</span></div>
            <div><strong>Personalized Approach</strong><span>Tailored sessions to address your unique needs.</span></div>
            <div><strong>Faith-Based Principles</strong><span>Integrating biblical teachings into practical advice.</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- OUR COMMITMENT SECTION -->
<section class="section section-white" aria-labelledby="commitmentTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Our Commitment</p>
        <h2 id="commitmentTitle">Dedicated to Nurturing Strong, Faith-Centered Marriages and Families</h2>
        <p class="lead mb-4">At <strong>Healing My-Marriage International Ministry (HMI)</strong>, we are dedicated to nurturing strong, faith-centered marriages and families. Our ministry offers a range of programs designed to support, educate, and guide couples on their journey together.</p>

        <div class="d-flex flex-column gap-3 mb-4">
          <div class="commitment-card">
            <h4><i class="bi bi-heart-pulse-fill"></i> Marriage Enrichment</h4>
            <p>Strengthen your bond through workshops and resources focused on communication, trust, and faith.</p>
          </div>
          <div class="commitment-card">
            <h4><i class="bi bi-house-heart-fill"></i> Family Support</h4>
            <p>Find comfort and guidance with programs tailored for the entire family, fostering unity and spiritual growth.</p>
          </div>
          <div class="commitment-card">
            <h4><i class="bi bi-book-fill"></i> Faith-Based Counseling</h4>
            <p>Our counseling services integrate spiritual teachings with practical advice to help you navigate challenges.</p>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-3">
          <a class="btn btn-hmi-green btn-lg" href="<?= h(url('contact.php')) ?>"><i class="bi bi-envelope-fill me-1"></i> Contact us</a>
          <a class="btn btn-outline-forest btn-lg" href="<?= h(url('counseling.php#request')) ?>">Book for Counseling</a>
        </div>
      </div>

      <div class="col-lg-6 reveal">
        <div class="position-relative rounded-4 overflow-hidden shadow-lg">
          <img src="<?= h(asset('img/live/jhj.jpg')) ?>" alt="Couples experiencing marriage restoration" class="img-fluid w-100 object-fit-cover rounded-4" style="min-height: 440px;" loading="lazy">
          <div class="p-4 position-absolute bottom-0 start-0 end-0 text-white" style="background: linear-gradient(0deg, rgba(15,38,27,0.92) 0%, rgba(15,38,27,0.7) 60%, transparent 100%);">
            <span class="badge bg-gold text-dark fw-bold px-3 py-1 rounded-pill mb-2">Restoring Covenant Love</span>
            <h3 class="h5 text-white mb-1">“We are building nations out of marriages.”</h3>
            <p class="small text-white-50 mb-0">Faith-centered solutions for couples, singles, and families across Nigeria and the world.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MINISTRY PILLARS (PROGRAM TRACKS) -->
<section class="section section-cream2" aria-labelledby="pillarsTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Our Programs & Initiatives</p>
      <h2 id="pillarsTitle">Support for every part of the family</h2>
      <p class="lead">Counseling, young people and the leaders who serve them &mdash; three works, one heart for the family.</p>
    </div>
    <div class="pillars">
      <a class="pillar reveal" href="<?= h(url('counseling.php')) ?>">
        <img src="<?= h(asset('img/live/marriage-counselling.jpg')) ?>" class="object-fit-fill" alt="Marriage and family counseling" loading="lazy">
        <div class="pillar-scrim" aria-hidden="true"></div>
        <div class="pillar-body">
          <span class="k">Counseling</span>
          <h3>Marriage & Family Counseling</h3>
          <p>Confidential, personalized sessions that bring biblical wisdom together with practical help for the challenges you face.</p>
          <span class="link-arrow">Learn more</span>
        </div>
      </a>
      <a class="pillar reveal" href="<?= h(url('programs.php#youth')) ?>">
        <img src="<?= h(asset('img/live/img-22.png')) ?>" alt="Supporting Youths Initiative" loading="lazy">
        <div class="pillar-scrim" aria-hidden="true"></div>
        <div class="pillar-body">
          <span class="k">Youths</span>
          <h3>Supporting Youths Initiative</h3>
          <p>Building tomorrow&rsquo;s leaders by investing in young people today &mdash; character, faith and preparation for relationships.</p>
          <span class="link-arrow">See the initiative</span>
        </div>
      </a>
      <a class="pillar reveal" href="<?= h(url('programs.php#ministers')) ?>">
        <img src="<?= h(asset('img/live/leadership1.jpeg')) ?>" alt="Marriage and family leadership for ministers" loading="lazy">
        <div class="pillar-scrim" aria-hidden="true"></div>
        <div class="pillar-body">
          <span class="k">Ministers</span>
          <h3>Leadership for Ministers</h3>
          <p>Leadership with love and biblical wisdom, for pastors and ministers who serve couples and families.</p>
          <span class="link-arrow">See ministers&rsquo; track</span>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- COMMUNITY BAND -->
<section class="community-band" aria-labelledby="commTitle">
  <img class="community-bg" src="<?= h(asset('img/live/dfgdf.jpg')) ?>" alt="" aria-hidden="true" loading="lazy">
  <div class="community-scrim" aria-hidden="true"></div>
  <div class="container">
    <div class="community-inner reveal">
      <p class="eyebrow eyebrow-light">We are building nations out of marriages</p>
      <h2 id="commTitle">A happy marriage is the foundation of a happy church and society</h2>
      <p>Every home restored becomes a foundation for the next generation. No matter how long you&rsquo;ve been married, there is always a higher marital life to strive for.</p>
      <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center">
        <a class="btn btn-hmi-green btn-lg" href="<?= h(url('about.php')) ?>">Read our story</a>
        <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('programs.php')) ?>">See our programs</a>
      </div>
    </div>
  </div>
</section>

<!-- OUR DIGITAL LIBRARY (RECENT BOOKS) -->
<section class="section section-white" aria-labelledby="booksTitle">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 section-head mb-4 reveal" style="max-width:none">
      <div>
        <p class="eyebrow">OUR DIGITAL LIBRARY</p>
        <h2 id="booksTitle" class="mb-1">Recent Books</h2>
        <p class="text-muted mb-0">Follow our latest books and thoughts focused literary library by Rev. Ogboo Akujuobi</p>
      </div>
      <a class="link-arrow" href="<?= h(url('shop.php')) ?>">Visit Bookstore</a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-3 g-4 justify-content-center">
      <?php foreach (array_slice($products, 0, 3) as $i => $p):
        $onSale = !empty($p['sale_price']) && $p['sale_price'] < $p['price'];
        $coverVariant = 'v' . (($i % 4) + 1);
        $cleanDesc = !empty($p['short_description']) ? $p['short_description'] : ($p['description'] ?? '');
        $cleanDesc = rtrim(preg_replace('/\.\.\.*$/', '', trim($cleanDesc)));
        $discountPct = $onSale ? round((($p['price'] - $p['sale_price']) / $p['price']) * 100) : 0;
      ?>
        <div class="col reveal">
          <article class="product-card">
            <div class="product-media">
              <span class="badge-format"><i class="bi bi-file-earmark-pdf-fill" aria-hidden="true"></i> <?= h($p['format'] ?? 'E-Book') ?></span>

              <?php if ($onSale): ?>
                <span class="badge-sale-pill"><i class="bi bi-tag-fill me-1" aria-hidden="true"></i> <?= $discountPct > 0 ? '-' . $discountPct . '%' : 'Sale' ?></span>
              <?php elseif (!empty($p['is_featured'])): ?>
                <span class="badge-popular"><i class="bi bi-star-fill me-1" aria-hidden="true"></i> Featured</span>
              <?php endif; ?>

              <a class="product-media-link" href="<?= h(url('product.php?slug=' . $p['slug'])) ?>" aria-label="View details of <?= h($p['title']) ?>">
                <?php if (!empty($p['cover_image'])): ?>
                  <img class="product-img" src="<?= h(url($p['cover_image'])) ?>" alt="Cover of <?= h($p['title']) ?>" loading="lazy">
                <?php else: ?>
                  <div class="book-cover <?= h($coverVariant) ?>" role="img" aria-label="Cover of <?= h($p['title']) ?>">
                    <span class="bk-tag">E-book</span>
                    <span class="bk-title"><?= h($p['title']) ?></span>
                    <span class="bk-by">Healing My-Marriage International</span>
                  </div>
                <?php endif; ?>
              </a>

              <div class="product-quick-view-wrap">
                <a href="<?= h(url('product.php?slug=' . $p['slug'])) ?>" class="btn-quick-view">
                  <i class="bi bi-eye-fill me-1" aria-hidden="true"></i> Quick View
                </a>
              </div>
            </div>

            <div class="product-card-body">
              <div class="product-meta-row">
                <span class="product-cat-tag"><?= h($p['category_name'] ?? 'Christian E-Book') ?></span>
                <span class="product-delivery-tag"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Instant</span>
              </div>

              <h3 class="product-title">
                <a href="<?= h(url('product.php?slug=' . $p['slug'])) ?>"><?= h($p['title']) ?></a>
              </h3>

              <?php if (!empty($cleanDesc)): ?>
                <p class="product-synopsis"><?= h($cleanDesc) ?></p>
              <?php endif; ?>

              <div class="product-trust-row">
                <div class="rating-stars" aria-label="5 stars">
                  <i class="bi bi-star-fill" aria-hidden="true"></i>
                  <i class="bi bi-star-fill" aria-hidden="true"></i>
                  <i class="bi bi-star-fill" aria-hidden="true"></i>
                  <i class="bi bi-star-fill" aria-hidden="true"></i>
                  <i class="bi bi-star-fill" aria-hidden="true"></i>
                </div>
                <span class="rating-label">Biblical Guidance</span>
              </div>

              <div class="product-footer">
                <div class="product-pricing">
                  <?php if ($onSale): ?>
                    <div class="price-current is-sale"><?= money($p['sale_price']) ?></div>
                    <div class="price-original"><?= money($p['price']) ?></div>
                    <span class="price-save-badge">Save <?= money($p['price'] - $p['sale_price']) ?></span>
                  <?php else: ?>
                    <span class="price-label">Price</span>
                    <div class="price-current"><?= money($p['price']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="product-actions">
                  <?php if (is_customer()): ?>
                    <button class="btn btn-cart-action add-to-cart" type="button" data-id="<?= h($p['slug']) ?>" data-title="<?= h($p['title']) ?>" data-price="<?= (int)($onSale ? $p['sale_price'] : $p['price']) ?>">
                      <i class="bi bi-bag-plus-fill" aria-hidden="true"></i> <span>Add to Cart</span>
                    </button>
                  <?php else: ?>
                    <a href="<?= h(url('login.php?redirect=' . urlencode('index.php#books') . '&notice=login_required')) ?>" class="btn btn-cart-action" title="Sign in to add to cart">
                      <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> <span>Sign In to Buy</span>
                    </a>
                  <?php endif; ?>
                  <a href="<?= h(url('product.php?slug=' . $p['slug'])) ?>" class="btn-card-detail" title="View details" aria-label="View details of <?= h($p['title']) ?>">
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- EVENTS SECTION -->
<section class="section section-cream2" aria-labelledby="evTitle">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 section-head mb-4 reveal" style="max-width:none">
      <div>
        <p class="eyebrow">Gather with us</p>
        <h2 id="evTitle" class="mb-0">Upcoming Events & Gatherings</h2>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <a class="btn btn-sm btn-outline-forest rounded-pill" href="<?= h(url('events.php?view=past')) ?>" title="View previous events and recaps">
          <i class="bi bi-clock-history me-1"></i> Past Events
        </a>
        <a class="btn btn-sm btn-hmi-green rounded-pill" href="<?= h(url('events.php')) ?>">
          Upcoming Events <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
    <?php if ($events): ?>
      <?php $colClass = count($events) === 1 ? 'col-lg-8 col-md-10 mx-auto' : (count($events) === 2 ? 'col-md-6' : 'col-lg-4 col-md-6'); ?>
      <div class="row g-4">
        <?php foreach ($events as $e): ?>
          <div class="<?= $colClass ?> reveal">
            <article class="card event-card-modern border-0 shadow-sm bg-white rounded-4 overflow-hidden h-100 d-flex flex-column" id="ev-<?= h($e['id']) ?>">

              <!-- FLYER PICTURE / MEDIA -->
              <div class="event-card-media-top position-relative">
                <?php if (!empty($e['featured_image'])): ?>
                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#flyerModal-home-<?= $e['id'] ?>" class="d-block w-100 h-100" title="Click to view full flyer">
                    <img src="<?= h(url($e['featured_image'])) ?>" alt="Flyer for <?= h($e['title']) ?>" class="event-flyer-thumb w-100 h-100 object-fit-cover" loading="lazy">
                  </a>
                  <button type="button" class="btn-flyer-zoom" data-bs-toggle="modal" data-bs-target="#flyerModal-home-<?= $e['id'] ?>" title="View full flyer">
                    <i class="bi bi-arrows-fullscreen"></i>
                  </button>
                <?php else: ?>
                  <div class="event-flyer-placeholder h-100 d-flex flex-column justify-content-center align-items-center p-4 text-center">
                    <i class="bi bi-calendar-event fs-1 text-gold mb-2"></i>
                    <strong class="text-white"><?= h($e['category'] ?? 'Event') ?></strong>
                    <span class="small text-white-50">Healing My-Marriage</span>
                  </div>
                <?php endif; ?>

                <!-- Floating Date Chip -->
                <div class="event-date-chip">
                  <span class="d"><?= h(fmt_date($e['start_datetime'], 'j')) ?></span>
                  <span class="m"><?= h(fmt_date($e['start_datetime'], 'M')) ?></span>
                </div>
              </div>

              <!-- CONTENT -->
              <div class="card-body p-4 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                  <span class="badge-hmi"><?= h($e['category'] ?? 'Event') ?></span>
                  <span class="badge bg-forest-subtle text-forest border px-2 py-1 rounded-pill small" data-countdown="<?= h($e['start_datetime']) ?>"></span>
                </div>

                <h3 class="h5 mb-2" style="font-family:var(--font-display);">
                  <a href="<?= h(url('event.php?slug=' . $e['slug'])) ?>" class="text-decoration-none text-forest-950 event-title-link">
                    <?= h($e['title']) ?>
                  </a>
                </h3>

                <?php if (!empty($e['summary'])): ?>
                  <p class="text-muted small mb-3 flex-grow-1"><?= h(mb_strimwidth($e['summary'], 0, 130, '...')) ?></p>
                <?php endif; ?>

                <div class="event-meta-grid mb-4 small">
                  <div>
                    <i class="bi bi-calendar-check text-gold me-1"></i>
                    <span><?= h(fmt_date($e['start_datetime'], 'l, j F Y')) ?></span>
                  </div>
                  <div>
                    <i class="bi bi-clock text-gold me-1"></i>
                    <span>
                      <?= h(fmt_date($e['start_datetime'], 'g:i a')) ?>
                      <?php if (!empty($e['end_datetime'])): ?>
                        &mdash; <?= h(fmt_date($e['end_datetime'], 'g:i a')) ?>
                      <?php endif; ?>
                    </span>
                  </div>
                  <div class="w-100">
                    <i class="bi bi-geo-alt text-gold me-1"></i>
                    <span><?= h($e['location'] ?? 'Mercyland Central / Diamond Estate, Rivers State') ?></span>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto gap-2">
                  <a class="btn btn-sm btn-hmi-green" href="<?= h(url('event.php?slug=' . $e['slug'])) ?>">
                    Details & Register <i class="bi bi-arrow-right ms-1"></i>
                  </a>
                  <?php if (!empty($e['featured_image'])): ?>
                    <button type="button" class="btn btn-sm btn-outline-forest" data-bs-toggle="modal" data-bs-target="#flyerModal-home-<?= $e['id'] ?>">
                      <i class="bi bi-image me-1"></i> View Flyer
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            </article>

            <!-- FLYER LIGHTBOX MODAL FOR THIS EVENT -->
            <?php if (!empty($e['featured_image'])): ?>
              <div class="modal fade" id="flyerModal-home-<?= $e['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                  <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                    <div class="modal-header border-0 bg-forest text-white py-3">
                      <h3 class="modal-title h6 mb-0 text-white"><i class="bi bi-image me-2 text-gold"></i> <?= h($e['title']) ?> &mdash; Flyer</h3>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0 text-center bg-dark">
                      <img src="<?= h(url($e['featured_image'])) ?>" alt="<?= h($e['title']) ?>" class="img-fluid" style="max-height:85vh; object-fit:contain;">
                    </div>
                    <div class="modal-footer border-0 py-2 bg-light d-flex justify-content-between">
                      <a href="<?= h(url('event.php?slug=' . $e['slug'])) ?>" class="btn btn-sm btn-outline-forest">
                        <i class="bi bi-arrow-right me-1"></i> View Full Event Page
                      </a>
                      <a href="<?= h(url($e['featured_image'])) ?>" download class="btn btn-sm btn-forest">
                        <i class="bi bi-download me-1"></i> Download Flyer
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-4 pt-2">
        <a class="link-arrow small text-muted text-decoration-none" href="<?= h(url('events.php?view=past')) ?>">
          Looking for recaps of previous gatherings? Browse Past Events &rarr;
        </a>
      </div>
    <?php else: ?>
      <div class="empty-state reveal">
        <i class="bi bi-calendar-heart" aria-hidden="true"></i>
        <h3 class="mt-3">New dates are on the way</h3>
        <p class="mx-auto mb-3">Join our newsletter or follow us on Facebook to hear first.</p>
        <a class="btn btn-hmi-green" href="<?= h(url('events.php')) ?>">Events page</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- BLOG — RECENT NEWS & UPDATES -->
<section class="section section-white" aria-labelledby="blogTitle">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 section-head mb-4 reveal" style="max-width:none">
      <div>
        <p class="eyebrow">Blog</p>
        <h2 id="blogTitle" class="mb-1">Recent News & Updates</h2>
        <p class="text-muted mb-0">Follow our latest news and thoughts which focuses exclusively on marriage, faith, and family life updates.</p>
      </div>
      <a class="link-arrow" href="<?= h(url('blog.php')) ?>">View All Articles &rarr;</a>
    </div>
    <div class="row g-4">
      <?php foreach ($posts as $p): ?>
        <div class="col-md-6 col-lg-4 reveal">
          <article class="hmi-card">
            <?php if (!empty($p['featured_image'])): ?>
              <div class="post-thumb-wrap">
                <span class="post-tag-badge"><?= h($p['category'] ?? 'Article') ?></span>
                <a href="<?= h(url('post.php?slug=' . $p['slug'])) ?>">
                  <img src="<?= h(url($p['featured_image'])) ?>" alt="<?= h($p['title']) ?>" loading="lazy">
                </a>
              </div>
            <?php else: ?>
              <div class="cover v1" aria-hidden="true">
                <span class="tag"><?= h($p['category'] ?? 'Article') ?></span>
                <i class="bi bi-journal-text"></i>
              </div>
            <?php endif; ?>

            <div class="body">
              <div class="meta mb-2"><span><i class="bi bi-clock me-1 text-gold"></i> <?= h(fmt_date($p['published_at'] ?? $p['created_at'])) ?></span></div>
              <h3 class="h5 mb-2"><a class="text-decoration-none text-forest-950" href="<?= h(url('post.php?slug=' . $p['slug'])) ?>"><?= h($p['title']) ?></a></h3>
              <p class="small text-muted mb-3 flex-grow-1"><?= h(mb_strimwidth($p['excerpt'], 0, 130, '...')) ?></p>
              <a class="link-arrow mt-auto" href="<?= h(url('post.php?slug=' . $p['slug'])) ?>">Read more</a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- COUNSELING CTA BAND -->
<section class="section section-forest cta-band" aria-labelledby="ctaTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7">
        <p class="eyebrow eyebrow-light">Are you in need of counseling?</p>
        <h2 id="ctaTitle">Take the first step toward a healthier marriage</h2>
        <p class="lead" style="color:#cfe3d9">Tell us a little about your situation. A counselor from the ministry will respond to you personally.</p>
        <p class="text-gold-lt small mb-4"><i class="bi bi-arrow-right-circle me-1"></i> Click the button beside to get our counseling form</p>
        <div class="d-flex flex-wrap gap-3 mt-2">
          <a class="btn btn-hmi-red btn-lg" href="<?= h(url('counseling.php#request')) ?>">Book for Counseling</a>
          <a class="btn btn-hmi-ghost btn-lg" href="<?= h(youtube_url()) ?>" target="_blank" rel="noopener"><i class="bi bi-youtube" aria-hidden="true"></i> Watch on YouTube</a>
        </div>
      </div>
      <div class="col-lg-5">
        <ul class="list-unstyled d-grid gap-3 mb-0">
          <li class="d-flex gap-3"><i class="bi bi-telephone-fill fs-4" style="color:var(--gold-lt)" aria-hidden="true"></i><span><a class="text-white fw-semibold text-decoration-none" href="<?= h(tel_link(site_phones_raw()[0] ?? '+2347042226633')) ?>"><?= h(site_phones()[0] ?? '+234 704 222 6633') ?></a>, <a class="text-white fw-semibold text-decoration-none" href="<?= h(tel_link(site_phones_raw()[1] ?? '+2348181798886')) ?>"><?= h(site_phones()[1] ?? '+234 818 179 8886') ?></a><br><span style="color:#a9c4b6"><?= h(site_hours()) ?></span></span></li>
          <li class="d-flex gap-3"><i class="bi bi-geo-alt-fill fs-4" style="color:var(--gold-lt)" aria-hidden="true"></i><span><?= h(site_address()) ?></span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
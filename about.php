<?php
$page_key   = 'about';
$page_title = 'About Us';
$page_desc  = 'Healing My-Marriage International Ministry is a nondenominational marriage and relationship outreach in Rivers State, Nigeria, upholding the whole truth of the Bible to teach, demonstrate and guide people to understand marriage and family matters.';
$page_path  = 'about.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'About Healing My-Marriage International';
$hero_sub   = 'A nondenominational Marriage/Relationship Outreach. We don\'t teach sectarian doctrine/dogma, rather we earnestly uphold the whole truth of the Bible.';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- WELCOME / ABOUT HMI -->
<section class="section pt-5" aria-labelledby="welcomeHmiTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Welcome to HMI</p>
        <h2 id="welcomeHmiTitle">Healing My-Marriage International Ministry (HMI)</h2>
        <div class="prose">
          <p class="lead text-forest-900 fw-semibold">
            <strong>Healing My-Marriage International Ministry, HMI</strong> is a nondenominational Marriage/Relationship Outreach. We don’t teach or preach sectarian doctrine/dogma, rather we earnestly uphold the whole truth of the Bible.
          </p>
          <p>
            We are sent to teach, demonstrate and guide people to understand what exactly marriage is and for. How to prepare for a Godly, fruitful and satisfying marital relation, and how to effectively manage marital crises. Interpreting what God expects and the place of marriage in Divine purpose and eternal plan.
          </p>
          <p>
            The marital union we espouse is that of one man and woman. We are mission oriented and open to all faith. We’re poised to build families of God through our vertical approaches to marriage/family matters.
          </p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
          <span class="scripture"><i class="bi bi-bookmark-star-fill text-gold me-1" aria-hidden="true"></i> Malachi 2:15 &middot; Genesis 1:28</span>
          <a class="btn btn-sm btn-outline-forest" href="<?= h(url('counseling.php')) ?>">Consultation Guidelines &rarr;</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <figure class="photo-frame mb-0" style="margin:0">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <img src="<?= h(asset('img/live/img-17.jpg')) ?>" alt="Healing My-Marriage International Ministry" class="w-100 rounded-4 shadow" loading="lazy">
          <figcaption class="photo-badge">
            <span class="n">30+</span>
            <span class="l">Years of Ministry Experience</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- FOUNDER'S PROFILE -->
<section class="section section-cream2" aria-labelledby="founderTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7 reveal">
        <p class="eyebrow">From the Founder's Heart</p>
        <h2 id="founderTitle">About The Visionary</h2>
        <blockquote class="founder-quote fs-5 fst-italic text-forest-950 mb-4" style="border-left: 4px solid var(--gold); padding-left: 1.5rem; line-height: 1.7;">
          <p>The Reverend Ogboo Akujuobi is the CTM and Founder of Healing My-Marriage Int’l Ministry Inc., and was the Lead Pastor of Lifesource Sanctuary, a former CEO of Ad'be-el Int’l and Spaceage Media.</p>
          <p>Dr Ogboo Akujuobi is a passionate teacher with depth and clarity of purpose: a celebrated author and public advocate.</p>
          <p>He has over two decades of experience in building capacity in people for purposeful, godly living through Relationships and Leadership teachings and mentorship.</p>
          <p>Dr Ogboo Akujuobi is married to Lovejoy, Sr. The marriage is blessed with five children, and lives in the Garden City, Nigeria.</p>

        </blockquote>
        
        <div class="mt-4 d-flex flex-wrap gap-3">
          <a class="btn btn-hmi-green" href="<?= h(url('shop.php')) ?>"><i class="bi bi-book-half me-1"></i> Read The Founder's Books</a>
          <a class="btn btn-outline-forest" href="<?= h(youtube_url()) ?>" target="_blank" rel="noopener"><i class="bi bi-youtube text-danger me-1"></i> Watch Messages</a>
        </div>
      </div>
      <div class="col-lg-5 reveal">
        <figure class="founder-photo position-relative">
          <img src="<?= h(asset('img/live/found.jpeg')) ?>" alt="Rev. Ogboo Akujuobi, PhD, founder of Healing My-Marriage International" class="img-fluid rounded-4 shadow" loading="lazy">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <figcaption class="years">
            <span class="n">Rev. Ogboo Akujuobi, PhD</span>
            <span class="l">Founder HMI & Lead Counselor</span>
          </figcaption>
        </figure>
      </div>

    </div>
  </div>
</section>
<!-- FOUNDER'S HEART -->
<section class="section section-cream2" aria-labelledby="founderTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <figure class="founder-photo position-relative">
          <img src="<?= h(asset('img/live/cracked.jpeg')) ?>" alt="Rev. Ogboo Akujuobi, PhD, founder of Healing My-Marriage International" class="img-fluid rounded-4 shadow" loading="lazy">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <!-- <figcaption class="years">
            <span class="n">Rev. Ogboo Akujuobi, PhD</span>
            <span class="l">Serving Overseer & Lead Counselor</span>
          </figcaption> -->
        </figure>
      </div>
      <div class="col-lg-6 reveal">
        <p class="eyebrow">From the Founder's Heart</p>
        <h2 id="founderTitle">Why This Ministry Exists</h2>
        <blockquote class="founder-quote fs-5 fst-italic text-forest-950 mb-4" style="border-left: 4px solid var(--gold); padding-left: 1.5rem; line-height: 1.7;">
          “When I see a cracked marriage, a broken home, an unhappy couple with children in disarray, my heart bleeds. <br> I know the devastation and frustration people suffer in a difficult marriage. I know the lifelong consequences on the products of that union &mdash; how they may lose happiness and fulfillment all through life, and how the same narrative may continue into the next generation if they were not rescued. I know this too well, because I was involved.”
        </blockquote>
        <div class="founder-attribution">
          <p class="founder-name fw-bold mb-0 text-forest fs-5">Rev. Ogboo Akujuobi, PhD</p>
          <p class="founder-role text-muted small">Founder & Serving Overseer &middot; Author of <em>The Understanding of Marriage</em></p>
        </div>
        <div class="mt-4 d-flex flex-wrap gap-3">
          <a class="btn btn-hmi-green" href="<?= h(url('shop.php')) ?>"><i class="bi bi-book-half me-1"></i> Read Founder's Books</a>
          <a class="btn btn-outline-forest" href="<?= h(youtube_url()) ?>" target="_blank" rel="noopener"><i class="bi bi-youtube text-danger me-1"></i> Watch Messages</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VISION & MISSION -->
<section class="section" aria-labelledby="visionMissionTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Vision & Mission</p>
      <h2 id="visionMissionTitle">Divine Mandate for Marriages and Families</h2>
      <p class="lead">To see Marriages/Families blossom, producing Godly, happy and fulfilled homes.</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-6 reveal">
        <div class="hmi-card h-100 p-4 p-lg-5 bg-white border-0 shadow-sm">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="icon-chip" style="width:54px;height:54px;font-size:1.4rem"><i class="bi bi-eye-fill"></i></div>
            <h3 class="h4 mb-0 text-forest-900" style="font-family:var(--font-display);">Our Vision</h3>
          </div>
          <p class="lead text-forest-900 fw-semibold mb-3">
            To see Marriages/Families blossom, producing Godly, happy and fulfilled homes, secured and compassionate society, to the realization of the Kingdom Agenda.
          </p>
          <ul class="checklist mt-3">
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span>To have effective leaders of the right kind emerge from functional families to be key players in global affairs.</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span>To see the reproduction and perpetuation of well nurtured offspring as successors of the good parents.</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span>To raise Kingdom Managers and Administrators that model Christlike marital harmony in their generation.</span></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-6 reveal">
        <div class="hmi-card h-100 p-4 p-lg-5 bg-white border-0 shadow-sm">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="icon-chip green" style="width:54px;height:54px;font-size:1.4rem"><i class="bi bi-compass-fill"></i></div>
            <h3 class="h4 mb-0 text-forest-900" style="font-family:var(--font-display);">Our Mission</h3>
          </div>
          <ul class="checklist mt-2 d-grid gap-3">
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Clear Guidelines:</strong> To provide clear understandable guidelines to initiate and maintain family through marriage.</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Recover Lost Marriages:</strong> To recover lost marriages, and serve as interventionist in Marriage/Family conflicts.</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Restore Family Values:</strong> To restore Family values by providing framework benchmarks.</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Reconnect to Christ:</strong> To reconnect Families back to Christ and reinforce individual’s commitment.</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span><strong>Godly Parenting:</strong> To provide parenting framework geared towards raising healthy and productive Godly children for the Kingdom and society.</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- OUR SCOPE -->
<section class="section section-white" aria-labelledby="scopeTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Our Scope</p>
      <h2 id="scopeTitle">Areas of Ministry Operation & Outreach</h2>
      <p class="lead">Where Healing My-Marriage International serves churches, couples, leaders and communities.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4 col-sm-6 reveal">
        <div class="hmi-card h-100 p-4 text-center border-0 shadow-sm">
          <div class="icon-chip mx-auto mb-3"><i class="bi bi-heart-fill"></i></div>
          <h3 class="h5 mb-2">Pre/Post Marriage Counseling</h3>
          <p class="small text-muted mb-0">Confidential guidance for courtship, early marital adjustments, and ongoing marital renewal.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 reveal">
        <div class="hmi-card h-100 p-4 text-center border-0 shadow-sm">
          <div class="icon-chip green mx-auto mb-3"><i class="bi bi-people-fill"></i></div>
          <h3 class="h5 mb-2">Family Counseling</h3>
          <p class="small text-muted mb-0">Strengthening parent-child dynamics, in-law relationships, and healing multi-generational trauma.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 reveal">
        <div class="hmi-card h-100 p-4 text-center border-0 shadow-sm">
          <div class="icon-chip red mx-auto mb-3"><i class="bi bi-building"></i></div>
          <h3 class="h5 mb-2">Church & Group Seminars</h3>
          <p class="small text-muted mb-0">Transformational seminars and couples retreats for denominational and independent congregations.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 reveal">
        <div class="hmi-card h-100 p-4 text-center border-0 shadow-sm">
          <div class="icon-chip stone mx-auto mb-3"><i class="bi bi-shield-check"></i></div>
          <h3 class="h5 mb-2">Marriage / Family Disputes Mediation</h3>
          <p class="small text-muted mb-0">Neutral, biblical intervention to de-escalate severe marital crises and restore peaceful fellowship.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 reveal">
        <div class="hmi-card h-100 p-4 text-center border-0 shadow-sm">
          <div class="icon-chip mx-auto mb-3"><i class="bi bi-calendar-heart"></i></div>
          <h3 class="h5 mb-2">Wedding Planning & Officiating</h3>
          <p class="small text-muted mb-0">Assisting engaged believers with Christ-centered wedding preparation and sacred marital vows.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 reveal">
        <div class="hmi-card h-100 p-4 text-center border-0 shadow-sm">
          <div class="icon-chip green mx-auto mb-3"><i class="bi bi-mortarboard-fill"></i></div>
          <h3 class="h5 mb-2">Training Family Circle Teachers</h3>
          <p class="small text-muted mb-0">Equipping marriage committees, church counselors, and family ministry directors across denominations.</p>
        </div>
      </div>
      <div class="col-md-12 reveal">
        <div class="hmi-card p-4 text-center border-0 shadow-sm bg-forest-subtle">
          <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
            <div class="icon-chip red mb-0"><i class="bi bi-person-heart"></i></div>
            <div class="text-start">
              <h3 class="h5 mb-1 text-forest-950">Equipping Child Caregivers & Children Department Teachers</h3>
              <p class="small text-muted mb-0">Empowering teachers and caregivers with biblically sound psychological and spiritual parenting models.</p>
            </div>
            <a class="btn btn-hmi-green ms-auto" href="<?= h(url('contact.php')) ?>">Invite HMI to Your Church</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5 DO-IT-YOURSELF (DIY) SPECIAL CLASSES -->
<section class="section" aria-labelledby="diyClassesTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Our Perspectives &bull; What We Do</p>
      <h2 id="diyClassesTitle">5 Do-It-Yourself (DIY) Special Classes</h2>
      <p class="lead">HMI offers 5 DIY special classes designed to address different aspects of marriage, family, and personal growth.</p>
    </div>
    <div class="diy-list">
      <article class="diy-item reveal">
        <span class="diy-num" aria-hidden="true">1</span>
        <div>
          <span class="diy-tag">For Singles</span>
          <a href="shop.php">
            <h3 class="h4">I Want to Marry (IWTM)</h3>
          </a>
          <p>This class covers the why, how, what, and who of marriage. It helps singles confront fears and uncertainties about eligibility, choosing the right partner, and preparing for family life. By the end of this course, participants will be equipped to make informed decisions about marriage.</p>
        </div>
      </article>

      <article class="diy-item reveal">
        <span class="diy-num" aria-hidden="true">2</span>
        <div>
          <span class="diy-tag">For Married Couples</span>
          <h3 class="h4">Healing My Marriage</h3>
          <p>Marriage requires nurturing and protection, and there will be times of misunderstanding or crisis. This class offers strategies to manage marital crises, prevent future issues, and foster a healthy relationship. Participants also learn to positively engage with in-laws.</p>
        </div>
      </article>

      <article class="diy-item reveal">
        <span class="diy-num" aria-hidden="true">3</span>
        <div>
          <span class="diy-tag">For Divorced, Single Parents, Widows & Widowers</span>
          <h3 class="h4">Single But Strong</h3>
          <p>This program provides support to single parents, divorced individuals, and young widows/widowers. It offers guidance on living a purposeful, dignified life and prepares those who wish to remarry.</p>
        </div>
      </article>

      <article class="diy-item reveal">
        <span class="diy-num" aria-hidden="true">4</span>
        <div>
          <span class="diy-tag">Parenting Skills & Childcare</span>
          <a href="shop.php">
            <h3 class="h4">Logics of Parenting</h3>
          </a>
          <p>This course equips parents and caregivers with biblical parenting skills, helping them raise children with strong moral and spiritual foundations.</p>
        </div>
      </article>

      <article class="diy-item reveal">
        <span class="diy-num" aria-hidden="true">5</span>
        <div>
          <span class="diy-tag">For Ministers, Workers & Community Leaders</span>
          <h3 class="h4">Marriage Leadership</h3>
          <p>This class is tailored to community leaders and ministers, helping them develop the skills needed to counsel and lead others in marriage and family matters.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- OUR MESSAGE / MANIFESTO -->
<section class="section section-white" aria-labelledby="messageTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Our Message</p>
        <h2 id="messageTitle">A Happy and Functional Marriage is the Foundation of Church & Society</h2>
        <div class="prose">
          <p class="lead text-forest-900 fw-semibold">
            We believe that a happy and functional marriage is the foundation of a happy and functional church and society.
          </p>
          <p>
            We encourage individuals to work on themselves and their marriages, as only they can bring about the change needed for a fulfilling life. No matter how long you’ve been married, there is always a higher marital life to strive for, just as there is always a higher faith experience to pursue.
          </p>
          <p>
            Our resources, including <a href="<?= h(url('product.php?slug=the-understanding-of-marriage')) ?>" class="text-forest fw-bold">The Understanding of Marriage</a> and <a href="<?= h(url('product.php?slug=love-portion')) ?>" class="text-forest fw-bold">Love Portion</a>, are designed to provide you with the knowledge and insights needed to strengthen your marriage and family life. We pray that God opens your eyes, grants you a better perspective and understanding, and gives you the willingness to abide by Divine Principles.
          </p>
        </div>
        <div class="mt-4">
          <a class="btn btn-hmi-green" href="<?= h(url('shop.php')) ?>"><i class="bi bi-journal-bookmark-fill me-1"></i> Explore Our Books in the Shop</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <figure class="photo-frame mb-0" style="margin:0">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <img src="<?= h(asset('img/live/dfgdf.jpg')) ?>" alt="A strengthened Christian family" class="w-100 rounded-4 shadow object-fit-cover" style="aspect-ratio: 1/1;" loading="lazy">
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- OUR ERNEST APPEAL -->
<section class="section" aria-labelledby="appealTitle">
  <div class="container">
    <div class="appeal-panel reveal p-5 rounded-4 shadow" style="background: linear-gradient(135deg, var(--forest-900), var(--forest-950)); color: #fff;">
      <p class="eyebrow eyebrow-light">Our Ernest Appeal</p>
      <h2 id="appealTitle" class="text-white">God Wants to Raise Kingdom Managers and Administrators</h2>
      <p class="lead text-white-50">
        Marriage is not just for the individual’s enjoyments. God has derivative interest in our marriage. <b>Malachi 2:15; Genesis 1:28</b>. As itinerant missionaries, we wish to appeal to you ministers, leaders of communities, NGOs and institutions to partner with us. Consider these:
      </p>

      <ul class="appeal-list mt-4 mb-4">
        <li>
          <i class="bi bi-exclamation-triangle-fill text-gold" aria-hidden="true"></i>
          <span>There are so much abuses, violence in many homes to which the luster of marriage no more, leading to disinterest of the younger generation.</span>
        </li>
        <li>
          <i class="bi bi-people-fill text-gold" aria-hidden="true"></i>
          <span>The restive youths are children of some unhappy folks.</span>
        </li>
        <li>
          <i class="bi bi-building-fill-exclamation text-gold" aria-hidden="true"></i>
          <span>The vagrant destitutes that shelter at bus stops, under bridges were siblings and parents of some folks. All these people are mostly products from dysfunctional marriages/families.</span>
        </li>
        <li>
          <i class="bi bi-tools text-gold" aria-hidden="true"></i>
          <span><strong>There is no trash in marriage. What’s damaged should be fixed.</strong></span>
        </li>
        <li>
          <i class="bi bi-shield-fill-check text-gold" aria-hidden="true"></i>
          <span>Society will be safe for all if we have more healthy families.</span>
        </li>
      </ul>

      <p class="appeal-close text-white-50 mb-4 fs-5" style="border-top: 1px solid rgba(255,255,255,0.15); padding-top: 1.5rem;">
        We teach the secrets of healthy and blissful marriage, imparting peace and harmony to troubled homes. It is God's desire to have every home happy because all the families of the earth belong to Him.
      </p>

      <div class="d-flex flex-wrap gap-3">
        <a class="btn btn-hmi-red btn-lg" href="<?= h(url('community.php')) ?>"><i class="bi bi-people me-1"></i> Partner With Us as Vision Partner</a>
        <a class="btn btn-outline-light btn-lg" href="<?= h(url('counseling.php#request')) ?>"><i class="bi bi-calendar-check me-1"></i> Book for Counseling</a>
      </div>
    </div>
  </div>
</section>

<!-- CALL TO ACTION BAND -->
<section class="section section-forest text-center cta-band" aria-labelledby="aboutCtaTitle">
  <div class="container">
    <p class="eyebrow eyebrow-light justify-content-center">Come As You Are</p>
    <h2 id="aboutCtaTitle" class="text-white">Come as you are. Leave with hope.</h2>
    <p class="mx-auto lead" style="color:#cfe3d9; max-width: 650px;">
      Whether your marriage needs a repair, guidance for in-laws, or a refreshing deeper intimacy, God has a divine answer for your home.
    </p>
    <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
      <a class="btn btn-hmi-red btn-lg" href="<?= h(url('counseling.php#request')) ?>">Book for Counseling</a>
      <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('contact.php')) ?>">Contact the Ministry</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
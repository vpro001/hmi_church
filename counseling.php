<?php
$page_key   = 'counseling';
$page_title = 'Marriage Counseling';
$page_desc  = 'Confidential, faith-based marriage and family counseling in Rivers State, Nigeria. Personalized sessions, experienced counselors and biblical guidance.';
$page_path  = 'counseling.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'Faith-based Marriage Counseling';
$hero_sub   = 'Personal, confidential sessions that bring biblical wisdom together with practical help for your relationship.';
require __DIR__ . '/includes/page-hero.php';

$f   = $flash ?? null;
$err = $f['errors'] ?? [];
?>

<!-- HOW OUR COUNSELING SERVICES WORK -->
<section class="section pt-5" aria-labelledby="howItWorksTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">How Our Counseling Services Work</p>
      <h2 id="howItWorksTitle">A Proven Three-Stage Process Rooted in Faith & Care</h2>
      <p class="lead">We are a religious organization and espouse the entire tenets of the Christian faith. The Bible has the final say.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-md-4 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm text-center">
          <div class="icon-chip mx-auto mb-3" style="width:64px;height:64px;font-size:1.6rem">
            <i class="bi bi-chat-quote-fill" aria-hidden="true"></i>
          </div>
          <span class="badge-hmi mb-2">Stage 01</span>
          <h3 class="h5 mb-2">Initial Consultation</h3>
          <p class="text-muted mb-0">Discuss your situation and goals with a trained and ordained counselor to create a tailored, confidential plan.</p>
        </div>
      </div>

      <div class="col-md-4 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm text-center">
          <div class="icon-chip green mx-auto mb-3" style="width:64px;height:64px;font-size:1.6rem">
            <i class="bi bi-calendar2-heart-fill" aria-hidden="true"></i>
          </div>
          <span class="badge-hmi mb-2">Stage 02</span>
          <h3 class="h5 mb-2">Custom Sessions</h3>
          <p class="text-muted mb-0">Engage in regular, structured sessions designed to address your specific marital and family needs.</p>
        </div>
      </div>

      <div class="col-md-4 reveal">
        <div class="hmi-card h-100 p-4 border-0 shadow-sm text-center">
          <div class="icon-chip red mx-auto mb-3" style="width:64px;height:64px;font-size:1.6rem">
            <i class="bi bi-shield-fill-check" aria-hidden="true"></i>
          </div>
          <span class="badge-hmi mb-2">Stage 03</span>
          <h3 class="h5 mb-2">Follow-up & Support</h3>
          <p class="text-muted mb-0">Receive ongoing spiritual support, practical homework, and resources to maintain your relationship's lifelong growth and prayer.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- THE COUNSELLOR SECTION -->
<section class="section section-cream2" aria-labelledby="theCounsellorTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal">
        <figure class="photo-frame mb-0" style="margin:0">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <img src="<?= h(asset('img/live/img-16.jpg')) ?>" alt="HMI Marriage Counselor" class="img-fluid rounded-4 shadow" loading="lazy">
          <figcaption class="photo-badge">
            <span class="n"><i class="bi bi-shield-check"></i></span>
            <span class="l">Confidential & Vertical</span>
          </figcaption>
        </figure>
      </div>

      <div class="col-lg-7 reveal">
        <p class="eyebrow">The Counsellor</p>
        <h2 id="theCounsellorTitle">There’s safety when you’re surrounded by many counselors</h2>
        <span class="scripture mb-3 d-inline-block"><i class="bi bi-bookmark-star-fill text-gold me-1"></i> Proverbs 11:14 &middot; Proverbs 24:6</span>
        <div class="prose mt-2">
          <p class="lead fw-semibold text-forest-900">
            There’s safety when you’re surrounded by many counselors [advisers], so says the Bible. This is true. However, all the people that give you counsel are not counselors!
          </p>
          <p>
            A counselor is one called, trained and ordained to be a conduit and mouthpiece in a specific field. We have a team of counselors, drawn from all walks of life with practical experience. Their integrity, morals and dependableness are vouched for.
          </p>
          <p>
            We apply the praxis of counseling and teaching eclectically, so as to deliver and guide our client to their desired destination in real time. We are not judgmental, gender biased, sectarian, or socially prejudiced.
          </p>
          <p>
            We are empathic and conscientious and never back off until the desired result is achieved. We handle your matter confidential and vertically. <em>God sent His word and they get healed!</em>
          </p>
        </div>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a class="btn btn-hmi-red btn-lg" href="#request"><i class="bi bi-calendar-plus me-1"></i> Book a Session</a>
          <a class="btn btn-outline-forest btn-lg" href="<?= h(whatsapp_url('Hello HMI, I would like to book a marriage counseling appointment.')) ?>" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp Helpline
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MAIN BOOKING & GUIDELINES GRID -->
<section class="section" id="request" aria-labelledby="bookingTitle">
  <div class="container">
    <div class="row g-5">
      
      <!-- LEFT COLUMN: RULES & BANKING -->
      <div class="col-lg-5 reveal">
        
        <!-- CONSULTATION FEE & BANK CARD -->
        <div class="card border-0 rounded-4 shadow-sm p-4 mb-4" style="background: linear-gradient(135deg, var(--forest-900), var(--forest-950)); color: #fff;">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">Consultation Fee</span>
            <span class="fs-4 fw-bold text-gold" id="feeDisplay">₦17,500 / ₦30,000</span>
          </div>
          <h3 class="h5 text-white mb-2">Appointment & Consultation Fee</h3>
          <p class="small text-white-50 mb-3">
            This Appointment/Consultation Form fee is <strong>₦17,500 for a single person</strong> and <strong>₦30,000 for a couple</strong>, payable in favour of <strong>Healing My-Marriage Int’l</strong>. This payment is what completes your registration before appointment will be secured.
          </p>
          
          <div class="p-3 rounded-3 mb-3" style="background: rgba(255,255,255,0.08); border: 1px dashed rgba(212,160,23,0.4);">
            <div class="small text-gold text-uppercase fw-semibold mb-1" style="letter-spacing:1px">Official Bank Account</div>
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <strong class="d-block text-white fs-5 font-monospace">2305613200</strong>
                <span class="small text-white-50">United Bank for Africa (UBA)</span>
              </div>
              <button type="button" class="btn btn-sm btn-outline-gold" onclick="navigator.clipboard.writeText('2305613200'); alert('Account number 2305613200 copied to clipboard!');">
                <i class="bi bi-clipboard me-1"></i> Copy
              </button>
            </div>
            <div class="small text-white-50 mt-2">Account Name: <strong>Healing My-Marriage Int’l</strong></div>
          </div>

          <div class="d-flex align-items-center gap-2 small text-white-50">
            <i class="bi bi-info-circle text-gold fs-5"></i>
            <span>After payment, share proof via WhatsApp to <strong>+234 911 415 5000</strong> or email us counselling@healingmymarriage.org and then submit the form beside.</span>
          </div>
        </div>

        <!-- 6 OFFICIAL RULES -->
        <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-file-earmark-check-fill text-gold fs-4"></i>
            <h3 class="h5 mb-0" style="font-family:var(--font-display);color:var(--forest-900);">Consultation Guidelines & Rules</h3>
          </div>
          <p class="small text-muted mb-4">Please review our foundational standards before booking:</p>

          <ol class="list-unstyled d-grid gap-3 mb-0 small">
            <li class="d-flex gap-2">
              <span class="badge bg-forest-subtle text-forest rounded-circle p-2 flex-shrink-0" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:700">1</span>
              <div><strong>Faith Foundation:</strong> We are a religious organization and espouse the entire tenets of the Christian faith. The Bible has the final say.</div>
            </li>
            <li class="d-flex gap-2">
              <span class="badge bg-forest-subtle text-forest rounded-circle p-2 flex-shrink-0" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:700">2</span>
              <div><strong>Counsel & Suggestive Actions:</strong> We counsel and proffer suggestive course of actions based on what the counselee tells us, the condition in which they came with, by our professional experience and the leading of the Holy Spirit. We are in no capacity to coerce information and cannot be held by Law privy to secrets, materials/properties or classified information. We are not liable to any action taking by the counselee; whether emanating from misinterpretations of our advice or otherwise.</div>
            </li>
            <li class="d-flex gap-2">
              <span class="badge bg-forest-subtle text-forest rounded-circle p-2 flex-shrink-0" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:700">3</span>
              <div><strong>Electronic Recording:</strong> Engagement may be recorded electronically for HMI databank.</div>
            </li>
            <li class="d-flex gap-2">
              <span class="badge bg-forest-subtle text-forest rounded-circle p-2 flex-shrink-0" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:700">4</span>
              <div><strong>Confidential Privacy:</strong> Your privacy is protected as information received from you is deemed privileged and cannot be made public. Except where it posed proven danger to the public.</div>
            </li>
            <li class="d-flex gap-2">
              <span class="badge bg-forest-subtle text-forest rounded-circle p-2 flex-shrink-0" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:700">5</span>
              <div><strong>Study Materials:</strong> For this service a fee may be charged and you are by our rule to purchase some of our recommended books and other teaching materials to help your situation.</div>
            </li>
            <li class="d-flex gap-2">
              <span class="badge bg-forest-subtle text-forest rounded-circle p-2 flex-shrink-0" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-weight:700">6</span>
              <div><strong>Strict Confidentiality:</strong> You received counsel to the best of our knowledge and confidence. You are by our rule prohibited to broadcast the contents of our counsels.</div>
            </li>
          </ol>
        </div>

      </div>

      <!-- RIGHT COLUMN: APPOINTMENT FORM -->
      <div class="col-lg-7 reveal">
        <div class="form-card shadow-sm border-0 rounded-4 p-4 p-md-5 bg-white">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="eyebrow mb-0">Online Registration</span>
            <span class="badge bg-forest text-gold px-3 py-1 rounded-pill small">Form Fee: ₦<span id="formfee2"></span></span>
          </div>
          <h2 class="h3 mb-2" id="bookingTitle" style="font-family:var(--font-display);">Book a Counseling Session With Us</h2>
          <p class="form-privacy text-muted mb-4">Share only what you are comfortable with. All submissions are treated with strict confidentiality under our privileged pastoral care.</p>

          <form action="<?= h(url('actions/counseling.php')) ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold">I am coming as</label>
                <div class="d-flex gap-3 flex-wrap">
                  <label class="card-select <?= (old($f,'client_type') ?: 'Single') === 'Single' ? 'active' : '' ?>" style="cursor:pointer;border:2px solid #dee2e6;border-radius:.5rem;padding:1rem 1.5rem;flex:1;min-width:140px;text-align:center">
                    <input type="radio" name="client_type" id="cli_type" value="Single" class="d-none"<?= (old($f,'client_type') ?: 'Single') === 'Single' ? ' checked' : '' ?>>
                    <i class="bi bi-person fs-3 d-block mb-1"></i>
                    <span class="fw-semibold">Single</span>
                  </label>
                  <label class="card-select <?= old($f,'client_type') === 'Couple' ? 'active' : '' ?>" style="cursor:pointer;border:2px solid #dee2e6;border-radius:.5rem;padding:1rem 1.5rem;flex:1;min-width:140px;text-align:center">
                    <input type="radio" name="client_type" id="cli_type2" value="Couple" class="d-none"<?= old($f,'client_type') === 'Couple' ? ' checked' : '' ?>>
                    <i class="bi bi-people fs-3 d-block mb-1"></i>
                    <span class="fw-semibold">Couple</span>
                  </label>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="c_name">Your Full Name <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['name']) ? ' is-invalid' : '' ?>" id="c_name" name="name" type="text" required maxlength="100" autocomplete="name" placeholder="First and last name" value="<?= old($f, 'name') ?>">
                <?php if (isset($err['name'])): ?><div class="invalid-feedback d-block"><?= h($err['name']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="c_partner">Spouse or Partner's Name</label>
                <input class="form-control" id="c_partner" name="partner" type="text" maxlength="100" placeholder="If applicable" value="<?= old($f, 'partner') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="c_email">Email Address <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['email']) ? ' is-invalid' : '' ?>" id="c_email" name="email" type="email" required maxlength="150" autocomplete="email" placeholder="name@example.com" value="<?= old($f, 'email') ?>">
                <?php if (isset($err['email'])): ?><div class="invalid-feedback d-block"><?= h($err['email']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="c_phone">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['phone']) ? ' is-invalid' : '' ?>" id="c_phone" name="phone" type="tel" required maxlength="30" autocomplete="tel" placeholder="+234 ..." value="<?= old($f, 'phone') ?>">
                <?php if (isset($err['phone'])): ?><div class="invalid-feedback d-block"><?= h($err['phone']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="c_status">Your Situation</label>
                <select class="form-select" id="c_status" name="status">
                  <option value="">Select situation...</option>
                  <?php foreach (['Married','Engaged or preparing for marriage','Separated','Seeking guidance for someone else','Minister or church leader','Single preparing for marriage','Other'] as $o): ?>
                    <option<?= old($f, 'status') === $o ? ' selected' : '' ?>><?= h($o) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="c_topic">Main Area of Concern</label>
                <select class="form-select" id="c_topic" name="topic">
                  <option value="">Select topic...</option>
                  <?php foreach (['Communication & Misunderstanding','Trust and Forgiveness','Finances & Provision','In-laws & Extended Family','Parenting & Childcare','Emotional Intimacy & Romance','Spiritual Growth Together','Pre-marital Preparation','Crisis Intervention','Other'] as $o): ?>
                    <option<?= old($f, 'topic') === $o ? ' selected' : '' ?>><?= h($o) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold" for="c_mode">Preferred Mode of Meeting</label>
                <select class="form-select" id="c_mode" name="mode">
                  <option value="">Select preferred mode...</option>
                  <?php foreach (['In person (Mercyland Central / Diamond Estate, Rivers State)','Direct Phone Call','Video Call (Zoom / WhatsApp)','No preference'] as $o): ?>
                    <option<?= old($f, 'mode') === $o ? ' selected' : '' ?>><?= h($o) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold" for="c_msg">Briefly, What Would You Like Help With?</label>
                <textarea class="form-control" id="c_msg" name="message" rows="5" maxlength="1500" placeholder="Please describe your situation briefly..."><?= old($f, 'message') ?></textarea>
                <div class="form-text">Optional. You can share further confidential details when we connect.</div>
              </div>

              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input<?= isset($err['consent']) ? ' is-invalid' : '' ?>" type="checkbox" id="c_consent" name="consent" value="1" required>
                  <label class="form-check-label small" for="c_consent">
                    I agree to the HMI Consultation Guidelines and authorize Healing My-Marriage International to contact me regarding this appointment. See <a href="<?= h(url('privacy.php')) ?>" target="_blank">Privacy Policy</a>.
                  </label>
                  <?php if (isset($err['consent'])): ?><div class="invalid-feedback d-block"><?= h($err['consent']) ?></div><?php endif; ?>
                </div>
              </div>

              <div class="col-12 pt-2">
                <button class="btn btn-hmi-red btn-lg w-100 py-3 fw-bold" type="submit">
                  <i class="bi bi-send-check me-2"></i> Submit Counseling Appointment Request
                </button>
              </div>

              <div class="col-12 text-center">
                <span class="small text-muted">
                  Prefer direct phone booking? Call our counseling desk at <a href="tel:+2347042226633" class="text-forest fw-semibold">+234 704 222 6633</a> or <a href="tel:+2348181798886" class="text-forest fw-semibold">+234 818 179 8886</a>.
                </span>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>

  <script>
    const fees = {single: "₦17,500", couple: "₦30,000"};

    function updateCounselFee(){
      const checked = document.querySelector('input[name="client_type"]:checked');
      const formFee2 = document.getElementById("formfee2");
      const feeDisplay = document.getElementById("feeDisplay");
      if(checked && fees[checked.value.toLowerCase()]){
        const fee = fees[checked.value.toLowerCase()];
        formFee2.textContent = fee.replace("₦","");
        feeDisplay.textContent = fee;
      } else {
        formFee2.textContent = "";
        feeDisplay.textContent = "₦17,500 / ₦30,000";
      }
    }
    document.addEventListener('DOMContentLoaded', updateCounselFee);
  </script>

</section>

<!-- FREQUENTLY ASKED QUESTIONS -->
<section class="section section-white" aria-labelledby="faqTitle">
  <div class="container" style="max-width:860px">
    <div class="section-head center reveal">
      <p class="eyebrow">Counseling Questions</p>
      <h2 id="faqTitle">Frequently Asked Questions</h2>
      <p class="lead">Answers to common questions before reaching out.</p>
    </div>
    <div class="accordion reveal" id="faq">
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq0" aria-expanded="true" aria-controls="faq0">Is what I share kept confidential and private?</button></h3>
        <div id="faq0" class="accordion-collapse collapse show" data-bs-parent="#faq"><div class="accordion-body">Yes. Your privacy is protected as information received from you is deemed privileged and cannot be made public, except where it poses a proven danger to the public. All counselors are bound by high moral and spiritual standards.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">Do both spouses need to attend counseling together?</button></h3>
        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Many couples come together, but you are welcome to start on your own. A counselor can advise on the best biblical and practical way forward once you describe your situation.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">What if our marriage is currently in severe crisis or separation?</button></h3>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Please reach out immediately. There is no trash in marriage &mdash; what is damaged can be healed and refixed through Christ. If you or anyone in your household is in physical danger, please contact local authorities or emergency services first.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">Is the counseling rooted in the Christian faith?</button></h3>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Yes. We are a religious organization and espouse the entire tenets of the Christian faith. The Bible has the final say. We apply eclectic teaching and practical experience to guide couples into divine order.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">What is the consultation fee and how do I pay?</button></h3>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">The Appointment/Consultation Form fee is <strong>₦17,500 for a single person</strong> and <strong>₦30,000 for a couple</strong>, payable to Healing My-Marriage Int’l, Account: 2305613200, United Bank for Africa (UBA). Payment completes your registration and secures your session.</div></div>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.card-select').forEach(function(l){
  l.addEventListener('click',function(){
    document.querySelectorAll('.card-select').forEach(function(x){x.classList.remove('active');x.style.borderColor='#dee2e6';});
    l.classList.add('active');l.style.borderColor='var(--bs-primary,#0d6efd)';
    l.querySelector('input').checked=true;
    if(typeof updateCounselFee === 'function'){ updateCounselFee(); }
  });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
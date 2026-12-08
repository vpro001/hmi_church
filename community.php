<?php
$page_key   = 'community';
$page_title = 'Community & Partners';
$page_desc  = 'Partner with Healing My-Marriage International. Join our community of vision partners and dedicated stakeholders building nations out of marriages.';
$page_path  = 'community.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'Community & Partners';
$hero_sub   = 'Joining hands with vision partners and dedicated stakeholders to restore marriages and build nations.';
require __DIR__ . '/includes/page-hero.php';

$f   = $flash ?? null;
$err = $f['errors'] ?? [];
?>

<!-- COMMUNITY INTRO -->
<section class="section pt-5" aria-labelledby="commIntroTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Community & Covenant</p>
        <h2 id="commIntroTitle">We are building nations out of marriages</h2>
        <div class="prose">
          <p class="lead">At Healing My-Marriage International Ministry (HMI), we believe that healthy families are not built in isolation &mdash; they thrive within a strong, supportive, and faith-filled community.</p>
          <p>Our Community brings together committed couples, singles, ministry leaders, and professionals dedicated to standing against family breakdown. Whether you are called to support financially as an <strong>HMI & I Partner</strong> or serve actively on the ground as a <strong>Stakeholder</strong>, there is a place for you in this divine assignment.</p>
        </div>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a class="btn btn-hmi-red btn-lg" href="#join"><i class="bi bi-people-fill me-1"></i> Become a Partner</a>
          <a class="btn btn-outline-forest btn-lg lh-lg" href="#giving"><i class="bi bi-bank2 me-1"></i> Giving Details</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <figure class="photo-frame mb-0" style="margin:0">
          <span class="corner tl" aria-hidden="true"></span>
          <span class="corner br" aria-hidden="true"></span>
          <img src="<?= h(asset('img/live/img-11.jpg')) ?>" alt="HMI community gathering" class="img-fluid rounded-4 shadow" loading="lazy">
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- THE TWO PILLARS OF OUR COMMUNITY -->
<section class="section section-cream2" aria-labelledby="pillarsTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Partners & Stakeholders</p>
      <h2 id="pillarsTitle">Two ways to serve the vision</h2>
      <p class="lead">Every mission requires faithful visionaries and hands-on workers. Together, we keep the work of marriage restoration moving forward.</p>
    </div>

    <div class="row g-4">
      <!-- HMI & I PARTNERS -->
      <div class="col-lg-6 reveal">
        <div class="hmi-card h-100 p-4 p-md-5">
          <div class="icon-chip"><i class="bi bi-heart-fill" aria-hidden="true"></i></div>
          <p class="eyebrow mb-1">Vision Partners</p>
          <h3 class="h3 mb-3" style="font-family:var(--font-display);">HMI & I (Partners)</h3>
          <p class="lead text-forest-950 mb-3">Partners who share the heartbeat of HMI and invest to keep the mission alive.</p>
          <div class="prose mb-4">
            <p>These are Partners who share the vision of HMI. They invest money and other resources to keep HMI programs and missions going. They supervise HMI missions and operations, ensuring that the work reaches every community in need.</p>
            <p class="mb-0">Partners are eligible nominees to the <strong>Supervisory Council</strong>, providing stewardship, spiritual counsel, and strategic oversight.</p>
          </div>
          <ul class="checklist mt-auto pt-3 border-top">
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span>Financial & resource investment</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span>Supervision of HMI missions and operations</span></li>
            <li><i class="bi bi-check-circle-fill text-gold" aria-hidden="true"></i><span>Nominees to the Supervisory Council</span></li>
          </ul>
        </div>
      </div>

      <!-- STAKEHOLDERS -->
      <div class="col-lg-6 reveal">
        <div class="hmi-card h-100 p-4 p-md-5">
          <div class="icon-chip green"><i class="bi bi-tools" aria-hidden="true"></i></div>
          <p class="eyebrow mb-1">Workers Committee</p>
          <h3 class="h3 mb-3" style="font-family:var(--font-display);">Stakeholders</h3>
          <p class="lead text-forest-950 mb-3">Dedicated volunteers who ensure our engagements, outreaches and events run hitch-free.</p>
          <div class="prose mb-4">
            <p>These are the workers committee. These dedicated people ensure we have hitch-free engagements across all our seminars, conferences, and community meetings.</p>
            <p class="mb-0">They organize and set up our event venues, promote and advertise our meetings and literary products, and serve with love and excellence as personnel at all ministry functions.</p>
          </div>
          <ul class="checklist mt-auto pt-3 border-top">
            <li><i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i><span>Venue setup & technical logistics</span></li>
            <li><i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i><span>Promoting meetings, literature & events</span></li>
            <li><i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i><span>Service personnel & hospitality at functions</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BENEFITS OF PARTNERSHIP (100% METRICS) -->
<section class="section section-white" aria-labelledby="benefitsTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Our Commitment to You</p>
      <h2 id="benefitsTitle">Benefits of Partnership</h2>
      <p class="lead">When you stand with Healing My-Marriage International, you receive our complete commitment in ministry, prayer, and personal growth.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="commitment-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4><i class="bi bi-journal-bookmark-fill"></i> Ministry Materials</h4>
            <span class="badge bg-forest text-white px-2 py-1 rounded-pill small">100% Access</span>
          </div>
          <p>Full access to all ministry books, teachings, audio/video guides, and digital library resources.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 reveal">
        <div class="commitment-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4><i class="bi bi-mortarboard-fill"></i> Training & Mentorship</h4>
            <span class="badge bg-forest text-white px-2 py-1 rounded-pill small">100% Free</span>
          </div>
          <p>Specialized DIY training sessions, family leadership workshops, and personal mentorship.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 reveal">
        <div class="commitment-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4><i class="bi bi-shield-check"></i> Spiritual Coverage</h4>
            <span class="badge bg-forest text-white px-2 py-1 rounded-pill small">100% Covered</span>
          </div>
          <p>Continuous prayer cover and pastoral intercession for your marriage, children, and personal life.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 reveal">
        <div class="commitment-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4><i class="bi bi-chat-heart-fill"></i> Counseling Support</h4>
            <span class="badge bg-forest text-white px-2 py-1 rounded-pill small">100% Free</span>
          </div>
          <p>Priority confidential sessions with qualified ministry counselors for you and your spouse.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 reveal">
        <div class="commitment-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4><i class="bi bi-diagram-3-fill"></i> Fellowship & Network</h4>
            <span class="badge bg-forest text-white px-2 py-1 rounded-pill small">100% Connected</span>
          </div>
          <p>Meaningful networking with godly couples, Christian professionals, and leaders across Nigeria.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 reveal">
        <div class="commitment-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h4><i class="bi bi-award-fill"></i> Decision Council</h4>
            <span class="badge bg-forest text-white px-2 py-1 rounded-pill small">100% Voice</span>
          </div>
          <p>Opportunity to participate in policy and decision-making through the Supervisory Council.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BANK DETAILS FOR GIVING & PARTNERSHIP -->
<section class="section section-cream2" id="giving" aria-labelledby="givingTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Financial Partnership</p>
        <h2 id="givingTitle">Support the work of marital healing</h2>
        <p class="lead">Your giving funds counseling outreach to struggling families, youth initiatives, and publication of marriage literature across Rivers State and beyond.</p>
        
        <div class="card border-0 shadow rounded-4 p-4 p-md-4 mt-4 bg-white">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="icon-chip m-0"><i class="bi bi-bank2"></i></div>
            <div>
              <h3 class="h5 mb-0 text-forest-950">Official Ministry Bank Account</h3>
              <small class="text-muted">United Bank for Africa (UBA)</small>
            </div>
          </div>
          <div class="bg-light p-3 rounded-3 mb-3 border">
            <div class="d-flex justify-content-between py-1 border-bottom">
              <span class="text-muted">Account Name:</span>
              <strong class="text-forest-950">Healing My-Marriage Int’l</strong>
            </div>
            <div class="d-flex justify-content-between py-1 border-bottom">
              <span class="text-muted">Account Number:</span>
              <strong class="text-danger fs-5" style="letter-spacing:1px">2305613200</strong>
            </div>
            <div class="d-flex justify-content-between py-1">
              <span class="text-muted">Bank Name:</span>
              <strong class="text-forest-950">United Bank for Africa (UBA)</strong>
            </div>
          </div>
          <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1 text-gold"></i> Please use your name or phone number as transfer reference so our office can acknowledge your support.</p>
        </div>
      </div>

      <!-- JOIN / APPLICATION FORM -->
      <div class="col-lg-6 reveal" id="join">
        <div class="form-card">
          <h2 class="h3 mb-2">Become a Partner or Stakeholder</h2>
          <p class="form-privacy mb-4">Complete this form to register your interest in joining our community. Our office will contact you directly.</p>
          
          <form action="<?= h(url('actions/contact.php')) ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="Partnership or invitation">
            
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold">I wish to join as <span class="text-danger">*</span></label>
                <div class="d-flex gap-2 flex-wrap">
                  <?php
                  $cats = [
                    ['val'=>'HMI & I Vision Partner','icon'=>'bi-heart-fill','label'=>'Vision Partner'],
                    ['val'=>'Stakeholder Volunteer','icon'=>'bi-tools','label'=>'Stakeholder'],
                    ['val'=>'Both Partner and Stakeholder','icon'=>'bi-people-fill','label'=>'Both'],
                    ['val'=>'General Community Inquiry','icon'=>'bi-chat-dots','label'=>'General Inquiry'],
                  ];
                  foreach ($cats as $c): ?>
                  <label class="card-select <?= old($f,'subject')===$c['val'] || (old($f,'subject')==='' && $c['val']==='HMI & I Vision Partner') ? 'active' : '' ?>" style="cursor:pointer;border:2px solid #dee2e6;border-radius:.5rem;padding:.75rem 1rem;flex:1;min-width:110px;text-align:center">
                    <input type="radio" name="subject" value="<?= h($c['val']) ?>" class="d-none"<?= old($f,'subject')===$c['val'] || (old($f,'subject')==='' && $c['val']==='HMI & I Vision Partner') ? ' checked' : '' ?>>
                    <i class="bi <?= $c['icon'] ?> fs-4 d-block mb-1"></i>
                    <span class="small fw-semibold"><?= h($c['label']) ?></span>
                  </label>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="part_name">Full Name <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['name']) ? ' is-invalid' : '' ?>" id="part_name" name="name" type="text" required maxlength="100" autocomplete="name" value="<?= old($f, 'name') ?>">
                <?php if (isset($err['name'])): ?><div class="invalid-feedback d-block"><?= h($err['name']) ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="part_phone">Phone / WhatsApp <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['phone']) ? ' is-invalid' : '' ?>" id="part_phone" name="phone" type="tel" required maxlength="30" autocomplete="tel" value="<?= old($f, 'phone') ?>">
                <?php if (isset($err['phone'])): ?><div class="invalid-feedback d-block"><?= h($err['phone']) ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <label class="form-label" for="part_email">Email Address <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['email']) ? ' is-invalid' : '' ?>" id="part_email" name="email" type="email" required maxlength="150" autocomplete="email" value="<?= old($f, 'email') ?>">
                <?php if (isset($err['email'])): ?><div class="invalid-feedback d-block"><?= h($err['email']) ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <label class="form-label" for="part_msg">Tell us a little about yourself or your church/organization</label>
                <textarea class="form-control<?= isset($err['message']) ? ' is-invalid' : '' ?>" id="part_msg" name="message" rows="4" maxlength="1500" placeholder="How would you like to partner with Healing My-Marriage International?"><?= old($f, 'message') ?></textarea>
                <?php if (isset($err['message'])): ?><div class="invalid-feedback d-block"><?= h($err['message']) ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <button class="btn btn-hmi-red btn-lg w-100" type="submit"><i class="bi bi-send-fill me-1"></i> Submit Partnership Request</button>
              </div>
            </div>
          </form>
        </div>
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
  });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>

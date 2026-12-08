<?php
$page_key   = 'donate';
$page_title = 'Donate';
$page_desc  = 'Partner with Healing My-Marriage International. Give to the ministry or support the founder, Rev. Ogboo Akujuobi.';
$page_path  = 'donate.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'Donate & Give';
$hero_sub   = 'Partner with Healing My-Marriage International to restore marriages and build nations.';
require __DIR__ . '/includes/page-hero.php';

$f   = $flash ?? null;
$err = $f['errors'] ?? [];
$old = $f['old'] ?? [];
?>
<!-- DONATE INTRO -->
<section class="section pt-5" aria-labelledby="donateIntroTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Give to God's Work</p>
        <h2 id="donateIntroTitle">Support the mission of marital healing</h2>
        <div class="prose">
          <p class="lead">Your giving sustains counseling outreach to struggling families, youth initiatives, and the publication of marriage literature across Rivers State and beyond.</p>
          <p>You may give to the ministry as a whole, or sow directly into the founder's work and personal ministry. Every gift is received with gratitude and acknowledged by our office.</p>
        </div>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a class="btn btn-hmi-red btn-lg" href="#giving"><i class="bi bi-bank2 me-1"></i> Giving Details</a>
          <a class="btn btn-outline-forest btn-lg" href="#donate"><i class="bi bi-heart-fill me-1"></i> Make a Donation</a>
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

<!-- BANK DETAILS -->
<section class="section section-cream2" id="giving" aria-labelledby="givingTitle">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Financial Partnership</p>
      <h2 id="givingTitle">Bank account details</h2>
      <p class="lead">Choose the account that matches where you want your gift to go.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-6 reveal">
        <div class="card border-0 shadow rounded-4 p-4 bg-white h-100">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="icon-chip m-0"><i class="bi bi-bank2"></i></div>
            <div>
              <h3 class="h5 mb-0 text-forest-950">Ministry Account</h3>
              <small class="text-muted">Healing My-Marriage International Ministry</small>
            </div>
          </div>
          <div class="bg-light p-3 rounded-3 mb-3 border">
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Account Name:</span><strong class="text-forest-950">Healing My-Marriage Int'l</strong></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Account Number:</span><strong class="text-danger fs-5" style="letter-spacing:1px">2305613200</strong></div>
            <div class="d-flex justify-content-between py-1"><span class="text-muted">Bank:</span><strong class="text-forest-950">United Bank for Africa (UBA)</strong></div>
          </div>
          <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1 text-gold"></i> Use your name or phone as transfer reference.</p>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="card border-0 shadow rounded-4 p-4 bg-white h-100">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="icon-chip m-0 green"><i class="bi bi-person-heart"></i></div>
            <div>
              <h3 class="h5 mb-0 text-forest-950">Founder's Account</h3>
              <small class="text-muted">Rev. Ogboo Akujuobi, PhD</small>
            </div>
          </div>
          <div class="bg-light p-3 rounded-3 mb-3 border">
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Account Name:</span><strong class="text-forest-950">Rev. Ogboo Akujuobi</strong></div>
            <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Account Number:</span><strong class="text-danger fs-5" style="letter-spacing:1px">0123456789</strong></div>
            <div class="d-flex justify-content-between py-1"><span class="text-muted">Bank:</span><strong class="text-forest-950">Guaranty Trust Bank (GTBank)</strong></div>
          </div>
          <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1 text-gold"></i> Use your name or phone as transfer reference.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- DONATION FORM -->
<section class="section" id="donate" aria-labelledby="donateFormTitle">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 reveal">
        <div class="form-card">
          <h2 class="h3 mb-2" id="donateFormTitle">Record your donation</h2>
          <p class="form-privacy mb-4">Let us know about your gift so we can acknowledge and pray with you.</p>
          <form action="<?= h(url('actions/donate.php')) ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="d_name">Full Name <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['name']) ? ' is-invalid' : '' ?>" id="d_name" name="name" type="text" required maxlength="100" value="<?= old($f, 'name') ?>">
                <?php if (isset($err['name'])): ?><div class="invalid-feedback d-block"><?= h($err['name']) ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="d_phone">Phone / WhatsApp</label>
                <input class="form-control" id="d_phone" name="phone" type="tel" maxlength="30" value="<?= old($f, 'phone') ?>">
              </div>
              <div class="col-12">
                <label class="form-label" for="d_email">Email Address <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['email']) ? ' is-invalid' : '' ?>" id="d_email" name="email" type="email" required maxlength="150" value="<?= old($f, 'email') ?>">
                <?php if (isset($err['email'])): ?><div class="invalid-feedback d-block"><?= h($err['email']) ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="d_recipient">Giving to <span class="text-danger">*</span></label>
                <select class="form-select<?= isset($err['recipient']) ? ' is-invalid' : '' ?>" id="d_recipient" name="recipient" required>
                  <option value=""<?= old($f,'recipient')===''?' selected':'' ?>>Choose recipient</option>
                  <option value="Ministry"<?= old($f,'recipient')==='Ministry'?' selected':'' ?>>Ministry (HMI)</option>
                  <option value="Founder"<?= old($f,'recipient')==='Founder'?' selected':'' ?>>Founder (Rev. Ogboo Akujuobi)</option>
                </select>
                <?php if (isset($err['recipient'])): ?><div class="invalid-feedback d-block"><?= h($err['recipient']) ?></div><?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="d_purpose">Purpose <span class="text-danger">*</span></label>
                <select class="form-select<?= isset($err['purpose']) ? ' is-invalid' : '' ?>" id="d_purpose" name="purpose" required>
                  <option value=""<?= old($f,'purpose')===''?' selected':'' ?>>Choose purpose</option>
                  <option value="General Support"<?= old($f,'purpose')==='General Support'?' selected':'' ?>>General Support</option>
                  <option value="Counseling Outreach"<?= old($f,'purpose')==='Counseling Outreach'?' selected':'' ?>>Counseling Outreach</option>
                  <option value="Youth Initiatives"<?= old($f,'purpose')==='Youth Initiatives'?' selected':'' ?>>Youth Initiatives</option>
                  <option value="Publications"<?= old($f,'purpose')==='Publications'?' selected':'' ?>>Publications / Literature</option>
                  <option value="Events & Seminars"<?= old($f,'purpose')==='Events & Seminars'?' selected':'' ?>>Events & Seminars</option>
                  <option value="Personal Ministry"<?= old($f,'purpose')==='Personal Ministry'?' selected':'' ?>>Personal Ministry (Founder)</option>
                </select>
                <?php if (isset($err['purpose'])): ?><div class="invalid-feedback d-block"><?= h($err['purpose']) ?></div><?php endif; ?>
              </div>
              <div class="col-12">
                <label class="form-label" for="d_amount">Amount (₦)</label>
                <input class="form-control" id="d_amount" name="amount" type="text" maxlength="60" placeholder="e.g. 10,000" value="<?= old($f, 'amount') ?>">
              </div>
              <div class="col-12">
                <label class="form-label" for="d_msg">Message / note</label>
                <textarea class="form-control" id="d_msg" name="message" rows="4" maxlength="2000" placeholder="Anything you'd like us to know"><?= old($f, 'message') ?></textarea>
              </div>
              <div class="col-12">
                <button class="btn btn-hmi-red btn-lg w-100" type="submit"><i class="bi bi-send-fill me-1"></i> Submit Donation Record</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

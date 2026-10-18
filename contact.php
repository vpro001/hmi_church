<?php
$page_key   = 'contact';
$page_title = 'Contact Us';
$page_desc  = 'Get in touch with Healing My-Marriage International in Rivers State, Nigeria for help, questions, prayer requests, counseling inquiries or ministry partnership.';
$page_path  = 'contact.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'Get in Touch With Us';
$hero_sub   = 'Get in touch for any kind of help and informations &mdash; we look forward to hearing from you.';
require __DIR__ . '/includes/page-hero.php';

$f   = $flash ?? null;
$err = $f['errors'] ?? [];
$subject_pref = clean_line($_GET['subject'] ?? '', 120);
$maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(SITE['maps_query']);
?>

<section class="section pt-5" aria-labelledby="contactTitle">
  <div class="container">
    
    <!-- INTRO STATEMENT FROM LIVE SITE -->
    <div class="text-center mb-5 reveal" style="max-width: 820px; margin-inline: auto;">
      <p class="eyebrow justify-content-center">We Are Here For You</p>
      <h2 id="contactTitle" class="display-6 mb-3" style="font-family:var(--font-display);">Get in touch for any kind of help and informations</h2>
      <p class="lead text-forest-900">
        If you are interested in learning more about our ministry, participating in our programs, or partnering with us in our mission, please contact us today. We look forward to building a stronger, more united community of believers, one marriage at a time.
      </p>
    </div>

    <div class="row g-5">
      
      <!-- LEFT COLUMN: AUTHENTIC CONTACT DETAILS -->
      <div class="col-lg-5 reveal">
        <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white h-100 d-flex flex-column">
          <h3 class="h4 mb-4 text-forest-900" style="font-family:var(--font-display);">Contact Information</h3>
          
          <ul class="contact-list d-grid gap-4 mb-4 list-unstyled">
            <!-- ADDRESS -->
            <li class="d-flex gap-3 align-items-start">
              <div class="icon-chip flex-shrink-0" style="width:48px;height:48px;font-size:1.2rem">
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
              </div>
              <div>
                <strong class="d-block text-forest-950 mb-1">Our Head Office Address</strong>
                <span class="text-muted small">Mercyland Central / Diamond Estate, Rivers State, Nigeria.</span>
              </div>
            </li>

            <!-- PHONE NUMBERS -->
            <li class="d-flex gap-3 align-items-start">
              <div class="icon-chip green flex-shrink-0" style="width:48px;height:48px;font-size:1.2rem">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
              </div>
              <div>
                <strong class="d-block text-forest-950 mb-1">Call for Help &amp; Inquiries</strong>
                <a href="tel:+2347042226633" class="text-decoration-none text-forest fw-semibold d-block small">+234 704 222 6633</a>
                <a href="tel:+2348181798886" class="text-decoration-none text-forest fw-semibold d-block small">+234 818 179 8886</a>
              </div>
            </li>

            <!-- EMAILS -->
            <li class="d-flex gap-3 align-items-start">
              <div class="icon-chip red flex-shrink-0" style="width:48px;height:48px;font-size:1.2rem">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
              </div>
              <div>
                <strong class="d-block text-forest-950 mb-1">Mail Us for Information</strong>
                <a href="mailto:info@healingmymarriage.org" class="text-decoration-none text-forest d-block small">info@healingmymarriage.org</a>
                <a href="mailto:askme@healingmymarriage.org" class="text-decoration-none text-forest d-block small">askme@healingmymarriage.org</a>
              </div>
            </li>

            <!-- WORKING HOURS -->
            <li class="d-flex gap-3 align-items-start">
              <div class="icon-chip stone flex-shrink-0" style="width:48px;height:48px;font-size:1.2rem">
                <i class="bi bi-clock-fill" aria-hidden="true"></i>
              </div>
              <div>
                <strong class="d-block text-forest-950 mb-1">Ministry Open Hours</strong>
                <span class="text-muted small d-block">Monday &ndash; Saturday: 8:00 am &ndash; 5:00 pm</span>
                <span class="badge bg-danger-subtle text-danger small mt-1">Sunday: CLOSED</span>
              </div>
            </li>
          </ul>

          <!-- WHATSAPP DIRECT HELPLINE CHIP -->
          <div class="p-3 rounded-3 mb-4 mt-auto" style="background: #e8f5e9; border: 1px solid #c8e6c9;">
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-whatsapp text-success fs-2"></i>
              <div>
                <strong class="d-block text-forest-950 small">Quick WhatsApp Helpline</strong>
                <span class="small text-muted">Direct pastoral messaging for urgent support.</span>
              </div>
              <a href="<?= h(whatsapp_url('Hello Healing My-Marriage International, I am reaching out from your website for assistance.')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-success ms-auto">
                Chat Now
              </a>
            </div>
          </div>

          <!-- GOOGLE MAPS CARD -->
          <a class="map-link d-block text-decoration-none p-3 rounded-3 text-white text-center" style="background: linear-gradient(135deg, var(--forest-900), var(--forest-950));" href="<?= h($maps) ?>" target="_blank" rel="noopener">
            <i class="bi bi-pin-map-fill text-gold fs-4"></i>
            <p class="h6 mt-2 mb-1 text-white">Find Us on Google Maps</p>
            <p class="small mb-0 text-white-50">Mercyland Central / Diamond Estate, Rivers State</p>
          </a>

        </div>
      </div>

      <!-- RIGHT COLUMN: CONTACT FORM -->
      <div class="col-lg-7 reveal" id="message">
        <div class="form-card shadow-sm border-0 rounded-4 p-4 p-md-5 bg-white">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="eyebrow mb-0">Send a Direct Message</span>
            <span class="badge bg-forest-subtle text-forest small">Responses within 24h</span>
          </div>
          <h2 class="h3 mb-2" style="font-family:var(--font-display);">We Are Ready to Serve You</h2>
          <p class="form-privacy text-muted mb-4">
            Use this form for general inquiries, church invitations, program participation or prayer requests. If you require formal marriage counseling, please use our <a href="<?= h(url('counseling.php#request')) ?>" class="text-forest fw-semibold">counseling booking form</a>.
          </p>

          <form action="<?= h(url('actions/contact.php')) ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="m_name">Your Name <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['name']) ? ' is-invalid' : '' ?>" id="m_name" name="name" type="text" required maxlength="100" autocomplete="name" placeholder="Full name" value="<?= old($f, 'name') ?>">
                <?php if (isset($err['name'])): ?><div class="invalid-feedback d-block"><?= h($err['name']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="m_email">Email Address <span class="text-danger">*</span></label>
                <input class="form-control<?= isset($err['email']) ? ' is-invalid' : '' ?>" id="m_email" name="email" type="email" required maxlength="150" autocomplete="email" placeholder="name@example.com" value="<?= old($f, 'email') ?>">
                <?php if (isset($err['email'])): ?><div class="invalid-feedback d-block"><?= h($err['email']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="m_phone">Phone / WhatsApp Number</label>
                <input class="form-control" id="m_phone" name="phone" type="tel" maxlength="30" autocomplete="tel" placeholder="+234 ..." value="<?= old($f, 'phone') ?>">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold" for="m_type">Inquiry Category</label>
                <select class="form-select" id="m_type" name="type">
                  <?php foreach (['General inquiry', 'Prayer request', 'Event registration', 'Ministry partnership or invitation', 'DIY Class registration', 'Books and digital resources', 'Other'] as $o): ?>
                    <option<?= (($f['old']['type'] ?? '') === $o || ($subject_pref !== '' && stripos($subject_pref, 'Registration') !== false && $o === 'Event registration')) ? ' selected' : '' ?>><?= h($o) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold" for="m_subject">Subject</label>
                <input class="form-control" id="m_subject" name="subject" type="text" maxlength="120" placeholder="Summary of your message" value="<?= old($f, 'subject', $subject_pref) ?>">
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold" for="m_msg">Your Message or Prayer Request <span class="text-danger">*</span></label>
                <textarea class="form-control<?= isset($err['message']) ? ' is-invalid' : '' ?>" id="m_msg" name="message" rows="6" required maxlength="2000" placeholder="Please write your message here..."><?= old($f, 'message') ?></textarea>
                <?php if (isset($err['message'])): ?><div class="invalid-feedback d-block"><?= h($err['message']) ?></div><?php endif; ?>
              </div>

              <div class="col-12 pt-2">
                <button class="btn btn-hmi-red btn-lg w-100 py-3 fw-bold" type="submit">
                  <i class="bi bi-send-fill me-2"></i> Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

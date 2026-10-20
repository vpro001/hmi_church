<?php
require_once __DIR__ . '/includes/functions.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower((string)($_GET['slug'] ?? '')));
$post = null;

if ($slug !== '') {
    $post = get_post_by_slug($slug);
    if (!$post && is_admin()) {
        $post = Database::fetchOne("SELECT * FROM posts WHERE slug = ?", [$slug]);
    }
}

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Track view count
if (!empty($post['id'])) {
    Database::execute("UPDATE posts SET view_count = view_count + 1 WHERE id = ?", [$post['id']]);
    $post['view_count'] = ((int)($post['view_count'] ?? 0)) + 1;
}

$page_key   = 'blog';
$page_title = ($post['title'] ?? 'Article') . ' | HMI Ministry Blog';
$page_desc  = $post['excerpt'] ?? '';
$page_path  = 'post.php?slug=' . ($post['slug'] ?? '');
require __DIR__ . '/includes/header.php';

$post_date  = $post['published_at'] ?? $post['created_at'] ?? $post['date'] ?? null;
$date_text  = fmt_date($post_date);
$category   = $post['category'] ?? 'Article';
$read_time  = get_post_read_time($post['content'] ?? $post['excerpt'] ?? '');
$views      = (int)($post['view_count'] ?? 1);

$hero_title = $post['title'] ?? '';
$hero_crumb = $post['title'] ?? 'Article';
$hero_sub   = ($date_text !== '' ? $date_text . '  &bull;  ' : '') . $category . '  &bull;  ' . $read_time . ' min read';

require __DIR__ . '/includes/page-hero.php';

$adjacent = !empty($post['id']) ? get_adjacent_posts((int)$post['id']) : ['prev' => null, 'next' => null];
$related  = !empty($post['id']) ? get_recent_posts(3, (int)$post['id']) : [];

$current_url = base_url() . '/post.php?slug=' . urlencode($post['slug']);
?>

<section class="section pt-5" aria-labelledby="postContentTitle">
  <div class="container">

    <!-- BREADCRUMB NAVIGATION -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?= h(url('index.php')) ?>" class="text-forest-900 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= h(url('blog.php')) ?>" class="text-forest-900 text-decoration-none">Blog</a></li>
        <li class="breadcrumb-item"><a href="<?= h(url('blog.php?cat=' . urlencode($category))) ?>" class="text-forest-900 text-decoration-none"><?= h($category) ?></a></li>
        <li class="breadcrumb-item active text-muted" aria-current="page"><?= h(mb_strimwidth($post['title'] ?? '', 0, 40, '...')) ?></li>
      </ol>
    </nav>

    <div class="row g-5">

      <!-- MAIN ARTICLE COLUMN (col-lg-8) -->
      <article class="col-lg-8" id="postContentTitle">

        <!-- ARTICLE META BAR -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom">
          <div class="d-flex align-items-center gap-3">
            <img src="<?= h(asset('img/live/founder.jpg')) ?>" alt="Rev. Ogboo Akujuobi, PhD" class="rounded-circle object-fit-cover border border-gold" style="width:48px; height:48px;" loading="lazy">
            <div>
              <strong class="d-block text-forest-950">Rev. Ogboo Akujuobi, PhD</strong>
              <span class="text-muted small">
                <i class="bi bi-calendar3 me-1 text-gold"></i> <?= h($date_text) ?> &bull; <i class="bi bi-book ms-1 me-1 text-gold"></i> <?= $read_time ?> min read
              </span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-gold text-forest-950 fw-bold px-3 py-2 rounded-pill small">
              <?= h($category) ?>
            </span>
            <span class="text-muted small" title="Article views">
              <i class="bi bi-eye ms-1 me-1"></i> <?= $views ?> views
            </span>
          </div>
        </div>

        <!-- FEATURED IMAGE -->
        <?php if (!empty($post['featured_image'])): ?>
          <div class="mb-4 rounded-4 overflow-hidden shadow-sm" style="max-height: 480px; background: var(--forest-900);">
            <img src="<?= h(url($post['featured_image'])) ?>" alt="<?= h($post['title'] ?? '') ?>" class="w-100 object-fit-cover" style="max-height:480px;">
          </div>
        <?php endif; ?>

        <!-- SOCIAL SHARE BAR -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4 p-3 bg-cream-50 rounded-3 border">
          <span class="small fw-bold text-forest-950 me-2"><i class="bi bi-share-fill me-1 text-gold"></i> Share Article:</span>
          
          <a class="social-share-pill share-wa" href="https://api.whatsapp.com/send?text=<?= rawurlencode(($post['title'] ?? 'Article') . ' - ' . $current_url) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp">
            <i class="bi bi-whatsapp"></i> WhatsApp
          </a>

          <a class="social-share-pill share-fb" href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($current_url) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook">
            <i class="bi bi-facebook"></i> Facebook
          </a>

          <a class="social-share-pill share-x" href="https://twitter.com/intent/tweet?text=<?= rawurlencode($post['title'] ?? '') ?>&url=<?= rawurlencode($current_url) ?>" target="_blank" rel="noopener" aria-label="Share on X">
            <i class="bi bi-twitter-x"></i> Post
          </a>

          <button type="button" class="social-share-pill share-copy" id="btnCopyLink" onclick="copyArticleUrl()" aria-label="Copy article link">
            <i class="bi bi-link-45deg"></i> <span id="copyText">Copy Link</span>
          </button>
        </div>

        <!-- ARTICLE BODY PROSE -->
        <div class="prose">
          <?php
          if (!empty($post['body']) && is_array($post['body'])) {
              foreach ($post['body'] as $para) {
                  echo '<p>' . h($para) . '</p>';
              }
          } elseif (!empty($post['content'])) {
              if (strip_tags($post['content']) !== $post['content']) {
                  echo $post['content'];
              } else {
                  $paragraphs = preg_split('/\r\n\r\n|\n\n|\r\r/', trim($post['content']));
                  if (count($paragraphs) <= 1 && str_contains($post['content'], "\n")) {
                      $paragraphs = explode("\n", trim($post['content']));
                  }
                  foreach ($paragraphs as $para) {
                      $para = trim($para);
                      if ($para !== '') {
                          echo '<p>' . nl2br(h($para)) . '</p>';
                      }
                  }
              }
          } elseif (!empty($post['excerpt'])) {
              echo '<p class="lead">' . h($post['excerpt']) . '</p>';
          }
          ?>
        </div>

        <!-- ARTICLE TAGS & TOPICS -->
        <div class="d-flex flex-wrap align-items-center gap-2 mt-5 pt-4 border-top">
          <span class="small fw-semibold text-muted me-1"><i class="bi bi-tags-fill me-1 text-gold"></i> Topics:</span>
          <a class="badge bg-cream-200 text-forest-900 text-decoration-none border px-3 py-2 rounded-pill small" href="<?= h(url('blog.php?cat=' . urlencode($category))) ?>">
            <?= h($category) ?>
          </a>
          <a class="badge bg-cream-200 text-forest-900 text-decoration-none border px-3 py-2 rounded-pill small" href="<?= h(url('blog.php')) ?>">
            Ministry Teaching
          </a>
          <a class="badge bg-cream-200 text-forest-900 text-decoration-none border px-3 py-2 rounded-pill small" href="<?= h(url('blog.php')) ?>">
            Christian Family
          </a>
        </div>

        <!-- AUTHOR BIO BOX -->
        <div class="post-author-box mt-5">
          <div class="d-flex flex-column flex-sm-row gap-4 align-items-sm-center">
            <img src="<?= h(asset('img/live/founder.jpg')) ?>" alt="Rev. Ogboo Akujuobi, PhD" class="author-avatar-img shadow-sm" loading="lazy">
            <div>
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h3 class="h5 mb-0 text-forest-950 fw-bold" style="font-family:var(--font-display);">Rev. Ogboo Akujuobi, PhD</h3>
                <span class="badge bg-gold text-forest-950 small px-2 py-0">Author & Counselor</span>
              </div>
              <p class="text-muted small mb-3" style="line-height:1.6;">
                Founder and Lead Marriage Counselor at Healing My-Marriage International Ministry. Dedicated to upholding biblical truth, mentoring couples, and authoring transformative books including <em>The Understanding of Marriage</em>, <em>Love Portion</em>, and <em>The Logics of Parenting</em>.
              </p>
              <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-forest btn-sm" href="<?= h(url('about.php#founder')) ?>">About the Author</a>
                <a class="btn btn-hmi-red btn-sm" href="<?= h(url('counseling.php#request')) ?>">Request Counseling</a>
              </div>
            </div>
          </div>
        </div>

        <!-- PREVIOUS & NEXT POST NAVIGATION -->
        <div class="row g-3 mt-4">
          <div class="col-sm-6">
            <?php if (!empty($adjacent['prev'])): ?>
              <a class="post-nav-card" href="<?= h(url('post.php?slug=' . $adjacent['prev']['slug'])) ?>">
                <span class="post-nav-label"><i class="bi bi-arrow-left me-1"></i> Previous Article</span>
                <span class="post-nav-title"><?= h($adjacent['prev']['title']) ?></span>
              </a>
            <?php else: ?>
              <div class="post-nav-card is-disabled">
                <span class="post-nav-label text-muted">First Article</span>
                <span class="post-nav-title text-muted">You are viewing our earliest post.</span>
              </div>
            <?php endif; ?>
          </div>
          <div class="col-sm-6">
            <?php if (!empty($adjacent['next'])): ?>
              <a class="post-nav-card text-sm-end" href="<?= h(url('post.php?slug=' . $adjacent['next']['slug'])) ?>">
                <span class="post-nav-label">Next Article <i class="bi bi-arrow-right ms-1"></i></span>
                <span class="post-nav-title"><?= h($adjacent['next']['title']) ?></span>
              </a>
            <?php else: ?>
              <div class="post-nav-card is-disabled text-sm-end">
                <span class="post-nav-label text-muted">Latest Article</span>
                <span class="post-nav-title text-muted">You are viewing our most recent post.</span>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- COUNSELING INVITATION BOX -->
        <div class="mt-5 p-4 rounded-4 text-center text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--forest-900), var(--forest-950));">
          <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small mb-2">Need Guidance?</span>
          <h3 class="h4 text-white mb-2" style="font-family:var(--font-display);">Looking for Personal Marriage Counsel?</h3>
          <p class="text-white-85 small mx-auto mb-4" style="max-width:550px">
            Every marriage encounters seasons that require wise pastoral counsel. Our dedicated counselors are available to walk alongside you in confidence.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a class="btn btn-hmi-red" href="<?= h(url('counseling.php#request')) ?>">
              <i class="bi bi-calendar-check me-1"></i> Book a Counseling Session
            </a>
            <a class="btn btn-outline-light" href="<?= h(url('blog.php')) ?>">
              <i class="bi bi-journal-text me-1"></i> Explore More Articles
            </a>
          </div>
        </div>

      </article>

      <!-- SIDEBAR COLUMN (col-lg-4) -->
      <aside class="col-lg-4" aria-label="Related articles and resources">

        <!-- AUTHOR MINI CARD -->
        <div class="blog-sidebar-widget text-center">
          <img src="<?= h(asset('img/live/founder.jpg')) ?>" alt="Rev. Ogboo Akujuobi, PhD" class="author-avatar-img shadow-sm mb-3" style="width:84px; height:84px;" loading="lazy">
          <h3 class="h6 mb-1 text-forest-950" style="font-family:var(--font-display);">Rev. Ogboo Akujuobi, PhD</h3>
          <p class="text-gold small fw-semibold mb-2">Author & Lead Marriage Counselor</p>
          <p class="text-muted small mb-3">
            Author of <em>The Understanding of Marriage</em> and <em>Love Portion</em>. Offering biblically grounded counsel for families.
          </p>
          <a class="btn btn-outline-forest btn-sm w-100" href="<?= h(url('counseling.php#request')) ?>">
            <i class="bi bi-chat-heart me-1"></i> Request Counseling
          </a>
        </div>

        <!-- RELATED ARTICLES -->
        <?php if (!empty($related)): ?>
          <div class="blog-sidebar-widget">
            <h3 class="blog-sidebar-title">Related Articles</h3>
            <div class="popular-posts-list">
              <?php foreach ($related as $rel): 
                $rel_thumb = !empty($rel['featured_image']) ? url($rel['featured_image']) : null;
                $rel_date  = fmt_date($rel['published_at'] ?? $rel['created_at'] ?? null);
              ?>
                <a class="popular-post-item" href="<?= h(url('post.php?slug=' . $rel['slug'])) ?>">
                  <div class="popular-post-thumb">
                    <?php if ($rel_thumb): ?>
                      <img src="<?= h($rel_thumb) ?>" alt="<?= h($rel['title']) ?>" loading="lazy">
                    <?php else: ?>
                      <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-forest text-gold">
                        <i class="bi bi-journal-text"></i>
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="popular-post-info">
                    <span class="badge bg-cream-200 text-forest-900 border small px-2 py-0 mb-1" style="font-size:0.7rem;">
                      <?= h($rel['category'] ?? 'Article') ?>
                    </span>
                    <h4><?= h($rel['title']) ?></h4>
                    <span class="text-muted" style="font-size:0.75rem;">
                      <i class="bi bi-clock me-1 text-gold"></i> <?= h($rel_date) ?>
                    </span>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- BOOKSTORE FEATURE -->
        <div class="blog-sidebar-widget p-4 text-center position-relative overflow-hidden" style="background: linear-gradient(145deg, var(--forest-900), var(--forest-950)); color:#fff;">
          <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small mb-3">Featured Book</span>
          <div class="mb-3">
            <img src="<?= h(asset('img/live/book-the-understanding-of-marriage.jpg')) ?>" alt="The Understanding of Marriage" class="rounded shadow mx-auto" style="max-height:150px; object-fit:contain;" loading="lazy">
          </div>
          <h3 class="h6 text-white mb-2" style="font-family:var(--font-display);">The Understanding of Marriage</h3>
          <p class="text-white-85 small mb-3">
            By Rev. Ogboo Akujuobi, PhD. Discover profound biblical insights to strengthen your marital covenant.
          </p>
          <a class="btn btn-hmi-red btn-sm w-100" href="<?= h(url('shop.php')) ?>">
            <i class="bi bi-bag-check me-1"></i> Get Book in Shop
          </a>
        </div>

        <!-- URGENT INQUIRIES -->
        <div class="blog-sidebar-widget border-0 shadow-sm" style="background: var(--gold-100);">
          <h3 class="h6 fw-bold mb-2 text-forest-950" style="font-family:var(--font-display);">
            <i class="bi bi-telephone-inbound-fill text-gold me-2"></i> Ministry Hotline
          </h3>
          <p class="small text-forest-900 mb-2">
            Speak directly with the ministry office for urgent counseling appointments and prayer requests:
          </p>
          <ul class="list-unstyled small mb-0 d-grid gap-1">
            <li>
              <a class="text-forest-950 fw-semibold text-decoration-none" href="<?= h(tel_link(site_phones_raw()[0] ?? '+2347042226633')) ?>">
                <i class="bi bi-telephone me-1 text-gold"></i> <?= h(site_phones()[0] ?? '+234 704 222 6633') ?>
              </a>
            </li>
            <li>
              <a class="text-forest-950 fw-semibold text-decoration-none" href="<?= h(tel_link(site_phones_raw()[1] ?? '+2348181798886')) ?>">
                <i class="bi bi-telephone me-1 text-gold"></i> <?= h(site_phones()[1] ?? '+234 818 179 8886') ?>
              </a>
            </li>
          </ul>
        </div>

      </aside>

    </div>
  </div>
</section>

<script>
function copyArticleUrl() {
  var url = window.location.href;
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(url).then(function() {
      var copyText = document.getElementById('copyText');
      if (copyText) {
        copyText.textContent = 'Link Copied!';
        setTimeout(function() { copyText.textContent = 'Copy Link'; }, 3000);
      }
    });
  } else {
    var dummy = document.createElement('input');
    document.body.appendChild(dummy);
    dummy.value = url;
    dummy.select();
    document.execCommand('copy');
    document.body.removeChild(dummy);
    var copyText = document.getElementById('copyText');
    if (copyText) {
      copyText.textContent = 'Link Copied!';
      setTimeout(function() { copyText.textContent = 'Copy Link'; }, 3000);
    }
  }
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

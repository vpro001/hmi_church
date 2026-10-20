<?php
$page_key   = 'blog';
$page_title = 'Ministry Blog & Biblical Insights';
$page_desc  = 'Teaching, biblical guidance, articles, and encouragement for Christian marriages and families from Rev. Ogboo Akujuobi, PhD, and Healing My-Marriage International in Rivers State, Nigeria.';
$page_path  = 'blog.php';
require __DIR__ . '/includes/header.php';

$hero_title = 'The HMI Ministry Blog';
$hero_sub   = 'Sound biblical wisdom, marriage enrichment, parenting insights, and encouragement for every family.';
$hero_crumb = 'Blog';
require __DIR__ . '/includes/page-hero.php';

$all_posts     = get_posts();
$categories    = get_post_categories();
$popular_posts = get_popular_posts(4);
$featured_post = !empty($all_posts) ? $all_posts[0] : null;

$q_search = trim((string)($_GET['q'] ?? ''));
$q_cat    = trim((string)($_GET['cat'] ?? 'all'));
?>

<section class="section pt-5" aria-labelledby="blogMainTitle">
  <div class="container">


    

    <!-- SEARCH & FILTER TOOLBAR -->
    <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center mb-4 pb-2 reveal" id="filterBar">
      <div class="search-box w-100" style="max-width:440px">
        <i class="bi bi-search" aria-hidden="true"></i>
        <label class="visually-hidden" for="blogSearch">Search articles</label>
        <input class="form-control" type="search" id="blogSearch" placeholder="Search by title, topic or keyword..." value="<?= h($q_search) ?>">
      </div>

      <div class="pill-filters" role="group" aria-label="Filter by topic">
        <button type="button" class="<?= $q_cat === 'all' ? 'active' : '' ?>" data-cat="all" aria-pressed="<?= $q_cat === 'all' ? 'true' : 'false' ?>">
          All Topics <span class="badge rounded-pill bg-cream-200 text-forest-950 ms-1"><?= count($all_posts) ?></span>
        </button>
        <?php foreach ($categories as $catItem): 
          $cName = $catItem['category'];
          $cCount = (int)$catItem['count'];
          $isAct = ($q_cat === $cName);
        ?>
          <button type="button" class="<?= $isAct ? 'active' : '' ?>" data-cat="<?= h($cName) ?>" aria-pressed="<?= $isAct ? 'true' : 'false' ?>">
            <?= h($cName) ?> <span class="badge rounded-pill bg-cream-200 text-forest-950 ms-1"><?= $cCount ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

<!-- FEATURED ARTICLE SPOTLIGHT (if available) -->
    <?php if ($featured_post): 
      $feat_thumb = !empty($featured_post['featured_image']) ? url($featured_post['featured_image']) : null;
      $feat_date  = fmt_date($featured_post['published_at'] ?? $featured_post['created_at'] ?? null);
      $feat_cat   = $featured_post['category'] ?? 'Teaching';
      $feat_read  = get_post_read_time($featured_post['content'] ?? $featured_post['excerpt'] ?? '');
    ?>
      <div class="featured-blog-card mb-5 reveal">
        <div class="row g-0 align-items-stretch">
          <div class="col-lg-6">
            <div class="featured-blog-img-wrap">
              <span class="featured-badge-pill"><i class="bi bi-star-fill me-1 text-forest-950"></i> Featured Article</span>
              <?php if ($feat_thumb): ?>
                <a href="<?= h(url('post.php?slug=' . $featured_post['slug'])) ?>" aria-label="<?= h($featured_post['title']) ?>">
                  <img src="<?= h($feat_thumb) ?>" alt="<?= h($featured_post['title']) ?>" loading="eager">
                </a>
              <?php else: ?>
                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-forest text-white" style="min-height:300px;">
                  <i class="bi bi-journal-text fs-1 text-gold"></i>
                </div>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-6 d-flex flex-column justify-content-between p-4 p-md-5">
            <div>
              <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">
                  <?= h($feat_cat) ?>
                </span>
                <span class="text-muted small">
                  <i class="bi bi-calendar3 me-1 text-gold"></i> <?= h($feat_date) ?>
                </span>
                <span class="text-muted small">
                  &bull; <i class="bi bi-book ms-1 me-1 text-gold"></i> <?= $feat_read ?> min read
                </span>
              </div>

              <h2 class="h3 mb-3" style="font-family:var(--font-display); line-height: 1.3;">
                <a class="text-decoration-none text-forest-950" href="<?= h(url('post.php?slug=' . $featured_post['slug'])) ?>">
                  <?= h($featured_post['title']) ?>
                </a>
              </h2>

              <p class="text-muted mb-4" style="line-height:1.65;">
                <?= h(mb_strimwidth($featured_post['excerpt'] ?? strip_tags($featured_post['content'] ?? ''), 0, 220, '...')) ?>
              </p>
            </div>

            <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div class="d-flex align-items-center gap-2">
                <img src="<?= h(asset('img/live/founder.jpg')) ?>" alt="Rev. Ogboo Akujuobi, PhD" class="rounded-circle object-fit-cover border border-gold" style="width:40px; height:40px;" loading="lazy">
                <div>
                  <strong class="d-block text-forest-950 small">Rev. Ogboo Akujuobi, PhD</strong>
                  <span class="text-muted small">Author & Lead Counselor</span>
                </div>
              </div>
              <a class="btn btn-hmi-red btn-sm px-4 py-2" href="<?= h(url('post.php?slug=' . $featured_post['slug'])) ?>">
                Read Full Article <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>


    <!-- MAIN TWO-COLUMN CONTENT AREA -->
    <div class="row g-5">

      <!-- LEFT COLUMN: ARTICLES CATALOG (col-lg-8) -->
      <div class="col-lg-8">
        
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted small">
            Showing <strong id="articlesCount" class="text-forest-950"><?= count($all_posts) ?></strong> articles
          </span>
          <span class="text-muted small"><i class="bi bi-shield-check text-gold me-1"></i> Scriptural & Practical</span>
        </div>

        <!-- POSTS GRID -->
        <div class="row g-4" id="blogList" data-empty="#noResults">
          <?php foreach ($all_posts as $p):
            $thumb = !empty($p['featured_image']) ? url($p['featured_image']) : null;
            $dateStr = fmt_date($p['published_at'] ?? $p['created_at'] ?? null);
            $cat = $p['category'] ?? 'Teaching';
            $excerpt = $p['excerpt'] ?? '';
            $readTime = get_post_read_time($p['content'] ?? $excerpt);
            $views = (int)($p['view_count'] ?? 0);
          ?>
            <div class="col-md-6" data-filter-item data-cat="<?= h($cat) ?>" data-text="<?= h(mb_strtolower(($p['title'] ?? '') . ' ' . $excerpt . ' ' . $cat)) ?>">
              <article class="blog-card">
                
                <div class="post-thumb-wrap position-relative">
                  <?php if ($thumb): ?>
                    <a href="<?= h(url('post.php?slug=' . $p['slug'])) ?>" aria-label="<?= h($p['title']) ?>">
                      <img src="<?= h($thumb) ?>" alt="<?= h($p['title']) ?>" class="w-100 object-fit-cover" loading="lazy">
                    </a>
                  <?php else: ?>
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-forest text-white">
                      <i class="bi bi-journal-text fs-2 text-gold"></i>
                    </div>
                  <?php endif; ?>

                  <span class="post-tag-badge">
                    <?= h($cat) ?>
                  </span>

                  <span class="position-absolute bottom-0 end-0 m-3 badge bg-dark bg-opacity-75 text-white small px-2 py-1 rounded" style="backdrop-filter:blur(3px);">
                    <i class="bi bi-calendar3 me-1"></i> <?= h($dateStr) ?>
                  </span>
                </div>

                <div class="blog-card-body">
                  <div class="small text-muted mb-2 d-flex align-items-center gap-2">
                    <i class="bi bi-person-fill text-gold"></i>
                    <span>Rev. Ogboo Akujuobi, PhD</span>
                  </div>

                  <h3 class="blog-card-title">
                    <a href="<?= h(url('post.php?slug=' . $p['slug'])) ?>">
                      <?= h($p['title']) ?>
                    </a>
                  </h3>

                  <p class="blog-card-excerpt">
                    <?= h(mb_strimwidth($excerpt, 0, 135, '...')) ?>
                  </p>

                  <div class="blog-card-meta">
                    <span title="Estimated read time">
                      <i class="bi bi-book me-1 text-gold"></i> <?= $readTime ?> min read
                    </span>
                    <?php if ($views > 0): ?>
                      <span title="View count">
                        <i class="bi bi-eye me-1 text-muted"></i> <?= $views ?> views
                      </span>
                    <?php endif; ?>
                    <a class="link-arrow fw-semibold small" href="<?= h(url('post.php?slug=' . $p['slug'])) ?>">
                      Read &rarr;
                    </a>
                  </div>
                </div>

              </article>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- EMPTY SEARCH STATE -->
        <div id="noResults" class="empty-state mt-4 text-center py-5 bg-white rounded-4 shadow-sm border" hidden>
          <i class="bi bi-search fs-1 text-gold" aria-hidden="true"></i>
          <h3 class="mt-3" style="font-family:var(--font-display);">No matching articles found</h3>
          <p class="mx-auto mb-3 text-muted" style="max-width:440px">
            We couldn't find any resources matching your search query. Try a different keyword or reset filters to browse all ministry topics.
          </p>
          <button type="button" class="btn btn-sm btn-outline-forest" onclick="document.getElementById('blogSearch').value=''; document.querySelector('[data-cat=\'all\']').click();">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filters
          </button>
        </div>

      </div>

      <!-- RIGHT COLUMN: SIDEBAR (col-lg-4) -->
      <aside class="col-lg-4" aria-label="Blog Sidebar">

        <!-- AUTHOR SPOTLIGHT -->
        <div class="blog-sidebar-widget text-center">
          <div class="position-relative d-inline-block mb-3">
            <img src="<?= h(asset('img/live/founder.jpg')) ?>" alt="Rev. Ogboo Akujuobi, PhD" class="author-avatar-img shadow-sm" style="width:96px; height:96px;" loading="lazy">
            <span class="position-absolute bottom-0 end-0 badge bg-gold text-forest-950 rounded-circle p-1" title="Ordained Minister & Author">
              <i class="bi bi-check-circle-fill"></i>
            </span>
          </div>
          <h3 class="h5 mb-1 text-forest-950" style="font-family:var(--font-display);">Rev. Ogboo Akujuobi, PhD</h3>
          <p class="text-gold fw-semibold small mb-2">Founder & Lead Counselor</p>
          <p class="text-muted small mb-3" style="line-height:1.6;">
            A passionate advocate for biblical marriage restoration and sound family foundations, author of <em>The Understanding of Marriage</em>, <em>Love Portion</em>, and <em>The Logics of Parenting</em>.
          </p>
          <div class="d-flex justify-content-center gap-2">
            <a class="btn btn-outline-forest btn-sm" href="<?= h(url('about.php#founder')) ?>">About Rev. Ogboo</a>
            <a class="btn btn-hmi-red btn-sm" href="<?= h(url('counseling.php#request')) ?>">Book Counsel</a>
          </div>
        </div>

        <!-- POPULAR ARTICLES -->
        <?php if (!empty($popular_posts)): ?>
          <div class="blog-sidebar-widget">
            <h3 class="blog-sidebar-title">Popular Articles</h3>
            <div class="popular-posts-list">
              <?php foreach ($popular_posts as $pop): 
                $pop_thumb = !empty($pop['featured_image']) ? url($pop['featured_image']) : null;
                $pop_date  = fmt_date($pop['published_at'] ?? $pop['created_at'] ?? null);
              ?>
                <a class="popular-post-item" href="<?= h(url('post.php?slug=' . $pop['slug'])) ?>">
                  <div class="popular-post-thumb">
                    <?php if ($pop_thumb): ?>
                      <img src="<?= h($pop_thumb) ?>" alt="<?= h($pop['title']) ?>" loading="lazy">
                    <?php else: ?>
                      <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-forest text-gold">
                        <i class="bi bi-journal-text"></i>
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="popular-post-info">
                    <span class="badge bg-cream-200 text-forest-900 border small px-2 py-0 mb-1" style="font-size:0.7rem;">
                      <?= h($pop['category'] ?? 'Article') ?>
                    </span>
                    <h4><?= h($pop['title']) ?></h4>
                    <span class="text-muted" style="font-size:0.75rem;">
                      <i class="bi bi-clock me-1 text-gold"></i> <?= h($pop_date) ?>
                      <?php if (!empty($pop['view_count'])): ?>
                        &bull; <i class="bi bi-eye ms-1"></i> <?= (int)$pop['view_count'] ?>
                      <?php endif; ?>
                    </span>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- BOOKSTORE SPOTLIGHT -->
        <div class="blog-sidebar-widget p-4 text-center overflow-hidden position-relative" style="background: linear-gradient(145deg, var(--forest-900), var(--forest-950)); color:#fff;">
          <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small mb-3">Ministry Bookstore</span>
          <div class="mb-3">
            <img src="<?= h(asset('img/live/book-the-understanding-of-marriage.jpg')) ?>" alt="The Understanding of Marriage" class="rounded shadow mx-auto" style="max-height:160px; object-fit:contain;" loading="lazy">
          </div>
          <h3 class="h5 text-white mb-2" style="font-family:var(--font-display);">Looking for In-Depth Marriage & Parenting Books?</h3>
          <p class="text-white-85 small mb-4">
            Explore authoritative e-books written by Rev. Ogboo Akujuobi, PhD, including <em>Love Portion</em> and <em>The Logics of Parenting</em>.
          </p>
          <a class="btn btn-hmi-red w-100" href="<?= h(url('shop.php')) ?>">
            <i class="bi bi-journal-bookmark-fill me-1"></i> Visit Digital Bookstore
          </a>
        </div>

        <!-- PASTORAL COUNSELING CARD -->
        <div class="blog-sidebar-widget border-0 shadow-sm" style="background: var(--gold-100);">
          <div class="d-flex align-items-center gap-2 mb-2 text-forest-950">
            <i class="bi bi-chat-heart-fill fs-4 text-gold"></i>
            <h3 class="h6 mb-0 fw-bold" style="font-family:var(--font-display);">Confidential Counseling</h3>
          </div>
          <p class="small text-forest-900 mb-3" style="line-height:1.55;">
            Whether you are navigating marital conflict, preparing for wedding vows, or rebuilding broken trust, our experienced counselors offer a safe, biblical space.
          </p>
          <a class="btn btn-outline-forest btn-sm w-100 mb-3" href="<?= h(url('counseling.php#request')) ?>">
            <i class="bi bi-calendar-check me-1"></i> Book a Counseling Session
          </a>
          <div class="small pt-2 border-top border-secondary border-opacity-25 text-muted">
            <i class="bi bi-telephone-fill text-gold me-1"></i> Urgent Inquiries:
            <a class="text-forest-950 fw-semibold text-decoration-none ms-1" href="<?= h(tel_link(site_phones_raw()[0] ?? '+2347042226633')) ?>">
              <?= h(site_phones()[0] ?? '+234 704 222 6633') ?>
            </a>
          </div>
        </div>

      </aside>

    </div>

    <!-- DIGITAL LIBRARY BANNER -->
    <div class="row mt-5 pt-4">
      <div class="col-lg-12">
        <div class="p-4 p-md-5 rounded-4 shadow text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--forest-900), var(--forest-950)); color: #fff;">
          <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small mb-3">Ministry Guidance</span>
          <h2 class="h3 text-white mb-2" style="font-family:var(--font-display);">Restoring Marriages, Equipping Families, Raising Leaders</h2>
          <p class="text-white-85 mx-auto mb-4" style="max-width:680px">
            Healing My-Marriage International is committed to walking with you through every phase of family life. Browse our articles, join upcoming workshops, or reach out for personal guidance.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a class="btn btn-hmi-red btn-lg" href="<?= h(url('shop.php')) ?>"><i class="bi bi-journal-bookmark-fill me-1"></i> Visit Bookstore</a>
            <a class="btn btn-outline-light btn-lg" href="<?= h(url('counseling.php#request')) ?>"><i class="bi bi-chat-heart me-1"></i> Request Counseling</a>
            <a class="btn btn-hmi-ghost btn-lg" href="<?= h(url('programs.php')) ?>"><i class="bi bi-mortarboard me-1"></i> Explore Programs</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

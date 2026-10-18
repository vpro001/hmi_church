<?php
$page_key   = 'resources';
$page_title = 'News & Updates';
$page_desc  = 'Teaching, news, articles and encouragement for Christian marriages and families from Healing My-Marriage International in Rivers State, Nigeria.';
$page_path  = 'resources.php';
require __DIR__ . '/includes/header.php';
$hero_title = 'News &amp; Updates';
$hero_sub   = 'Biblical guidance, ministry articles, and practical insights for your marriage and family.';
require __DIR__ . '/includes/page-hero.php';

$posts = get_posts();
$cats  = array_values(array_unique(array_filter(array_column($posts, 'category'))));
sort($cats);
?>

<section class="section pt-5" aria-labelledby="newsTitle">
  <div class="container">
    <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center mb-5 reveal">
      <div class="search-box w-100" style="max-width:480px">
        <i class="bi bi-search" aria-hidden="true"></i>
        <label class="visually-hidden" for="resourceSearch">Search articles</label>
        <input class="form-control" type="search" id="resourceSearch" placeholder="Search by title, topic or keyword...">
      </div>
      <div class="pill-filters" role="group" aria-label="Filter by topic">
        <button type="button" class="active" data-cat="all" aria-pressed="true">All Topics</button>
        <?php foreach ($cats as $c): ?>
          <button type="button" data-cat="<?= h($c) ?>" aria-pressed="false"><?= h($c) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- POSTS GRID -->
    <div class="row g-4" id="resourceList" data-empty="#noResults">
      <?php foreach ($posts as $p):
        $thumb = !empty($p['featured_image']) ? url($p['featured_image']) : null;
        $dateStr = fmt_date($p['published_at'] ?? $p['created_at'] ?? $p['date'] ?? null);
        $cat = $p['category'] ?? 'Teaching';
        $excerpt = $p['excerpt'] ?? '';
      ?>
        <div class="col-md-6 col-lg-4" data-filter-item data-cat="<?= h($cat) ?>" data-text="<?= h(mb_strtolower(($p['title'] ?? '') . ' ' . $excerpt . ' ' . $cat)) ?>">
          <article class="hmi-card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column bg-white">
            
            <div class="post-thumb-wrap position-relative">
              <?php if ($thumb): ?>
                <img src="<?= h($thumb) ?>" alt="<?= h($p['title']) ?>" class="post-thumb-img w-100 object-fit-cover" style="height:220px;" loading="lazy">
              <?php else: ?>
                <div class="bg-forest d-flex align-items-center justify-content-center text-white" style="height:220px;">
                  <i class="bi bi-journal-text fs-1 text-gold"></i>
                </div>
              <?php endif; ?>

              <span class="badge-post-cat position-absolute top-0 start-0 m-3 badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small">
                <?= h($cat) ?>
              </span>

              <span class="badge-post-date position-absolute bottom-0 end-0 m-3 badge bg-dark bg-opacity-75 text-white small px-2 py-1 rounded">
                <i class="bi bi-calendar3 me-1"></i> <?= h($dateStr) ?>
              </span>
            </div>

            <div class="body p-4 d-flex flex-column flex-grow-1">
              <div class="small text-muted mb-2 d-flex align-items-center gap-2">
                <i class="bi bi-person-fill text-gold"></i>
                <span>Rev. Ogboo Akujuobi, PhD</span>
              </div>

              <h3 class="h5 mb-2" style="font-family:var(--font-display);">
                <a class="text-decoration-none text-forest-950" href="<?= h(url('post.php?slug=' . $p['slug'])) ?>">
                  <?= h($p['title']) ?>
                </a>
              </h3>

              <p class="text-muted small mb-4 flex-grow-1">
                <?= h(mb_strimwidth($excerpt, 0, 140, '...')) ?>
              </p>

              <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                <a class="link-arrow fw-semibold small" href="<?= h(url('post.php?slug=' . $p['slug'])) ?>">
                  Read Article &rarr;
                </a>
                <span class="small text-muted"><i class="bi bi-book me-1"></i> <?= ceil(str_word_count(strip_tags($p['content'] ?? $excerpt)) / 180) ?> min read</span>
              </div>
            </div>

          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- EMPTY SEARCH STATE -->
    <div id="noResults" class="empty-state mt-4 text-center py-5 bg-white rounded-4 shadow-sm" hidden>
      <i class="bi bi-search fs-1 text-gold" aria-hidden="true"></i>
      <h3 class="mt-3">No matching articles found</h3>
      <p class="mx-auto mb-3 text-muted" style="max-width:400px">We couldn't find any resources matching your query. Try a different search term or view all categories.</p>
      <button type="button" class="btn btn-sm btn-outline-forest" onclick="document.getElementById('resourceSearch').value=''; document.querySelector('[data-cat=\'all\']').click();">Reset Filters</button>
    </div>

    <!-- DIGITAL LIBRARY SPOTLIGHT -->
    <div class="row mt-5 pt-4">
      <div class="col-lg-10 mx-auto">
        <div class="p-4 p-md-5 rounded-4 shadow text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--forest-900), var(--forest-950)); color: #fff;">
          <span class="badge bg-gold text-forest-950 fw-bold px-3 py-1 rounded-pill small mb-3">Digital Bookstore</span>
          <h2 class="h3 text-white mb-2" style="font-family:var(--font-display);">Looking for In-Depth Marriage &amp; Parenting Books?</h2>
          <p class="text-white-50 mx-auto mb-4" style="max-width:650px">
            Explore authoritative e-books written by Rev. Ogboo Akujuobi, PhD, including <em>The Understanding of Marriage</em>, <em>Love Portion</em>, and <em>The Logics of Parenting</em>.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a class="btn btn-hmi-red btn-lg" href="<?= h(url('shop.php')) ?>"><i class="bi bi-journal-bookmark-fill me-1"></i> Visit the Bookstore</a>
            <a class="btn btn-outline-light btn-lg" href="<?= h(url('counseling.php#request')) ?>"><i class="bi bi-chat-heart me-1"></i> Request Counseling</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
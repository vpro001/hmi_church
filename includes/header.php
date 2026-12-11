<?php
require_once __DIR__ . '/functions.php';

$page_key   = $page_key   ?? '';
$page_title = $page_title ?? site_setting('site_name', 'Healing My-Marriage International Ministry, Inc.');
$page_desc  = $page_desc  ?? site_setting('site_description', 'A faith-based marriage and family ministry in Rivers State, Nigeria.');
$page_path  = $page_path  ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$full_title = ($page_key === 'home') 
    ? site_setting('site_name') . ' | ' . site_setting('site_tagline') 
    : $page_title . ' | ' . site_setting('site_short_name');
$canonical  = base_url() . '/' . ($page_path === 'index.php' ? '' : $page_path);
$og_image   = base_url() . '/assets/img/icon-512.png';
$flash      = take_flash();

$schema = [
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => site_setting('site_name'),
    'url'      => base_url() . '/',
    'logo'     => base_url() . '/assets/img/live/three.png',
    'description' => site_setting('site_description'),
    'email'    => site_email(),
    'telephone'=> site_phones_raw()[0] ?? '+2347042226633',
    'address'  => ['@type' => 'PostalAddress', 'streetAddress' => 'Mercyland Central / Diamond Estate', 'addressRegion' => 'Rivers State', 'addressCountry' => 'NG'],
    'sameAs'   => array_values(array_filter([facebook_url(), youtube_url()])),
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($full_title) ?></title>
<meta name="description" content="<?= h($page_desc) ?>">
<meta name="theme-color" content="#0f261b">
<link rel="canonical" href="<?= h($canonical) ?>">
<link rel="icon" type="image/png" href="<?= h(asset('img/favicon.png')) ?>">
<link rel="apple-touch-icon" href="<?= h(asset('img/apple-touch-icon.png')) ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= h(site_setting('site_name')) ?>">
<meta property="og:title" content="<?= h($full_title) ?>">
<meta property="og:description" content="<?= h($page_desc) ?>">
<meta property="og:url" content="<?= h($canonical) ?>">
<meta property="og:image" content="<?= h($og_image) ?>">
<meta name="twitter:card" content="summary">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Source+Sans+3:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
<link href="<?= h(asset('vendor/bootstrap/bootstrap.min.css')) ?>" rel="stylesheet">
<link href="<?= h(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>" rel="stylesheet">
<link href="<?= h(asset('css/style.css')) ?>" rel="stylesheet">

<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if (ga_id() !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= h(ga_id()) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= h(ga_id()) ?>');</script>
<?php endif; ?>
</head>
<body class="page-<?= h($page_key) ?>" data-logged-in="<?= is_customer() ? '1' : '0' ?>" data-login-url="<?= h(url('login.php')) ?>"<?= !empty($_SESSION['clear_cart']) ? ' data-clear-cart="1"' : '' ?>>
<?php unset($_SESSION['clear_cart']); ?>
<a class="skip-link" href="#main">Skip to main content</a>

<div class="topbar d-none d-lg-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex gap-4 flex-wrap">
      <?php foreach (site_phones_raw() as $i => $raw): ?>
        <a href="<?= h(tel_link($raw)) ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> <?= h(site_phones()[$i] ?? $raw) ?></a>
      <?php endforeach; ?>
      <a href="mailto:<?= h(site_email()) ?>"><i class="bi bi-envelope-fill" aria-hidden="true"></i> <?= h(site_email()) ?></a>
      <span><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> <?= h(site_address()) ?></span>
    </div>
    <div class="d-flex gap-3 align-items-center">
      <?php if (is_currently_live()): ?>
        <a href="<?= h(url('live.php')) ?>" class="badge-live-topbar"><span class="live-dot-pulse"></span> Watch Live</a>
      <?php endif; ?>
      <a href="<?= h(facebook_url()) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
      <a href="<?= h(youtube_url()) ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
    </div>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
    <div class="container-fluid">
      <a class="navbar-brand" href="<?= h(url('index.php')) ?>" aria-label="<?= h(site_setting('site_name')) ?> home">
        <img src="<?= h(asset('img/live/three.png')) ?>" alt="Healing My-Marriage International Ministry, Inc. logo" width="1048" height="1280" class="brand-logo">
      </a>
      <div class="d-flex align-items-center gap-2 ms-auto ms-lg-0 order-lg-3">
        <button class="cart-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartPanel" aria-controls="cartPanel" aria-label="Open cart">
          <i class="bi bi-bag-fill" aria-hidden="true"></i><span class="cart-count" id="cartCount" hidden>0</span>
        </button>
        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-label="Open menu">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <div class="offcanvas offcanvas-end" tabindex="-1" id="mainMenu" aria-labelledby="mainMenuLabel">
        <div class="offcanvas-header">
          <span class="offcanvas-title" id="mainMenuLabel">Menu</span>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
        </div>
        <div class="offcanvas-body align-items-lg-center">
<?php
$navGroups = [
  ['label' => 'Home', 'items' => [['key'=>'home','label'=>'Home','href'=>'index.php']]],
  ['label' => 'About', 'items' => [
    ['key'=>'about','label'=>'About','href'=>'about.php'],
    ['key'=>'programs','label'=>'Programs','href'=>'programs.php'],
    ['key'=>'events','label'=>'Events','href'=>'events.php'],
  ]],
  ['label' => 'Community', 'items' => [
    ['key'=>'community','label'=>'Community','href'=>'community.php'],
    ['key'=>'counseling','label'=>'Counseling','href'=>'counseling.php'],
  ]],
  ['label' => 'Resources', 'items' => [
    ['key'=>'blog','label'=>'Blog','href'=>'blog.php'],
    ['key'=>'live','label'=>'Live','href'=>'live.php'],
  ]],
  ['label' => 'Shop', 'items' => [['key'=>'shop','label'=>'Shop','href'=>'shop.php']]],
  ['label' => 'Donate', 'items' => [['key'=>'donate','label'=>'Donate','href'=>'donate.php']]],
  ['label' => 'Contact', 'items' => [['key'=>'contact','label'=>'Contact','href'=>'contact.php']]],
];
?>
<ul class="navbar-nav ms-lg-auto me-lg-3">
<?php foreach ($navGroups as $g):
  $items = $g['items'];
  if (count($items) === 1) {
    $item = $items[0];
    $isActive = ($page_key === $item['key']);
?>
  <li class="nav-item">
    <a class="nav-link<?= $isActive ? ' active' : '' ?>" href="<?= h(url($item['href'])) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= h($item['label']) ?></a>
  </li>
<?php } else { ?>
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?= h($g['label']) ?></a>
    <ul class="dropdown-menu">
      <?php foreach ($items as $item): ?>
        <li><a class="dropdown-item<?= $page_key === $item['key'] ? ' active' : '' ?>" href="<?= h(url($item['href'])) ?>"><?= h($item['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </li>
<?php } endforeach; ?>
</ul>
          <form class="nav-search" role="search" action="<?= h(url('blog.php')) ?>" method="get">
            <label class="visually-hidden" for="navSearch">Search articles and events</label>
            <input id="navSearch" class="form-control" type="search" name="q" placeholder="Search">
            <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
          </form>
          <?php if (is_customer()): ?>
            <a class="btn btn-hmi-outline ms-lg-3 mt-3 mt-lg-0" href="<?= h(url('account.php')) ?>"><i class="bi bi-person me-1"></i> My Account</a>
            <a class="btn btn-hmi-red ms-lg-3 mt-3 mt-lg-0" href="<?= h(url('logout.php')) ?>">Logout</a>
          <?php else: ?>
            <!-- <a class="btn btn-hmi-outline ms-lg-3 mt-3 mt-lg-0" href="<?= h(url('login.php')) ?>"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a> -->
            <a class="btn btn-hmi-red ms-lg-3 mt-3 mt-lg-0" href="<?= h(url('login.php')) ?>">Login / Register</a>
          <?php endif; ?>
          <a class="btn btn-hmi-red ms-lg-3 mt-3 mt-lg-0" href="<?= h(url('counseling.php#request')) ?>">Book counseling</a>
        </div>
      </div>
    </div>
  </nav>
</header>

<!-- Cart panel -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartPanel" aria-labelledby="cartTitle">
  <div class="offcanvas-header">
    <h2 class="offcanvas-title h5 mb-0" id="cartTitle">Your cart</h2>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close cart"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column">
    <?php if (!is_customer()): ?>
      <div class="empty-state my-auto text-center py-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-danger mb-3" style="width: 64px; height: 64px; font-size: 1.8rem;">
          <i class="bi bi-person-lock" aria-hidden="true"></i>
        </div>
        <h3 class="h5 mb-2">Sign In Required</h3>
        <p class="text-muted mx-auto mb-4" style="max-width: 280px; font-size: 0.92rem;">
          You cannot add to cart or buy e-books without signing in. Please log in or create an account to start shopping.
        </p>
        <div class="d-flex flex-column gap-2 w-100 px-3">
          <a class="btn btn-hmi-red" href="<?= h(url('login.php?redirect=' . urlencode('shop.php') . '&notice=login_required')) ?>">
            <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i> Sign In to Buy
          </a>
          <a class="btn btn-hmi-outline" href="<?= h(url('register.php?redirect=' . urlencode('shop.php') . '&notice=login_required')) ?>">
            <i class="bi bi-person-plus me-2" aria-hidden="true"></i> Create an Account
          </a>
        </div>
      </div>
    <?php else: ?>
      <div id="cartEmpty" class="empty-state my-auto">
        <i class="bi bi-bag" aria-hidden="true"></i>
        <p class="mt-2 mb-3">Your cart is empty.</p>
        <a class="btn btn-hmi-green" href="<?= h(url('shop.php')) ?>">Browse the shop</a>
      </div>
      <div id="cartFilled" hidden>
        <ul class="cart-lines list-unstyled" id="cartLines"></ul>
        <div class="cart-total d-flex justify-content-between"><span>Total</span><strong id="cartTotal"><?= currency_symbol() ?>0</strong></div>
        <form action="<?= h(url('actions/order.php')) ?>" method="post" novalidate id="orderForm" class="mt-3">
          <?= csrf_field() ?>
          <input type="hidden" name="cart" id="cartJson">
          <h3 class="h6 mb-1">Pay with Paystack</h3>
          <p class="form-privacy mb-3"><i class="bi bi-shield-check text-success me-1" aria-hidden="true"></i> Instant digital delivery to your verified email address.</p>
          <div class="mb-2">
            <label class="form-label" for="o_name">Full name</label>
            <input class="form-control" id="o_name" name="name" type="text" required maxlength="100" autocomplete="name" value="<?= h($_SESSION['customer_name'] ?? '') ?>" readonly>
          </div>
          <div class="mb-2">
            <label class="form-label" for="o_email">Email (your e-book is sent here)</label>
            <input class="form-control" id="o_email" name="email" type="email" required maxlength="150" autocomplete="email" value="<?= h($_SESSION['customer_email'] ?? '') ?>" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label" for="o_phone">Phone or WhatsApp</label>
            <input class="form-control" id="o_phone" name="phone" type="tel" required maxlength="30" autocomplete="tel" value="<?= h($_SESSION['customer_phone'] ?? '') ?>">
          </div>
          <button class="btn btn-hmi-red w-100" type="submit" id="checkoutBtn">
            <i class="bi bi-lock-fill me-1" aria-hidden="true"></i> Pay with Paystack
          </button>
          <button class="btn btn-link w-100 mt-1" type="button" id="cartClear">Empty cart</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if ($flash && empty($suppress_flash_display)): ?>
<div class="container flash-wrap">
  <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert" id="flash">
    <?= h($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
<?php endif; ?>

<main id="main">
<?php
// modules/about.php — what this system is, whose it is, and who built it
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/branding.php';

require_login();

$BASE_URL = $GLOBALS['BASE_URL'] ?? '';
$page_title = 'About';
$page_subtitle = 'This system and the people behind it';
$current_user_role = $_SESSION['user']['role'] ?? '';
$dev = BM_DEVELOPER;
$handle = ltrim($dev['handle'], '@');
$logo = brand_logo_url($BASE_URL);
$socials = [
    ['Facebook', 'bi-facebook', 'https://www.facebook.com/' . $handle],
    ['Instagram', 'bi-instagram', 'https://www.instagram.com/' . $handle],
    ['X', 'bi-twitter-x', 'https://x.com/' . $handle],
    ['TikTok', 'bi-tiktok', 'https://www.tiktok.com/@' . $handle],
];

require_once __DIR__ . '/../templates/layout/header.php';
?>
<div class="app-shell">
  <?php require_once __DIR__ . '/../templates/layout/sidebar.php'; ?>
  <div class="app-content">
    <?php require_once __DIR__ . '/../templates/layout/topbar.php'; ?>
    <main class="page-wrap">
      <div class="container-fluid">
        <div class="row g-3 justify-content-center">

          <div class="col-12 col-xl-10">
            <section class="card bm-about-hero">
              <div class="card-body d-flex flex-wrap align-items-center gap-3 gap-md-4">
                <span class="bm-about-mark<?= $logo ? ' has-logo' : '' ?>" aria-hidden="true">
                  <?php if ($logo): ?><img src="<?= h($logo) ?>" alt=""><?php else: ?><i class="bi bi-briefcase-fill"></i><?php endif; ?>
                </span>
                <div class="flex-grow-1" style="min-width:220px">
                  <h1 class="h3 mb-1"><?= h(brand_name()) ?></h1>
                  <div class="text-muted">Running Business Manager <?= h(defined('APP_VERSION') ? 'v' . APP_VERSION : '') ?>: point of sale, stock, money and people in one place.</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <?php if (defined('APP_MOBILE_APK_URL') && APP_MOBILE_APK_URL !== ''): ?>
                    <a class="btn btn-primary" href="<?= h(APP_MOBILE_APK_URL) ?>" target="_blank" rel="noopener"><i class="bi bi-phone me-1" aria-hidden="true"></i>Download latest app</a>
                  <?php endif; ?>
                  <?php if (is_super_admin()): ?>
                    <a class="btn btn-outline-secondary" href="<?= h($BASE_URL) ?>/modules/admin/settings.php#set-business"><i class="bi bi-palette" aria-hidden="true"></i>Change name &amp; logo</a>
                  <?php endif; ?>
                </div>
              </div>
            </section>
          </div>

          <div class="col-12 col-xl-10">
            <section class="card bm-about-dev">
              <div class="card-body">
                <div class="d-flex flex-wrap align-items-start gap-3 mb-3">
                  <span class="bm-about-tile" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
                  <div class="flex-grow-1">
                    <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:.12em">Designed &amp; developed by</div>
                    <h2 class="h4 mb-1"><?= h($dev['name']) ?></h2>
                    <p class="text-muted mb-0">For support, training, new features or a system of your own, get in touch.</p>
                  </div>
                </div>

                <div class="bm-about-grid">
                  <a class="bm-about-item" href="<?= h($dev['website']) ?>" target="_blank" rel="noopener">
                    <i class="bi bi-globe2" aria-hidden="true"></i><span><span class="lbl">Website</span><span class="val"><?= h($dev['site']) ?></span></span>
                  </a>
                  <a class="bm-about-item" href="<?= h($dev['wa_link']) ?>" target="_blank" rel="noopener">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i><span><span class="lbl">WhatsApp</span><span class="val"><?= h($dev['whatsapp']) ?></span></span>
                  </a>
                  <a class="bm-about-item" href="<?= h($dev['tel_link']) ?>">
                    <i class="bi bi-telephone" aria-hidden="true"></i><span><span class="lbl">Telephone</span><span class="val"><?= h($dev['phone']) ?></span></span>
                  </a>
                  <div class="bm-about-item">
                    <i class="bi bi-share" aria-hidden="true"></i>
                    <span><span class="lbl">Socials</span><span class="val"><?= h($dev['handle']) ?></span>
                      <span class="bm-about-socials">
                        <?php foreach ($socials as [$label, $icon, $url]): ?>
                          <a href="<?= h($url) ?>" target="_blank" rel="noopener" aria-label="<?= h($dev['handle'] . ' on ' . $label) ?>" title="<?= h($label) ?>"><i class="bi <?= h($icon) ?>" aria-hidden="true"></i></a>
                        <?php endforeach; ?>
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </section>
          </div>

        </div>
      </div>
    </main>
  </div>
</div>

<style>
  .bm-about-hero .card-body { padding: clamp(18px, 3vw, 28px); }
  .bm-about-mark { width: 76px; height: 76px; flex: 0 0 76px; border-radius: 22px; display: grid; place-items: center; overflow: hidden; font-size: 2rem; color: var(--bm-on-primary); background: var(--bm-grad, var(--bm-primary)); box-shadow: inset 0 1px 0 rgba(255,255,255,.3), 0 14px 30px -14px rgba(var(--bm-primary-rgb), .8); }
  .bm-about-mark.has-logo { background: #fff; box-shadow: inset 0 0 0 1px rgba(16,24,40,.08), 0 14px 30px -18px rgba(16,24,40,.5); }
  .bm-about-mark img { width: 100%; height: 100%; object-fit: contain; padding: 6px; }
  .bm-about-dev .card-body { padding: clamp(18px, 3vw, 28px); }
  .bm-about-tile { width: 48px; height: 48px; border-radius: 15px; display: grid; place-items: center; font-size: 1.4rem; background: var(--bm-grad-soft, var(--bm-surface-2)); color: var(--bm-primary); }
  .bm-about-grid { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
  .bm-about-item { display: flex; align-items: center; gap: 14px; padding: 14px 16px; border-radius: 16px; border: 1px solid var(--bm-line, var(--bm-border)); background: var(--bm-glass-strong, var(--bm-surface)); color: var(--bm-text); text-decoration: none; transition: transform var(--bm-dur) var(--bm-ease), box-shadow var(--bm-dur) var(--bm-ease); }
  a.bm-about-item:hover { color: var(--bm-text); transform: translateY(-2px); box-shadow: 0 16px 30px -20px rgba(var(--bm-primary-rgb), .7); }
  .bm-about-item > .bi { font-size: 1.6rem; flex: 0 0 auto; }
  .bm-about-item > .bi::before, .bm-about-item > .bi::after { background-image: var(--bm-grad); -webkit-background-clip: text; background-clip: text; color: transparent; }
  .bm-about-item .lbl { display: block; font-size: .75rem; color: var(--bm-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .08em; }
  .bm-about-item .val { display: block; font-weight: 650; }
  .bm-about-socials { display: flex; gap: 6px; margin-top: 6px; }
  .bm-about-socials a { width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; color: var(--bm-primary); background: rgba(var(--bm-primary-rgb), .1); text-decoration: none; }
  .bm-about-socials a:hover { background: var(--bm-grad); color: var(--bm-on-primary); }
</style>

<?php require_once __DIR__ . '/../templates/layout/footer.php'; ?>

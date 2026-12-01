<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name(SESSION_NAME);
    session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']), 'samesite'=>'Lax']);
    session_start();
}
function e(string|null $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = [$type, $message]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        [$type,$message] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($type).'">'.e($message).'</div>';
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid or expired form token. Go back and try again.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/login.php'); }
function require_admin(): void { require_login(); if ((current_user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Forbidden'); } }
function site_setting(string $key, string $default = ''): string {
    static $cache = [];
    if (array_key_exists($key, $cache)) return $cache[$key];
    try { $q = db()->prepare('SELECT setting_value FROM site_settings WHERE setting_key=?'); $q->execute([$key]); $v = $q->fetchColumn(); $cache[$key] = ($v === false ? $default : (string)$v); }
    catch (Throwable $ex) { $cache[$key] = $default; }
    return $cache[$key];
}
function points_balance(int $userId): int {
    $s = db()->prepare('SELECT COALESCE(SUM(points),0) FROM point_transactions WHERE user_id=?');
    $s->execute([$userId]); return (int)$s->fetchColumn();
}
function layout_header(string $title): void {
    $u=current_user(); ?>
    <!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=e($title)?> · <?=e(site_setting('site_name', APP_NAME))?></title><link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css"></head><body>
    <header class="topbar"><a class="brand" href="<?=BASE_URL?>/index.php">✦ <?=e(site_setting('site_name', APP_NAME))?></a><nav>
    <a href="<?=BASE_URL?>/about.php">About</a><a href="<?=BASE_URL?>/faq.php">FAQs</a><a href="<?=BASE_URL?>/contact.php">Contact</a>
    <?php if($u): ?>
      <a href="<?=BASE_URL?>/dashboard.php">Dashboard</a>
      <?php if($u['role']==='admin'): ?><a href="<?=BASE_URL?>/admin/index.php">Admin</a><?php else: ?><a href="<?=BASE_URL?>/redeem-code.php">Add points</a><a href="<?=BASE_URL?>/rewards.php">Rewards</a><?php endif; ?>
      <a href="<?=BASE_URL?>/settings.php">Settings</a><a href="<?=BASE_URL?>/logout.php">Logout</a>
    <?php else: ?><a href="<?=BASE_URL?>/login.php">Login</a><a class="nav-cta" href="<?=BASE_URL?>/register.php">Join now</a><?php endif; ?>
    </nav></header><?php if(site_setting('announcement', '') !== ''): ?><div class="announcement"><?=e(site_setting('announcement'))?></div><?php endif; ?><main class="container"><?php show_flash(); ?>
    <?php
}
function layout_footer(): void { ?>
    </main><footer>© <?=date('Y')?> <?=e(site_setting('site_name', APP_NAME))?> · <?=e(site_setting('footer_text', 'Customer Loyalty Rewards Programme'))?> · <a href="<?=BASE_URL?>/contact.php">Support</a></footer><script src="<?=BASE_URL?>/assets/js/app.js"></script></body></html>
    <?php
}

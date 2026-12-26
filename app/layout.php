<?php
declare(strict_types=1);

const BRAND = 'آرتان فرابین سپهر';
const PHONE = '09197214834';
const PHONE_LINK = '+989197214834';
const EMAIL = 'artanfarabinsepehr@gmail.com';
const ADDRESS = 'تهران، سعادت‌آباد، بلوار شهرداری';

function icon(string $name): string
{
    $paths = [
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3.2a2 2 0 0 1-.5 2.1l-1.3 1.3a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5l3.2.5a2 2 0 0 1 1.6 1.9Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'pin' => '<path d="M20 10c0 5-8 11-8 11s-8-6-8-11a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'shield' => '<path d="M12 22s7-3 7-10V5l-7-3-7 3v7c0 7 7 10 7 10Z"/><path d="m9 12 2 2 4-4"/>',
        'message' => '<path d="M21 11.5a8.6 8.6 0 0 1-9 8.5 10 10 0 0 1-3.4-.6L3 21l1.4-4.8A8 8 0 0 1 3 11.5 8.6 8.6 0 0 1 12 3a8.6 8.6 0 0 1 9 8.5Z"/><path d="M8 11h8m-8 3h5"/>',
        'arrow' => '<path d="M20 12H5m7-7-7 7 7 7"/>',
        'back' => '<path d="M4 12h15m-7-7 7 7-7 7"/>',
        'diagonal' => '<path d="M18 18 6 6m0 9V6h9"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-14 4h2m4 0h3m-9 3h2m4 0h3"/>',
        'building' => '<path d="M3 22h18M6 22V8h4m0 14V3h8v19M13 7h2m-2 4h2m-2 4h2m-2 4h2"/>',
        'users' => '<circle cx="12" cy="7" r="3"/><path d="M6 21v-2a6 6 0 0 1 12 0v2ZM4 5a3 3 0 0 0 0 6m16-6a3 3 0 0 1 0 6M2 19v-2a5 5 0 0 1 3-4m17 6v-2a5 5 0 0 0-3-4"/>',
        'star' => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8-6.2-3.3L5.8 21 7 14.2 2 9.3l6.9-1L12 2Z"/>',
        'clipboard' => '<path d="M9 5H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-3"/><rect x="9" y="2" width="6" height="5" rx="1"/><path d="M8 12h8m-8 5h8"/>',
        'house' => '<path d="m3 11 9-8 9 8m-2-2v12H5V9m5 12v-7h4v7"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'diamond' => '<path d="M2 9l4-5h12l4 5-10 12L2 9Zm0 0h20M6 4l6 17 6-17"/>',
        'user' => '<circle cx="12" cy="7" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'logout' => '<path d="M11 3H5v18h6m-2-9h12m-4-4 4 4-4 4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'moon' => '<path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? $paths['building']) . '</svg>';
}

function media(string $key, string $class = '', bool $priority = false, bool $backdrop = false, bool $decorative = false): string
{
    [$file, $alt] = media_catalog()[$key] ?? media_catalog()['hero'];
    return '<img src="' . e(asset('media/' . $file)) . '" class="' . e($class) . '" alt="' . e($decorative ? '' : $alt) . '"'
        . ($priority ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"')
        . ($backdrop ? ' data-glisse-backdrop' : '') . '>';
}

function nav_items(): array
{
    return ['main' => 'صفحه اصلی', 'about' => 'درباره ما', 'services' => 'خدمات', 'projects' => 'پروژه‌ها', 'contact' => 'تماس با ما'];
}

function section_tabs(string $class, string $label, string $home, string $active): void
{
    $icons = ['main' => 'house', 'about' => 'users', 'services' => 'clipboard', 'projects' => 'building', 'contact' => 'message'];
    ?>
    <div class="<?= e($class) ?> tab-mount" data-glisse-tabs data-label="<?= e($label) ?>">
        <nav class="plain-tabs" aria-label="<?= e($label) ?>">
            <?php foreach (nav_items() as $anchor => $text): ?>
                <a href="<?= e($home . '#' . $anchor) ?>"<?= $anchor === $active ? ' aria-current="location"' : '' ?>><?= icon($icons[$anchor]) ?><span><?= e($text) ?></span></a>
            <?php endforeach; ?>
        </nav>
    </div>
    <?php
}

function button_link(string $href, string $label, string $theme = 'glass', string $symbol = '', string $class = '', string $accessibleLabel = ''): void
{
    echo '<a class="' . e(trim('action action-' . $theme . ' ' . $class)) . '" href="' . e($href) . '" data-glass="regular" data-glass-action'
        . ($accessibleLabel ? ' aria-label="' . e($accessibleLabel) . '"' : '') . '><span class="action-content">'
        . ($symbol ? icon($symbol) : '') . e($label) . '</span></a>';
}

function form_button(string $label, string $theme = 'gold', string $symbol = ''): void
{
    echo '<span class="button-mount" data-glisse-button="' . e($theme) . '"><button class="action action-'
        . e($theme) . '" type="submit">' . ($symbol ? icon($symbol) : '') . '<span>' . e($label) . '</span></button></span>';
}

function text_field(string $label, string $name, string $value = '', string $type = 'text', array $attributes = []): void
{
    $attributes += ['required' => true];
    echo '<label class="field" for="field-' . e($name) . '"><span>' . e($label) . '</span><span class="input-mount" data-glisse-input><input id="field-'
        . e($name) . '" name="' . e($name) . '" type="' . e($type) . '" value="' . e($value) . '"';
    foreach ($attributes as $key => $val) {
        if ($val === true) {
            echo ' ' . e($key);
        } elseif ($val !== false) {
            echo ' ' . e($key) . '="' . e($val) . '"';
        }
    }
    echo '></span></label>';
}

function notice(?string $flash, array $errors = []): void
{
    if ($flash) {
        echo '<p class="notice notice-success" role="status">' . e($flash) . '</p>';
    }
    if ($errors) {
        echo '<div class="notice notice-error" role="alert"><ul>';
        foreach ($errors as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
    }
}

function section_heading(string $label, string $title, string $description = ''): void
{
    echo '<div class="section-heading"><span class="eyebrow">' . e($label) . '</span><h2>' . e($title) . '</h2>';
    if ($description) {
        echo '<p>' . e($description) . '</p>';
    }
    echo '</div>';
}

function page_top(string $title, string $page, ?array $user): void
{
    $home = url();
    $authPage = $user ? ($user['role'] === 'admin' ? 'admin' : 'account') : 'login';
    $authLabel = match ($authPage) {'admin' => 'پنل مدیریت', 'account' => 'حساب من', default => 'ورود'};
    $section = match ($page) {
        'home' => 'main',
        'projects', 'project' => 'projects',
        'service' => 'services',
        'consult' => 'contact',
        default => '',
    };
    ?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="طراحی، اجرا، مدیریت و نظارت پروژه‌های ساختمانی با آرتان فرابین سپهر.">
    <meta name="theme-color" content="#f8f6f1">
    <title><?= e($title . ' | ' . BRAND) ?></title>
    <link rel="icon" href="<?= e(asset('media/emblem.png')) ?>">
    <script src="<?= e(asset('scripts/theme.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(asset('styles/style.css')) ?>">
    <script defer src="<?= e(asset('scripts/glass.js')) ?>"></script>
</head>
<body class="page-<?= e($page) ?>">
<a class="skip-link" href="#content">رفتن به محتوای اصلی</a>
<div class="topbar"><div class="container topbar-inner">
    <span class="topbar-note"><?= icon('shield') ?> اعتماد شما، بزرگ‌ترین سرمایه ماست</span>
    <div class="topbar-contacts">
        <span class="topbar-address"><?= icon('pin') ?> <?= e(ADDRESS) ?></span>
        <a class="topbar-mail" href="mailto:<?= e(EMAIL) ?>"><?= icon('mail') ?> <bdi><?= e(EMAIL) ?></bdi></a>
        <a href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone') ?> <bdi><?= e(fa_number(PHONE)) ?></bdi></a>
    </div>
</div></div>
<header class="site-header">
    <div class="container nav-wrap" data-glass="regular">
        <a class="brand" href="<?= e($home) ?>">
            <img src="<?= e(asset('media/emblem.png')) ?>" width="54" height="56" alt="">
            <span><?= e(BRAND) ?><small>طراحی و اجرای پروژه‌های ساختمانی</small></span>
        </a>
        <?php section_tabs('site-nav', 'منوی اصلی', $home, $section); ?>
        <div class="nav-actions">
            <?php button_link(url($authPage), $authLabel, 'glass', 'user', 'account-link compact-action'); ?>
            <?php button_link(url('consult'), 'درخواست مشاوره', 'gold', 'message'); ?>
            <span class="theme-mount" data-theme-control>
                <template data-moon><?= icon('moon') ?></template>
                <template data-sun><?= icon('sun') ?></template>
            </span>
        </div>
        <details class="mobile-nav">
            <summary aria-label="منوی اصلی" data-glass="regular"><?= icon('menu') ?></summary>
            <div class="mobile-links">
                <?php section_tabs('mobile-tabs', 'منوی موبایل', $home, $section); ?>
                <?php button_link(url($authPage), $authLabel, 'glass', 'user', 'mobile-account compact-action'); ?>
            </div>
        </details>
    </div>
</header>
<?php
}

function page_bottom(string $page): void
{
    ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <img src="<?= e(asset('media/emblem.png')) ?>" width="66" height="66" alt="">
            <strong><?= e(BRAND) ?></strong>
            <p>ساختن آینده‌ای ماندگار با تکیه بر تخصص و تعهد مهندسی.</p>
        </div>
        <nav aria-label="دسترسی سریع">
            <h2>دسترسی سریع</h2>
            <?php foreach (nav_items() as $anchor => $label): ?>
                <a href="<?= e(url() . '#' . $anchor) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <nav aria-label="خدمات">
            <h2>خدمات ما</h2>
            <a href="<?= e(url() . '#services') ?>">اجرا و نظارت ساختمانی</a>
            <a href="<?= e(url() . '#services') ?>">بازسازی و مشارکت در ساخت</a>
            <a href="<?= e(url('consult')) ?>">مشاوره تخصصی</a>
        </nav>
        <address>
            <h2>اطلاعات تماس</h2>
            <a href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone') ?> <bdi><?= e(fa_number(PHONE)) ?></bdi></a>
            <a href="mailto:<?= e(EMAIL) ?>"><?= icon('mail') ?> <bdi><?= e(EMAIL) ?></bdi></a>
            <span><?= icon('pin') ?> <?= e(ADDRESS) ?></span>
        </address>
    </div>
    <div class="container footer-bottom"><span>تمامی حقوق این وب‌سایت متعلق به <?= e(BRAND) ?> است.</span><a href="<?= e(url('admin')) ?>">مدیریت سایت</a></div>
</footer>
</body>
</html>
<?php
}

function project_cards(array $projects): void
{
    if (!$projects) {
        echo '<p class="empty-state">پروژه‌ای برای نمایش وجود ندارد.</p>';
        return;
    }
    echo '<div class="projects-grid">';
    foreach ($projects as $project): ?>
        <article class="project-card">
            <a class="project-photo" href="<?= e(url('project', ['id' => $project['id']])) ?>" aria-label="<?= e($project['title']) ?>">
                <?= media($project['image'], '', false, true) ?>
                <span class="image-tag" data-glass="clear"><?= e($project['category']) ?></span>
            </a>
            <div class="project-info">
                <div>
                    <h3><a href="<?= e(url('project', ['id' => $project['id']])) ?>"><?= e($project['title']) ?></a></h3>
                    <span class="project-location"><?= icon('pin') ?> <?= e($project['location']) ?></span>
                </div>
                <a class="round-link" data-glass="regular" data-glass-action href="<?= e(url('project', ['id' => $project['id']])) ?>" aria-label="<?= e('جزئیات ' . $project['title']) ?>"><?= icon('diagonal') ?></a>
            </div>
        </article>
    <?php endforeach;
    echo '</div>';
}

function date_label(string $value): string
{
    $time = new DateTimeImmutable($value, new DateTimeZone('UTC'));
    return fa_number($time->setTimezone(new DateTimeZone('Asia/Tehran'))->format('Y/m/d · H:i'));
}

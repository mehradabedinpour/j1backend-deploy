<?php
$tabIcons = ['overview' => 'grid', 'projects' => 'building', 'services' => 'clipboard', 'consultations' => 'message', 'users' => 'users'];
?>
<main id="content" class="admin-page soft-edge">
    <div class="container admin-layout">
        <aside class="admin-menu" aria-label="منوی مدیریت">
            <div class="admin-menu-brand"><div class="admin-emblem"><img src="<?= e(asset('media/emblem.png')) ?>" width="38" height="38" alt=""></div><div><strong>پنل مدیریت</strong><small><?= e($user['name']) ?></small></div></div>
            <nav class="admin-nav" aria-label="بخش‌های مدیریت" data-glisse-sidebar>
                <?php foreach ($adminTabs as $key => $label): ?>
                    <a href="<?= e(url('admin', ['tab' => $key])) ?>"<?= $key === $tab ? ' aria-current="page"' : '' ?>><?= icon($tabIcons[$key]) ?><span><?= e($label) ?></span></a>
                <?php endforeach; ?>
            </nav>
            <div class="admin-menu-footer">
                <?php button_link(url(), 'مشاهده سایت', 'glass', 'house', 'compact-action'); ?>
                <form method="post" action="<?= e(url('logout')) ?>"><?php csrf_field(); form_button('خروج', 'glass', 'logout'); ?></form>
            </div>
        </aside>
        <section class="admin-main">
            <header class="panel-top admin-heading">
                <div><h1><?= e($adminTabs[$tab]) ?></h1>
                    <p><?= match ($tab) {
                        'projects' => 'نمونه‌کارها و ترتیب نمایش آن‌ها در سایت را مدیریت کنید.',
                        'services' => 'خدمات شرکت و محتوای نمایش‌داده‌شده در سایت را مدیریت کنید.',
                        'consultations' => 'درخواست‌های ثبت‌شده و وضعیت تماس با متقاضیان را بررسی کنید.',
                        'users' => 'حساب‌های ثبت‌شده و سطح دسترسی آن‌ها را مشاهده کنید.',
                        default => 'وضعیت محتوا و درخواست‌های مشاوره را مرور کنید.',
                    } ?></p>
                </div>
                <?php if ($catalogTab && !$editing): ?>
                    <?php button_link(url('admin', ['tab' => $tab, 'edit' => 'new']), $tab === 'projects' ? 'پروژه جدید' : 'خدمت جدید', 'gold', 'plus'); ?>
                <?php endif; ?>
            </header>
            <?php notice($flash, $errors); ?>
            <?php if ($tab === 'overview'): ?>
                <?php
                $totals = [
                    'projects' => 'پروژه منتشرشده',
                    'services' => 'خدمت فعال',
                    'consultations' => 'درخواست جدید',
                    'users' => 'کاربر ثبت‌شده',
                ];
                ?>
                <div class="admin-stats">
                    <?php foreach ($totals as $key => $label): ?>
                        <a class="admin-stat glass-panel" data-glass="regular" href="<?= e(url('admin', ['tab' => $key])) ?>">
                            <?= icon($tabIcons[$key]) ?><strong><?= e(fa_number($counts[$key])) ?></strong><span><?= e($label) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
                <div class="glass-panel admin-panel" data-glass="regular">
                    <div class="panel-top"><h2>آخرین درخواست‌ها</h2><?php button_link(url('admin', ['tab' => 'consultations']), 'همه درخواست‌ها', 'glass', 'arrow', 'compact-action'); ?></div>
                    <?php if (!$recent): ?><p class="empty-state">هنوز درخواستی ثبت نشده است.</p>
                    <?php else: ?>
                        <ul class="recent-list">
                        <?php foreach ($recent as $request): ?><li>
                            <span><?= e($request['name']) ?></span><bdi><?= e(date_label($request['created_at'])) ?></bdi>
                            <span class="status status-<?= e($request['status']) ?>"><?= e(statuses()[$request['status']]) ?></span>
                        </li><?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php elseif ($catalogTab && $editing): ?>
                <div class="admin-panel glass-panel" data-glass="regular">
                    <div class="panel-top">
                        <h2><?= !empty($record['id']) ? 'ویرایش' : 'ایجاد' ?> <?= $tab === 'projects' ? 'پروژه' : 'خدمت' ?></h2>
                        <?php button_link(url('admin', ['tab' => $tab]), 'بازگشت به فهرست', 'glass', 'back', 'compact-action'); ?>
                    </div>
                    <form method="post" class="stack-form admin-form">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="id" value="<?= e($record['id'] ?? '') ?>">
                        <?php text_field('عنوان', 'title', $record['title'] ?? '', attributes: ['minlength' => 2, 'maxlength' => 100]); ?>
                        <label class="field"><span>توضیحات</span><textarea name="description" rows="4" minlength="10" maxlength="2000" required><?= e($record['description'] ?? '') ?></textarea></label>
                        <?php if ($tab === 'projects'): ?>
                            <div class="field-row">
                                <?php text_field('نوع پروژه', 'category', $record['category'] ?? '', attributes: ['minlength' => 2, 'maxlength' => 60]); ?>
                                <?php text_field('موقعیت', 'location', $record['location'] ?? '', attributes: ['minlength' => 2, 'maxlength' => 120]); ?>
                            </div>
                        <?php endif; ?>
                        <div class="field-row">
                            <label class="field"><span>تصویر</span><select name="image" required>
                                <option value="">انتخاب تصویر از دارایی‌های سایت</option>
                                <?php foreach (media_catalog() as $key => [, $description]): ?>
                                    <option value="<?= e($key) ?>"<?= ($record['image'] ?? '') === $key ? ' selected' : '' ?>><?= e($description) ?></option>
                                <?php endforeach; ?>
                            </select></label>
                            <?php text_field('ترتیب نمایش', 'sort_order', (string) ($record['sort_order'] ?? '0'), 'number', ['min' => 0, 'max' => 9999]); ?>
                        </div>
                        <?php if ($tab === 'services'): ?>
                            <label class="field"><span>نماد خدمت</span><select name="icon">
                                <?php foreach (service_icons() as $key => $label): ?>
                                    <option value="<?= e($key) ?>"<?= ($record['icon'] ?? '') === $key ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select></label>
                        <?php endif; ?>
                        <label class="checkbox-field"><input type="checkbox" name="published" value="1" <?= (string) ($record['published'] ?? '1') === '1' ? 'checked' : '' ?>> نمایش در سایت</label>
                        <div><?php form_button('ذخیره تغییرات'); ?></div>
                    </form>
                </div>
            <?php elseif ($catalogTab): ?>
                <div class="admin-panel glass-panel" data-glass="regular">
                    <?php if (!$entries): ?><p class="empty-state">آیتمی ثبت نشده است.</p>
                    <?php else: ?>
                        <div class="table-scroll"><table>
                            <thead><tr><th>عنوان</th><th>ترتیب</th><th>وضعیت</th><th>عملیات</th></tr></thead>
                            <tbody><?php foreach ($entries as $entry): ?><tr>
                                <td><div class="table-entry"><?= media($entry['image'], 'table-image') ?><strong><?= e($entry['title']) ?></strong></div></td>
                                <td><?= e(fa_number($entry['sort_order'])) ?></td><td><span class="status status-<?= $entry['published'] ? 'closed' : 'neutral' ?>"><?= $entry['published'] ? 'منتشرشده' : 'پنهان' ?></span></td>
                                <td><?php button_link(url('admin', ['tab' => $tab, 'edit' => $entry['id']]), 'ویرایش', 'glass', '', 'compact-action', 'ویرایش ' . $entry['title']); ?></td>
                            </tr><?php endforeach; ?></tbody>
                        </table></div>
                    <?php endif; ?>
                </div>
            <?php elseif ($tab === 'consultations'): ?>
                <?php if (!$requests): ?><p class="empty-state">هنوز درخواستی ثبت نشده است.</p><?php endif; ?>
                <div class="requests-grid">
                    <?php foreach ($requests as $request): ?>
                        <article class="admin-panel glass-panel request-card" data-glass="regular">
                            <div class="panel-top"><h2><?= e($request['name']) ?></h2><span class="status status-<?= e($request['status']) ?>"><?= e(statuses()[$request['status']]) ?></span></div>
                            <p class="request-meta"><span><?= e($request['service_title'] ?? 'مشاوره عمومی') ?></span><span>پیگیری <?= e(fa_number($request['id'])) ?></span><bdi><?= e(date_label($request['created_at'])) ?></bdi></p>
                            <?php button_link('tel:' . $request['phone'], fa_number($request['phone']), 'glass', 'phone', 'compact-action'); ?>
                            <p class="preserve-lines"><?= e($request['message']) ?></p>
                            <form method="post" class="inline-form">
                                <?php csrf_field(); ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= e($request['id']) ?>">
                                <label class="field"><span>وضعیت درخواست</span><select name="status">
                                    <?php foreach (statuses() as $key => $label): ?>
                                        <option value="<?= e($key) ?>"<?= $request['status'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select></label>
                                <?php form_button('ذخیره', 'glass'); ?>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($tab === 'users'): ?>
                <div class="admin-panel glass-panel" data-glass="regular"><div class="table-scroll"><table>
                    <thead><tr><th>نام</th><th>ایمیل</th><th>نقش</th><th>زمان عضویت</th></tr></thead>
                    <tbody><?php foreach ($accounts as $account): ?><tr>
                        <td><?= e($account['name']) ?></td><td><bdi><?= e($account['email']) ?></bdi></td>
                        <td><?= $account['role'] === 'admin' ? 'مدیر' : 'کاربر' ?></td><td><bdi><?= e(date_label($account['created_at'])) ?></bdi></td>
                    </tr><?php endforeach; ?></tbody>
                </table></div></div>
            <?php endif; ?>
        </section>
    </div>
</main>

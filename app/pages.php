<?php if (in_array($page, ['login', 'register', 'consult'], true)): ?>
    <?php
    $register = $page === 'register';
    $consult = $page === 'consult';
    $next = query_string('next') === 'consult' ? ['next' => 'consult'] : [];
    $serviceValue = $_SERVER['REQUEST_METHOD'] === 'POST' ? submitted('service') : query_string('service');
    ?>
    <main id="content" class="form-scene soft-edge<?= $consult ? ' consult-scene' : '' ?>">
        <?= media($consult ? 'plans' : 'hero', 'scene-image', true, true, true) ?>
        <div class="container form-layout">
            <section class="form-panel glass-panel" data-glass="regular" aria-labelledby="form-title">
                <?php button_link(url(), 'صفحه اصلی', 'glass', 'back', 'compact-action'); ?>
                <h1 id="form-title"><?= e($title) ?></h1>
                <p class="form-intro"><?= $consult ? 'اطلاعات تماس و توضیحات پروژه را وارد کنید تا با شما تماس بگیریم.' : ($register ? 'حساب بسازید تا وضعیت درخواست‌های مشاوره را پیگیری کنید.' : 'برای مشاهده حساب و درخواست‌های مشاوره وارد شوید.') ?></p>
                <?php notice($flash, $errors); ?>
                <form method="post" class="stack-form">
                    <?php csrf_field(); ?>
                    <?php if ($consult || $register): ?>
                        <?php text_field('نام و نام خانوادگی', 'name', submitted('name') ?: ($consult ? ($user['name'] ?? '') : ''), attributes: ['minlength' => 2, 'maxlength' => 80, 'autocomplete' => 'name']); ?>
                    <?php endif; ?>
                    <?php if ($consult): ?>
                        <?php text_field('شماره تماس', 'phone', submitted('phone'), 'tel', ['dir' => 'ltr', 'maxlength' => 25, 'autocomplete' => 'tel']); ?>
                        <label class="field"><span>خدمت موردنیاز <small>اختیاری</small></span>
                            <select name="service">
                                <option value="">انتخاب خدمت</option>
                                <?php foreach ($services as $service): ?>
                                    <option value="<?= e($service['id']) ?>"<?= $serviceValue === (string) $service['id'] ? ' selected' : '' ?>><?= e($service['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="field"><span>توضیحات پروژه</span>
                            <textarea name="message" rows="4" minlength="10" maxlength="2000" required placeholder="نوع پروژه، موقعیت یا نیازتان را توضیح دهید."><?= e(submitted('message')) ?></textarea>
                        </label>
                    <?php else: ?>
                        <?php text_field('ایمیل', 'email', submitted('email'), 'email', ['dir' => 'ltr', 'maxlength' => 254, 'autocomplete' => 'username']); ?>
                        <?php text_field('رمز عبور', 'password', '', 'password', [
                            'dir' => 'ltr', 'maxlength' => 72, 'minlength' => $register ? 8 : false,
                            'autocomplete' => $register ? 'new-password' : 'current-password',
                            'aria-describedby' => $register ? 'password-hint' : false,
                        ]); ?>
                        <?php if ($register): ?>
                            <small id="password-hint" class="field-hint">حداقل ۸ نویسه</small>
                            <?php text_field('تکرار رمز عبور', 'confirm_password', '', 'password', ['dir' => 'ltr', 'autocomplete' => 'new-password', 'minlength' => 8, 'maxlength' => 72]); ?>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php form_button($consult ? 'ثبت درخواست مشاوره' : ($register ? 'ساخت حساب کاربری' : 'ورود به حساب'), symbol: $consult ? 'message' : 'user'); ?>
                </form>
                <?php if (!$consult): ?>
                    <p class="form-switch"><?= $register ? 'حساب دارید؟' : 'حساب ندارید؟' ?> <a href="<?= e(url($register ? 'login' : 'register', $next)) ?>"><?= $register ? 'وارد شوید' : 'ثبت‌نام کنید' ?></a></p>
                <?php elseif (!$user): ?>
                    <p class="form-switch">برای پیگیری درخواست در حساب کاربری، <a href="<?= e(url('login', ['next' => 'consult'])) ?>">پیش از ثبت وارد شوید</a>.</p>
                <?php endif; ?>
            </section>
        </div>
    </main>
<?php elseif ($page === 'projects'): ?>
    <main id="content" class="section projects-section inner-section soft-edge">
        <div class="container">
            <div class="page-intro panel-top">
                <div><span class="eyebrow eyebrow-start">نمونه کارهای آرتان</span><h1>پروژه‌ها</h1></div>
                <?php button_link(url() . '#projects', 'بازگشت به صفحه اصلی', 'glass', 'back'); ?>
            </div>
            <?php project_cards($projects); ?>
        </div>
    </main>
<?php elseif ($page === 'project' || $page === 'service'): ?>
    <main id="content" class="section inner-section soft-edge">
        <div class="container split-section detail-grid">
            <div class="split-copy">
                <?php button_link($page === 'project' ? url('projects') : url() . '#services', $page === 'project' ? 'همه پروژه‌ها' : 'همه خدمات', 'glass', 'back', 'compact-action'); ?>
                <h1><?= e($item['title']) ?></h1>
                <?php if ($page === 'project'): ?>
                    <p class="detail-meta"><?= icon('building') ?> <?= e($item['category']) ?> <span><?= icon('pin') ?> <?= e($item['location']) ?></span></p>
                <?php endif; ?>
                <p class="preserve-lines"><?= e($item['description']) ?></p>
                <div class="actions"><?php button_link(url('consult', $page === 'service' ? ['service' => $item['id']] : []), 'درخواست مشاوره', 'gold', 'message'); ?></div>
            </div>
            <figure class="about-photo"><?= media($item['image'], '', true) ?></figure>
        </div>
    </main>
<?php elseif ($page === 'account'): ?>
    <main id="content" class="section inner-section soft-edge">
        <div class="container account-layout">
            <section class="glass-panel account-card" data-glass="regular">
                <div class="panel-top">
                    <div><h1>حساب کاربری</h1><p><?= e($user['name']) ?> · <bdi><?= e($user['email']) ?></bdi></p></div>
                    <form method="post" action="<?= e(url('logout')) ?>"><?php csrf_field(); form_button('خروج', 'glass', 'logout'); ?></form>
                </div>
                <?php notice($flash); ?>
                <div class="panel-top account-title"><h2>درخواست‌های من</h2><?php button_link(url('consult'), 'درخواست جدید', 'gold', 'plus'); ?></div>
                <?php if (!$requests): ?>
                    <p class="empty-state">هنوز درخواستی ثبت نکرده‌اید.</p>
                <?php else: ?>
                    <div class="table-scroll"><table>
                        <thead><tr><th>شماره پیگیری</th><th>خدمت</th><th>زمان ثبت</th><th>وضعیت</th></tr></thead>
                        <tbody><?php foreach ($requests as $request): ?><tr>
                            <td><?= e(fa_number($request['id'])) ?></td><td><?= e($request['service_title'] ?? 'مشاوره عمومی') ?></td>
                            <td><bdi><?= e(date_label($request['created_at'])) ?></bdi></td><td><span class="status status-<?= e($request['status']) ?>"><?= e(statuses()[$request['status']]) ?></span></td>
                        </tr><?php endforeach; ?></tbody>
                    </table></div>
                <?php endif; ?>
            </section>
        </div>
    </main>
<?php else: ?>
    <main id="content" class="section inner-section soft-edge">
        <div class="container"><div class="page-intro">
            <h1><?= e($title) ?></h1>
            <p><?= match ($page) {
                'forbidden' => 'این صفحه به حسابی با دسترسی لازم نیاز دارد.',
                'error' => 'سایت موقتاً در دسترس نیست. لطفاً کمی بعد دوباره تلاش کنید.',
                default => 'می‌توانید از صفحه اصلی مسیر خود را ادامه دهید.',
            } ?></p>
            <?php button_link(url(), 'صفحه اصلی', 'gold'); ?>
        </div></div>
    </main>
<?php endif; ?>

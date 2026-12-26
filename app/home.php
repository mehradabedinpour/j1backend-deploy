<main id="content">
    <section class="hero" id="main" aria-labelledby="hero-title">
        <div class="hero-visual"><?= media('hero', 'hero-image', true, true) ?></div>
        <div class="container hero-layout">
            <div class="hero-copy">
                <span class="eyebrow eyebrow-start">شرکت پیمانکاری آرتان فرابین سپهر</span>
                <h1 id="hero-title">ساختن آینده،<br>با تکیه بر <em>تخصص و تعهد</em></h1>
                <p>با تکیه بر سال‌ها تجربه در صنعت ساختمان، از طراحی تا اجرا کنار شما هستیم تا پروژه‌تان را با کیفیتی ماندگار به واقعیت تبدیل کنیم.</p>
                <div class="actions">
                    <?php button_link('#projects', 'مشاهده پروژه‌ها', 'dark', 'arrow'); ?>
                    <?php button_link(url('consult'), 'شروع همکاری', 'gold'); ?>
                </div>
            </div>
            <a class="hero-caption" data-glass="clear" data-glass-action href="<?= e(url('projects')) ?>">
                <span class="caption-icon"><?= icon('building') ?></span>
                <span><strong>پروژه‌های آرتان</strong><small>نمونه کارهای معماری و ساخت</small></span>
                <?= icon('diagonal') ?>
            </a>
        </div>
    </section>

    <section class="stats soft-edge" aria-label="آرتان در یک نگاه">
        <div class="container stats-grid">
            <?php foreach ([
                ['calendar', '۱۵+', 'سال سابقه درخشان'],
                ['building', '۴۰+', 'پروژه موفق اجراشده'],
                ['users', '۳۰+', 'عضو متخصص و مجرب'],
                ['star', '۹۸٪', 'رضایت مشتریان'],
            ] as [$symbol, $value, $label]): ?>
                <div class="stat"><span class="stat-icon"><?= icon($symbol) ?></span><div><strong><?= e($value) ?></strong><span><?= e($label) ?></span></div></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section services-section soft-edge" id="services">
        <div class="container">
            <?php section_heading('خدمات ما', 'راهکارهای جامع در صنعت ساختمان', 'با تکیه بر تجربه، دانش فنی و تیم متخصص، مجموعه کاملی از خدمات ساختمانی را ارائه می‌دهیم.'); ?>
            <?php if (!$services): ?>
                <p class="empty-state">خدمتی برای نمایش وجود ندارد.</p>
            <?php endif; ?>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <article class="service-card">
                        <?= media($service['image'], 'service-photo', false, true) ?>
                        <div class="service-body">
                            <span class="service-icon" data-glass="regular"><?= icon($service['icon']) ?></span>
                            <h3><a href="<?= e(url('service', ['id' => $service['id']])) ?>"><?= e($service['title']) ?></a></h3>
                            <p><?= e($service['description']) ?></p>
                            <a class="round-link" data-glass="regular" data-glass-action href="<?= e(url('service', ['id' => $service['id']])) ?>" aria-label="<?= e('جزئیات ' . $service['title']) ?>"><?= icon('arrow') ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section projects-section soft-edge" id="projects">
        <div class="container">
            <div class="projects-heading">
                <?php section_heading('نمونه پروژه‌ها', 'پروژه‌های منتخب'); ?>
                <?php button_link(url('projects'), 'مشاهده همه پروژه‌ها', 'glass', 'arrow', 'projects-more compact-action'); ?>
            </div>
            <?php project_cards($projects); ?>
        </div>
    </section>

    <section class="values-section soft-edge" aria-labelledby="values-title" data-theme="dark">
        <div class="values-photo"><?= media('values', '', false, true) ?></div>
        <div class="container values-grid">
            <div class="values-copy">
                <span class="eyebrow eyebrow-start">ارزش‌های ما</span>
                <h2 id="values-title">کیفیت، شفافیت، تحویل به‌موقع</h2>
                <p>کیفیت ساخت، شفافیت در قراردادها و پایبندی به زمان‌بندی، اصولی هستند که در هر پروژه دنبال می‌کنیم.</p>
            </div>
            <ul class="values-list">
                <li data-glass="regular"><?= icon('clock') ?><strong>تحویل به‌موقع</strong><span>طبق برنامه‌ریزی</span></li>
                <li data-glass="regular"><?= icon('shield') ?><strong>شفافیت</strong><span>در قرارداد و اجرا</span></li>
                <li data-glass="regular"><?= icon('diamond') ?><strong>کیفیت</strong><span>در همه مراحل</span></li>
            </ul>
        </div>
    </section>

    <section class="section about-section soft-edge" id="about">
        <div class="container split-section">
            <div class="split-copy">
                <span class="eyebrow eyebrow-start">درباره ما</span>
                <h2>از ایده تا اجرا،<br>همراه مطمئن پروژه شما</h2>
                <p>شرکت آرتان فرابین سپهر با تکیه بر تیمی متخصص و مجرب، در زمینه طراحی، اجرا، مدیریت و نظارت پروژه‌های ساختمانی فعالیت می‌کند.</p>
                <p>هدف ما خلق فضاهایی ماندگار و ارزش‌آفرین با رعایت استانداردهای روز و توجه به نیازهای کارفرمایان است.</p>
                <div class="actions"><?php button_link('#services', 'آشنایی با خدمات', 'glass'); ?></div>
            </div>
            <figure class="about-photo"><?= media('about') ?></figure>
        </div>
    </section>

    <section class="contact-section soft-edge" id="contact">
        <div class="container split-section">
            <div class="split-copy">
                <span class="eyebrow eyebrow-start">مشاوره و ارتباط</span>
                <h2>برای شروع پروژه خود<br>با ما در ارتباط باشید</h2>
                <p>درباره نیازها، زمان‌بندی و مسیر اجرای پروژه‌تان با تیم ما گفتگو کنید.</p>
                <div class="actions">
                    <?php button_link(url('consult'), 'درخواست مشاوره', 'gold', 'message'); ?>
                    <?php button_link('tel:' . PHONE_LINK, fa_number(PHONE), 'glass', 'phone'); ?>
                </div>
            </div>
            <figure class="contact-photo"><?= media('plans', '', false, true) ?></figure>
        </div>
    </section>
</main>

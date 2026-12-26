<?php
declare(strict_types=1);

function media_catalog(): array
{
    return [
        'hero' => ['hero.jpg', 'ویلای مدرن در نور غروب'],
        'build' => ['build.jpg', 'ویلای ساخته‌شده با نمای سنگی و نورپردازی گرم'],
        'plans' => ['plans.jpg', 'نقشه‌های مهندسی و کلاه ایمنی روی میز کار'],
        'interior' => ['interior.jpg', 'فضای داخلی بازسازی‌شده با نورپردازی خطی'],
        'partner' => ['partner.jpg', 'نمای یک ساختمان چندطبقه'],
        'arman' => ['arman.jpg', 'ویلای مدرن آرمان'],
        'aban' => ['aban.jpg', 'نمای شیشه‌ای ساختمان اداری آبان'],
        'sepehr' => ['sepehr.jpg', 'نمای مجتمع مسکونی سپهر'],
        'values' => ['values.jpg', 'نمای ساختمان در نور عصر'],
        'about' => ['about.jpg', 'پروژه ساختمانی آرتان فرابین سپهر'],
    ];
}

function seed_catalog(PDO $db): void
{
    $services = [
        ['اجرای پروژه‌های ساختمانی', 'اجرای کامل پروژه با نظارت فنی و رعایت استانداردهای ساخت.', 'build', 'building'],
        ['مدیریت و نظارت پروژه', 'کنترل کیفیت، زمان و هزینه در تمامی مراحل اجرا.', 'plans', 'clipboard'],
        ['بازسازی و نوسازی', 'بازآفرینی فضاهای فرسوده و افزایش ارزش ملک.', 'interior', 'house'],
        ['مشارکت در ساخت', 'همکاری در پروژه‌های ساخت با توافق روشن و برنامه اجرایی مشخص.', 'partner', 'users'],
    ];
    $statement = $db->prepare('INSERT INTO services (title, description, image, icon, sort_order) VALUES (?, ?, ?, ?, ?)');
    foreach ($services as $index => $service) {
        $statement->execute([...$service, $index + 1]);
    }

    $projects = [
        ['ویلای مدرن آرمان', 'ویلایی', 'سرخرود، خانه دریا', 'ویلایی با طراحی مدرن، پنجره‌های وسیع و نورپردازی گرم.', 'arman'],
        ['ساختمان اداری آبان', 'اداری', 'تهران، سعادت‌آباد', 'ساختمان اداری با نمای شیشه‌ای و بهره‌گیری از نور طبیعی.', 'aban'],
        ['مجتمع مسکونی سپهر', 'مسکونی', 'تهران، ولنجک', 'مجتمع مسکونی چندطبقه با ترکیبی از متریال روشن و نورپردازی نما.', 'sepehr'],
    ];
    $statement = $db->prepare('INSERT INTO projects (title, category, location, description, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($projects as $index => $project) {
        $statement->execute([...$project, $index + 1]);
    }
}

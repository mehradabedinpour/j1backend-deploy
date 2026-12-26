<?php
declare(strict_types=1);

function auth_action(PDO $db, bool $register): array
{
    $email = strtolower(trim(submitted('email')));
    $name = trim(submitted('name'));
    $password = submitted('password');
    $limit = 'تعداد تلاش‌ها زیاد است. چند دقیقه دیگر دوباره امتحان کنید.';
    $invalid = 'ایمیل یا رمز عبور درست نیست.';

    if (!$register && (!rate_allowed($db, 'login', 28, 900) || !rate_allowed($db, 'login-account', 7, 900, $email))) {
        return [$limit];
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) > 72 || str_contains($password, "\0")) {
        return [$register ? 'ایمیل معتبر و رمز عبور مجاز وارد کنید.' : $invalid];
    }
    if (!$register) {
        $account = row($db, 'SELECT id, role, password_hash FROM users WHERE email = ?', [$email]);
        $hash = $account['password_hash'] ?? '$2y$10$abcdefghijklmnopqrstuuJzVFaR7ogKDhpiQYgF3ImLjTwWx5UiG';
        if (!password_verify($password, $hash) || !$account) {
            return [$invalid];
        }
        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            write($db, 'UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $account['id']]);
        }
        sign_in((int) $account['id']);
        redirect($account['role'] === 'admin' ? 'admin' : (query_string('next') === 'consult' ? 'consult' : 'account'));
    }

    $errors = [];
    if (!within($name, 2, 80)) {
        $errors[] = 'نام و نام خانوادگی باید بین ۲ تا ۸۰ نویسه باشد.';
    }
    if (!within($password, 8, 72)) {
        $errors[] = 'رمز عبور باید دست‌کم ۸ نویسه و حداکثر ۷۲ بایت باشد.';
    } elseif ($password !== submitted('confirm_password')) {
        $errors[] = 'تکرار رمز عبور با رمز عبور یکسان نیست.';
    }
    if ($errors) {
        return $errors;
    }
    if (!rate_allowed($db, 'register', 8, 900)) {
        return [$limit];
    }
    $created = row($db, 'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)
        ON CONFLICT(email) DO NOTHING RETURNING id', [$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    if (!$created) {
        return ['برای این ایمیل حساب وجود دارد. از صفحه ورود استفاده کنید.'];
    }
    sign_in((int) $created['id']);
    flash('حساب کاربری شما ساخته شد.');
    redirect(query_string('next') === 'consult' ? 'consult' : 'account');
}

function consultation_action(PDO $db, ?array $user): array
{
    $name = trim(submitted('name'));
    $phone = preg_replace('/[\s\-()]+/u', '', ascii_digits(trim(submitted('phone')))) ?? '';
    $message = trim(submitted('message'));
    $service = submitted('service');
    $serviceId = $service === '' ? null : filter_var($service, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $errors = [];
    if (!within($name, 2, 80)) {
        $errors[] = 'نام و نام خانوادگی باید بین ۲ تا ۸۰ نویسه باشد.';
    }
    if (!preg_match('/^\+?[0-9]{8,15}$/D', $phone)) {
        $errors[] = 'شماره تماس معتبر وارد کنید.';
    }
    if (!within($message, 10, 2000)) {
        $errors[] = 'توضیحات پروژه باید بین ۱۰ تا ۲۰۰۰ نویسه باشد.';
    }
    if ($serviceId !== null && (!$serviceId || !row($db, 'SELECT id FROM services WHERE id = ? AND published = 1', [$serviceId]))) {
        $errors[] = 'یکی از خدمات موجود را انتخاب کنید.';
    }
    if ($errors) {
        return $errors;
    }
    if (!rate_allowed($db, 'consult', 8, 1800)) {
        return ['تعداد درخواست‌ها زیاد است. کمی بعد دوباره امتحان کنید.'];
    }
    $created = row($db, 'INSERT INTO consultations (user_id, service_id, name, phone, message) VALUES (?, ?, ?, ?, ?) RETURNING id',
        [$user['id'] ?? null, $serviceId, $name, $phone, $message]);
    $code = fa_number($created['id']);
    flash("درخواست مشاوره با شماره پیگیری {$code} ثبت شد. برای هماهنگی با شما تماس می‌گیریم.");
    redirect($user ? 'account' : 'consult');
}

function statuses(): array
{
    return ['new' => 'جدید', 'reviewing' => 'در حال بررسی', 'closed' => 'بسته‌شده'];
}

function service_icons(): array
{
    return ['building' => 'ساختمان', 'clipboard' => 'نظارت', 'house' => 'خانه', 'users' => 'همکاری'];
}

function admin_action(PDO $db, string $tab): array
{
    $action = submitted('action');
    $id = filter_var(submitted('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($tab === 'consultations' && $action === 'status') {
        $status = submitted('status');
        if (!$id || !isset(statuses()[$status])
            || !write($db, 'UPDATE consultations SET status = ? WHERE id = ?', [$status, $id])) {
            return ['درخواست یا وضعیت انتخاب‌شده معتبر نیست.'];
        }
        flash('وضعیت درخواست ذخیره شد.');
        redirect('admin', ['tab' => $tab]);
    }
    if (!in_array($tab, ['projects', 'services'], true) || $action !== 'save' || (submitted('id') !== '' && !$id)) {
        return ['این عملیات معتبر نیست.'];
    }

    $title = trim(submitted('title'));
    $description = trim(submitted('description'));
    $image = submitted('image');
    $order = filter_var(ascii_digits(submitted('sort_order')), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999]]);
    $published = submitted('published') === '1' ? 1 : 0;
    $errors = [];
    if (!within($title, 2, 100) || !within($description, 10, 2000)) {
        $errors[] = 'عنوان باید بین ۲ تا ۱۰۰ و توضیحات بین ۱۰ تا ۲۰۰۰ نویسه باشد.';
    }
    if ($order === false || !isset(media_catalog()[$image])) {
        $errors[] = 'تصویر موجود و ترتیب نمایش بین ۰ تا ۹۹۹۹ را انتخاب کنید.';
    }
    $values = [$title, $description, $image, $order, $published];
    $columns = 'title, description, image, sort_order, published';
    $assignment = 'title = ?, description = ?, image = ?, sort_order = ?, published = ?';
    if ($tab === 'projects') {
        $category = trim(submitted('category'));
        $location = trim(submitted('location'));
        if (!within($category, 2, 60) || !within($location, 2, 120)) {
            $errors[] = 'نوع و موقعیت پروژه را وارد کنید.';
        }
        array_push($values, $category, $location);
        $columns .= ', category, location';
        $assignment .= ', category = ?, location = ?';
    } else {
        $icon = submitted('icon');
        if (!isset(service_icons()[$icon])) {
            $errors[] = 'نماد خدمت را از فهرست انتخاب کنید.';
        }
        $values[] = $icon;
        $columns .= ', icon';
        $assignment .= ', icon = ?';
    }
    if ($errors) {
        return $errors;
    }
    if ($id) {
        if (!write($db, "UPDATE {$tab} SET {$assignment} WHERE id = ?", [...$values, $id])) {
            return ['آیتم انتخاب‌شده پیدا نشد.'];
        }
    } else {
        $placeholders = implode(', ', array_fill(0, count($values), '?'));
        write($db, "INSERT INTO {$tab} ({$columns}) VALUES ({$placeholders})", $values);
    }
    flash('تغییرات ذخیره شد.');
    redirect('admin', ['tab' => $tab]);
}

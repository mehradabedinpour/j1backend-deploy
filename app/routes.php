<?php
declare(strict_types=1);

const ROUTES = [
    'home' => ['title' => 'شرکت ساختمانی'],
    'login' => ['title' => 'ورود', 'access' => 'guest', 'post' => true],
    'register' => ['title' => 'ثبت‌نام', 'access' => 'guest', 'post' => true],
    'consult' => ['title' => 'درخواست مشاوره', 'post' => true],
    'projects' => ['title' => 'پروژه‌ها'],
    'project' => ['title' => 'جزئیات پروژه'],
    'service' => ['title' => 'جزئیات خدمت'],
    'account' => ['title' => 'حساب کاربری', 'access' => 'member', 'form' => true],
    'admin' => ['title' => 'پنل مدیریت', 'access' => 'admin', 'post' => true],
    'logout' => ['post' => true],
];

const ADMIN_TABS = [
    'overview' => 'پیشخوان',
    'projects' => 'پروژه‌ها',
    'services' => 'خدمات',
    'consultations' => 'درخواست‌های مشاوره',
    'users' => 'کاربران',
];

function handle_request(Request $request): void
{
    $page = $request->page;
    $tab = query_string('tab');
    $tab = isset(ADMIN_TABS[$tab]) ? $tab : 'overview';
    if ($request->method === 'POST' && !$request->errors) {
        if ($page === 'logout') {
            sign_out();
            redirect();
        }
        $request->errors = match ($page) {
            'login', 'register' => auth_action(database(), $page === 'register'),
            'consult' => consultation_action(database(), $request->user),
            'admin' => admin_action(database(), $tab),
        };
        if ($request->errors) {
            http_response_code(422);
        }
    }

    $data = [];
    if ($request->method !== 'HEAD' && session_form($request)) {
        csrf_token();
        $data['flash'] = read_flash();
    }
    close_session();

    $title = $request->route['title'];
    if ($page === 'project' || $page === 'service') {
        $id = filter_var(query_string('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $table = $page === 'project' ? 'projects' : 'services';
        $item = $id ? row(database(), "SELECT * FROM {$table} WHERE id = ? AND published = 1", [$id]) : null;
        if (!$item) {
            render_http_error($request, 404, 'missing');
            return;
        }
        $data['item'] = $item;
        $title = $item['title'];
    }
    if ($page === 'admin') {
        $data += admin_view_data(database(), $request, $tab);
    }
    if ($request->method === 'HEAD') {
        return;
    }
    $data += match ($page) {
        'home' => ['services' => public_services(database()), 'projects' => public_projects(database(), true)],
        'consult' => ['services' => rows(database(), 'SELECT id, title FROM services WHERE published = 1 ORDER BY sort_order, id')],
        'projects' => ['projects' => public_projects(database())],
        'account' => ['requests' => rows(database(), 'SELECT c.id, c.status, c.created_at, s.title AS service_title
            FROM consultations c LEFT JOIN services s ON s.id = c.service_id WHERE c.user_id = ? ORDER BY c.id DESC', [$request->user['id']])],
        default => [],
    };
    render_page($request, $page, $title, $data);
}

function public_services(PDO $db): array
{
    return rows($db, 'SELECT id, title, description, image, icon FROM services WHERE published = 1 ORDER BY sort_order, id');
}

function public_projects(PDO $db, bool $featuredOnly = false): array
{
    return rows($db, 'SELECT id, title, category, location, image FROM projects WHERE published = 1 ORDER BY sort_order, id'
        . ($featuredOnly ? ' LIMIT 3' : ''));
}

function admin_view_data(PDO $db, Request $request, string $tab): array
{
    $catalogTab = in_array($tab, ['projects', 'services'], true);
    $edit = query_string('edit');
    $posted = $request->method === 'POST';
    $editing = $catalogTab && ($edit !== '' || $posted);
    $record = [];
    if ($editing && $posted) {
        foreach (['id', 'title', 'description', 'image', 'icon', 'sort_order', 'published', 'category', 'location'] as $field) {
            $record[$field] = submitted($field);
        }
    } elseif ($editing && $edit !== 'new') {
        $record = row($db, "SELECT * FROM {$tab} WHERE id = ?", [$edit]) ?? [];
        if (!$record) {
            $request->errors[] = 'آیتم انتخاب‌شده پیدا نشد.';
            $editing = false;
            http_response_code(404);
        }
    }

    $data = ['adminTabs' => ADMIN_TABS] + compact('tab', 'catalogTab', 'editing', 'record');
    if ($request->method === 'HEAD' || $editing) {
        return $data;
    }
    if ($catalogTab) {
        $data['entries'] = rows($db, "SELECT id, title, image, sort_order, published FROM {$tab} ORDER BY sort_order, id");
        return $data;
    }
    return $data + match ($tab) {
        'overview' => [
            'counts' => row($db, "SELECT
                (SELECT COUNT(*) FROM projects WHERE published = 1) AS projects,
                (SELECT COUNT(*) FROM services WHERE published = 1) AS services,
                (SELECT COUNT(*) FROM consultations WHERE status = 'new') AS consultations,
                (SELECT COUNT(*) FROM users) AS users"),
            'recent' => rows($db, 'SELECT id, name, status, created_at FROM consultations ORDER BY id DESC LIMIT 5'),
        ],
        'consultations' => ['requests' => rows($db, 'SELECT c.id, c.name, c.phone, c.message, c.status, c.created_at, s.title AS service_title
            FROM consultations c LEFT JOIN services s ON s.id = c.service_id ORDER BY c.id DESC')],
        'users' => ['accounts' => rows($db, 'SELECT name, email, role, created_at FROM users ORDER BY id DESC')],
    };
}

function render_http_error(Request $request, int $status, string $page): void
{
    close_session();
    http_response_code($status);
    if ($request->method !== 'HEAD') {
        render_page($request, $page, match ($status) {
            403 => 'دسترسی محدود است',
            405 => 'این روش درخواست پشتیبانی نمی‌شود',
            500 => 'خطای سرور',
            default => 'صفحه پیدا نشد',
        });
    }
}

function render_page(Request $request, string $page, string $title, array $data = []): void
{
    $user = $request->user;
    $errors = $request->errors;
    extract($data, EXTR_SKIP);
    $flash ??= null;

    ob_start();
    try {
        page_top($title, $page, $user);
        $view = match ($page) {
            'home' => 'home.php',
            'admin' => 'admin.php',
            default => 'pages.php',
        };
        require __DIR__ . '/' . $view;
        page_bottom($page);
        ob_end_flush();
    } catch (Throwable $exception) {
        ob_end_clean();
        throw $exception;
    }
}

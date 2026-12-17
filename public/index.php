<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim(rawurldecode($path), '/');

if ($method === 'OPTIONS' && str_starts_with($path, '/api/')) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Authorization, Content-Type, X-API-Key');
    http_response_code(204);
    exit;
}

// [method, regex, handler]
$routes = [
    ['GET',  '#^/$#', 'page_home'],
    ['POST', '#^/shorten$#', 'link_shorten_ajax'],
    ['GET',  '#^/pricing$#', 'page_pricing'],
    ['GET',  '#^/developers$#', 'page_developers'],
    ['GET',  '#^/help$#', 'page_help'],
    ['GET',  '#^/contact$#', 'page_contact'],
    ['POST', '#^/contact$#', 'page_contact_post'],
    ['GET',  '#^/report$#', 'page_report'],
    ['POST', '#^/report$#', 'page_report_post'],
    ['GET',  '#^/qr$#', 'page_qr'],
    ['GET',  '#^/page/([a-z\-]+)$#', 'page_static'],
    ['GET',  '#^/robots\.txt$#', 'page_robots'],

    ['GET',  '#^/user/login$#', 'auth_login'],
    ['POST', '#^/user/login$#', 'auth_login_post'],
    ['GET',  '#^/user/register$#', 'auth_register'],
    ['POST', '#^/user/register$#', 'auth_register_post'],
    ['POST', '#^/user/logout$#', 'auth_logout'],
    ['GET',  '#^/user/settings$#', 'user_settings'],
    ['POST', '#^/user/settings$#', 'user_settings_post'],

    ['GET',  '#^/user/dashboard$#', 'dash_index'],
    ['GET',  '#^/user/links/new$#', 'dash_new'],
    ['POST', '#^/user/links$#', 'dash_create'],
    ['GET',  '#^/user/links/export$#', 'dash_export'],
    ['GET',  '#^/user/links/(\d+)$#', 'dash_edit'],
    ['POST', '#^/user/links/(\d+)$#', 'dash_update'],
    ['POST', '#^/user/links/(\d+)/delete$#', 'dash_delete'],
    ['POST', '#^/user/links/(\d+)/toggle$#', 'dash_toggle'],
    ['GET',  '#^/user/links/(\d+)/stats$#', 'dash_stats'],

    ['GET',  '#^/user/bio$#', 'bio_edit'],
    ['POST', '#^/user/bio$#', 'bio_save'],
    ['GET',  '#^/@([A-Za-z0-9_-]{3,40})$#', 'bio_public'],

    ['GET',  '#^/admin$#', 'admin_index'],
    ['GET',  '#^/admin/users$#', 'admin_users'],
    ['POST', '#^/admin/users/(\d+)/(ban|unban|promote|demote|delete)$#', 'admin_user_action'],
    ['GET',  '#^/admin/links$#', 'admin_links'],
    ['POST', '#^/admin/links/(\d+)/(toggle|delete)$#', 'admin_link_action'],
    ['GET',  '#^/admin/reports$#', 'admin_reports'],
    ['POST', '#^/admin/reports/(\d+)/(resolve|disable|dismiss)$#', 'admin_report_action'],
    ['GET',  '#^/admin/blocked$#', 'admin_blocked'],
    ['POST', '#^/admin/blocked$#', 'admin_blocked_add'],
    ['POST', '#^/admin/blocked/(\d+)/delete$#', 'admin_blocked_delete'],
    ['GET',  '#^/admin/messages$#', 'admin_messages'],

    ['GET',    '#^/api/v1/me$#', 'api_me'],
    ['GET',    '#^/api/v1/links$#', 'api_links_list'],
    ['POST',   '#^/api/v1/links$#', 'api_links_create'],
    ['GET',    '#^/api/v1/links/([a-z0-9_-]+)/stats$#', 'api_links_stats'],
    ['GET',    '#^/api/v1/links/([a-z0-9_-]+)$#', 'api_links_get'],
    ['PUT',    '#^/api/v1/links/([a-z0-9_-]+)$#', 'api_links_update'],
    ['PATCH',  '#^/api/v1/links/([a-z0-9_-]+)$#', 'api_links_update'],
    ['DELETE', '#^/api/v1/links/([a-z0-9_-]+)$#', 'api_links_delete'],

    ['POST', '#^/([A-Za-z0-9_-]{1,64})$#', 'redirect_unlock'],
    ['GET',  '#^/([A-Za-z0-9_-]{1,64})(\+)?$#', 'redirect_go'],
];

foreach ($routes as [$m, $re, $handler]) {
    if ($m === $method && preg_match($re, $path, $mt)) {
        $handler(array_slice($mt, 1));
        exit;
    }
}

if (str_starts_with($path, '/api/')) {
    json_out(['ok' => false, 'error' => 'Endpoint không tồn tại.'], 404);
}
abort(404, 'Trang bạn tìm không tồn tại.');

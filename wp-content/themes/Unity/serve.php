<?php
// Router + WP-stub for PHP built-in server to preview theme without WP
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$requested = __DIR__ . $uri;
if ($uri !== '/' && file_exists($requested)) {
    return false; // serve the requested resource as-is
}

// Minimal WP function stubs used by the theme
function get_header() { include __DIR__ . '/header.php'; }
function get_footer() { include __DIR__ . '/footer.php'; }
function get_template_part($slug, $name = null) {
    $path = __DIR__ . '/' . $slug . '.php';
    if (file_exists($path)) include $path;
}
function bloginfo($show = '') { if ($show === 'charset') echo 'utf-8'; }
function language_attributes() { echo ''; }
function body_class($classes = '') { echo 'class="preview"'; }
function esc_url($url) { return $url; }
function get_template_directory_uri() { return ''; }
function home_url($path = '/') { return $path; }
function wp_head() { /* noop */ }
function wp_footer() { /* noop */ }
function wp_nav_menu($args = []) {
    echo '<ul><li><a href="/">Home</a></li><li><a href="/memberships/">Memberships</a></li><li><a href="/help/#contact">Contact</a></li><li><a href="/locations/">Locations</a></li></ul>';
}
// Basic stubs for escaping and query vars used in templates
function esc_attr($text) { return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function esc_html($text) { return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function get_query_var($key, $default = null) {
    // Try GET parameters first, then return default
    if (isset($_GET[$key])) return $_GET[$key];
    return $default;
}

// Allow previewing page templates by adding ?template=locations.php
function is_page_template($template) {
    if (isset($_GET['template']) && $_GET['template'] === $template) return true;
    return false;
}

// Include index (the theme's entry file)
include __DIR__ . '/index.php';

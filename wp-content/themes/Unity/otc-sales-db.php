<?php
/**
 * Gym Unity - OTC (Over-The-Counter) Sales Database & Helper
 */

if (!defined('ABSPATH') && !defined('SHORTINIT')) {
    // If called standalone, load wp-load if possible
    $wpLoad = dirname(__DIR__, 3) . '/wp-load.php';
    if (file_exists($wpLoad)) {
        require_once $wpLoad;
    }
}

/**
 * Normalise site name (gracefully handles typos like 'lichfied')
 */
function unity_normalize_site_name($raw) {
    $raw = strtolower(trim((string)$raw));
    if ($raw === '') return 'Unassigned';
    if (strpos($raw, 'lich') !== false) return 'Lichfield';
    if (strpos($raw, 'frad') !== false) return 'Fradley';
    if (strpos($raw, 'burt') !== false) return 'Burton';
    if (strpos($raw, 'tamw') !== false) return 'Tamworth';
    return ucfirst($raw);
}

/**
 * Ensure the OTC sales table exists in the database
 */
function unity_create_otc_sales_table() {
    global $wpdb;
    if (!isset($wpdb) || !is_object($wpdb)) return false;

    $table = $wpdb->prefix . 'unity_otc_sales';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        site VARCHAR(100) NOT NULL,
        drink VARCHAR(100) NOT NULL,
        customer_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        visit_date VARCHAR(50) NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY site_idx (site),
        KEY drink_idx (drink),
        KEY created_idx (created_at)
    ) $charset_collate;";

    if (function_exists('dbDelta')) {
        dbDelta($sql);
    } else {
        $wpdb->query($sql);
    }
    return true;
}

/**
 * Record a new OTC drink sale
 */
function unity_record_otc_sale($data) {
    $drink = trim($data['drink'] ?? '');
    if ($drink === '') return false;

    $site = unity_normalize_site_name($data['site'] ?? '');
    $customer = trim($data['customer_name'] ?? ($data['firstName'] ?? ''));
    $email = trim($data['email'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $visitDate = trim($data['visit_date'] ?? ($data['visitDate'] ?? ''));
    $time = function_exists('current_time') ? current_time('mysql') : date('Y-m-d H:i:s');

    // 1. Save to WordPress MySQL database
    global $wpdb;
    if (isset($wpdb) && is_object($wpdb)) {
        try {
            unity_create_otc_sales_table();
            $table = $wpdb->prefix . 'unity_otc_sales';
            $wpdb->insert($table, [
                'site'          => $site,
                'drink'         => $drink,
                'customer_name' => $customer,
                'email'         => $email,
                'phone'         => $phone,
                'visit_date'    => $visitDate,
                'created_at'    => $time,
            ], ['%s', '%s', '%s', '%s', '%s', '%s', '%s']);
        } catch (\Throwable $e) {
            // Silently continue to JSON fallback
        }
    }

    // 2. Also save to otc-sales.json as zero-fail fallback
    $jsonFile = __DIR__ . '/otc-sales.json';
    $existing = [];
    if (file_exists($jsonFile)) {
        $decoded = json_decode(file_get_contents($jsonFile), true);
        if (is_array($decoded)) $existing = $decoded;
    }
    $existing[] = [
        'id'            => count($existing) + 1,
        'site'          => $site,
        'drink'         => $drink,
        'customer_name' => $customer,
        'email'         => $email,
        'phone'         => $phone,
        'visit_date'    => $visitDate,
        'created_at'    => $time,
    ];
    @file_put_contents($jsonFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    return true;
}

/**
 * Retrieve all OTC sales records (from MySQL or fallback JSON)
 */
function unity_get_otc_sales($siteFilter = null) {
    global $wpdb;
    $rows = [];

    // Try MySQL first
    if (isset($wpdb) && is_object($wpdb)) {
        $table = $wpdb->prefix . 'unity_otc_sales';
        $suppress = $wpdb->suppress_errors(true);
        $query = "SELECT * FROM $table ORDER BY created_at DESC";
        $results = $wpdb->get_results($query, ARRAY_A);
        $wpdb->suppress_errors($suppress);
        if (!empty($results) && is_array($results)) {
            $rows = $results;
        }
    }

    // Fall back to JSON file if DB has no records or DB is unavailable
    if (empty($rows)) {
        $jsonFile = __DIR__ . '/otc-sales.json';
        if (file_exists($jsonFile)) {
            $decoded = json_decode(file_get_contents($jsonFile), true);
            if (is_array($decoded)) {
                $rows = array_reverse($decoded);
            }
        }
    }

    // Filter by site if requested
    if (!empty($siteFilter) && $siteFilter !== 'all') {
        $normFilter = strtolower($siteFilter);
        $rows = array_filter($rows, function($r) use ($normFilter) {
            return strtolower($r['site'] ?? '') === $normFilter;
        });
    }

    return $rows;
}

/**
 * Calculate OTC sales summaries by site and by drink flavour
 */
function unity_get_otc_summary() {
    $all = unity_get_otc_sales();
    $summary = [
        'total' => count($all),
        'by_site' => [
            'Lichfield' => 0,
            'Fradley'   => 0,
            'Burton'    => 0,
            'Tamworth'  => 0,
            'Other'     => 0,
        ],
        'by_drink' => [
            'Monster Ultra'        => 0,
            'Monster Ultra Fiesta' => 0,
            'Still Spring Water'   => 0,
            'Other'                => 0,
        ],
        'recent' => array_slice($all, 0, 100),
    ];

    foreach ($all as $item) {
        $site = $item['site'] ?? 'Other';
        if (isset($summary['by_site'][$site])) {
            $summary['by_site'][$site]++;
        } else {
            $summary['by_site']['Other']++;
        }

        $drink = $item['drink'] ?? 'Other';
        if (strpos($drink, 'Fiesta') !== false || strpos($drink, 'Guava') !== false || strpos($drink, 'Rosa') !== false) {
            $summary['by_drink']['Monster Ultra Fiesta']++;
        } elseif (strpos($drink, 'Water') !== false) {
            $summary['by_drink']['Still Spring Water']++;
        } elseif (strpos($drink, 'Ultra') !== false) {
            $summary['by_drink']['Monster Ultra']++;
        } else {
            $summary['by_drink']['Other']++;
        }
    }

    return $summary;
}

/**
 * Delete a single OTC sale by ID
 */
function unity_delete_otc_sale($id) {
    global $wpdb;
    if (isset($wpdb) && is_object($wpdb)) {
        $table = $wpdb->prefix . 'unity_otc_sales';
        $wpdb->delete($table, ['id' => (int)$id], ['%d']);
    }

    $jsonFile = __DIR__ . '/otc-sales.json';
    if (file_exists($jsonFile)) {
        $decoded = json_decode(file_get_contents($jsonFile), true);
        if (is_array($decoded)) {
            $filtered = array_values(array_filter($decoded, function($item) use ($id) {
                return (string)($item['id'] ?? '') !== (string)$id;
            }));
            @file_put_contents($jsonFile, json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }
    }
    return true;
}

/**
 * Clear all recorded OTC sales
 */
function unity_clear_all_otc_sales() {
    global $wpdb;
    if (isset($wpdb) && is_object($wpdb)) {
        $table = $wpdb->prefix . 'unity_otc_sales';
        $wpdb->query("TRUNCATE TABLE $table");
    }

    $jsonFile = __DIR__ . '/otc-sales.json';
    if (file_exists($jsonFile)) {
        @file_put_contents($jsonFile, json_encode([], JSON_PRETTY_PRINT));
    }
    return true;
}

/**
 * Handle CSV Export
 */
function unity_export_otc_sales_csv() {
    $sales = unity_get_otc_sales();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="gymunity-otc-sales-' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Date & Time', 'Site', 'Drink Flavour', 'Customer Name', 'Email', 'Phone', 'Visit Date']);

    foreach ($sales as $sale) {
        fputcsv($output, [
            $sale['id'] ?? '',
            $sale['created_at'] ?? '',
            $sale['site'] ?? '',
            $sale['drink'] ?? '',
            $sale['customer_name'] ?? '',
            $sale['email'] ?? '',
            $sale['phone'] ?? '',
            $sale['visit_date'] ?? '',
        ]);
    }
    fclose($output);
    exit;
}

/**
 * Render the OTC Sales Dashboard HTML (used by both WP-Admin and standalone otc-sales.php)
 */
function unity_render_otc_dashboard_html($is_standalone = false) {
    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        unity_export_otc_sales_csv();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['otc_action']) && $_POST['otc_action'] === 'clear_all') {
            unity_clear_all_otc_sales();
            $redirect = remove_query_arg(['export', 'deleted', 'cleared']);
            echo '<script>window.location.href = "' . esc_url(add_query_arg('cleared', '1', $redirect)) . '";</script>';
            echo '<meta http-equiv="refresh" content="0;url=' . esc_url(add_query_arg('cleared', '1', $redirect)) . '">';
            exit;
        }
        if (isset($_POST['otc_action']) && $_POST['otc_action'] === 'delete_one' && !empty($_POST['sale_id'])) {
            unity_delete_otc_sale($_POST['sale_id']);
            $redirect = remove_query_arg(['export', 'deleted', 'cleared']);
            echo '<script>window.location.href = "' . esc_url(add_query_arg('deleted', '1', $redirect)) . '";</script>';
            echo '<meta http-equiv="refresh" content="0;url=' . esc_url(add_query_arg('deleted', '1', $redirect)) . '">';
            exit;
        }
    }

    $summary = unity_get_otc_summary();
    $sales = unity_get_otc_sales();
    $total = $summary['total'];
    $bySite = $summary['by_site'];
    $byDrink = $summary['by_drink'];
    ?>
    <div class="unity-otc-wrap">
        <style>
            .unity-otc-wrap {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
                color: #2c3338;
                max-width: 1200px;
                margin: <?php echo $is_standalone ? '40px auto' : '20px 20px 40px 0'; ?>;
                padding: <?php echo $is_standalone ? '0 20px' : '0'; ?>;
            }
            .unity-otc-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 16px;
                background: #07131f;
                color: #fff;
                padding: 24px 28px;
                border-radius: 6px;
                margin-bottom: 24px;
                box-shadow: 0 4px 14px rgba(0,0,0,0.15);
            }
            .unity-otc-header h1 {
                margin: 0;
                font-size: 24px;
                font-weight: 700;
                color: #fff;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .unity-otc-header p {
                margin: 4px 0 0;
                color: rgba(255,255,255,0.7);
                font-size: 13px;
            }
            .unity-otc-header-actions {
                display: flex;
                gap: 10px;
            }
            .unity-otc-btn {
                background: #004BA6;
                color: #fff;
                border: none;
                padding: 10px 18px;
                border-radius: 4px;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                transition: background 0.2s;
            }
            .unity-otc-btn:hover {
                background: #00387b;
                color: #fff;
            }
            .unity-otc-btn--secondary {
                background: rgba(255,255,255,0.15);
                border: 1px solid rgba(255,255,255,0.25);
            }
            .unity-otc-btn--secondary:hover {
                background: rgba(255,255,255,0.25);
            }
            .unity-otc-btn--danger {
                background: rgba(214, 54, 56, 0.2);
                border: 1px solid rgba(214, 54, 56, 0.5);
                color: #ff8082;
            }
            .unity-otc-btn--danger:hover {
                background: #d63638;
                color: #fff;
            }
            .unity-otc-btn--row-del {
                background: transparent;
                border: 1px solid #dcdcde;
                color: #b32d2e;
                padding: 4px 8px;
                border-radius: 3px;
                font-size: 11px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .unity-otc-btn--row-del:hover {
                background: #d63638;
                border-color: #d63638;
                color: #fff;
            }
            .unity-otc-notice {
                padding: 12px 18px;
                border-radius: 4px;
                margin-bottom: 20px;
                font-size: 13px;
                font-weight: 500;
            }
            .unity-otc-notice--success {
                background: #edfaef;
                border-left: 4px solid #00a32a;
                color: #135e26;
            }
            .unity-otc-stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
                margin-bottom: 24px;
            }
            .unity-otc-stat-card {
                background: #fff;
                border: 1px solid #dcdcde;
                border-radius: 6px;
                padding: 18px 20px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.04);
                position: relative;
                overflow: hidden;
            }
            .unity-otc-stat-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 4px;
                height: 100%;
                background: #004BA6;
            }
            .unity-otc-stat-card--total::before { background: #2271b1; }
            .unity-otc-stat-card--lichfield::before { background: #00a32a; }
            .unity-otc-stat-card--fradley::before { background: #dba617; }
            .unity-otc-stat-card--burton::before { background: #d63638; }
            .unity-otc-stat-card--tamworth::before { background: #826eb4; }

            .unity-otc-stat-label {
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: #646970;
                margin-bottom: 6px;
            }
            .unity-otc-stat-value {
                font-size: 32px;
                font-weight: 700;
                color: #1d2327;
                line-height: 1.1;
            }
            .unity-otc-stat-sub {
                font-size: 11px;
                color: #8c8f94;
                margin-top: 4px;
            }

            .unity-otc-drinks-row {
                background: #fff;
                border: 1px solid #dcdcde;
                border-radius: 6px;
                padding: 16px 20px;
                margin-bottom: 24px;
                display: flex;
                align-items: center;
                gap: 20px;
                flex-wrap: wrap;
            }
            .unity-otc-drinks-title {
                font-size: 13px;
                font-weight: 700;
                text-transform: uppercase;
                color: #1d2327;
            }
            .unity-otc-drink-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #f0f0f1;
                border: 1px solid #c3c4c7;
                border-radius: 20px;
                padding: 6px 14px;
                font-size: 12px;
                font-weight: 600;
                color: #2c3338;
            }
            .unity-otc-drink-pill strong {
                background: #004BA6;
                color: #fff;
                border-radius: 10px;
                padding: 2px 8px;
                font-size: 11px;
            }

            .unity-otc-table-card {
                background: #fff;
                border: 1px solid #dcdcde;
                border-radius: 6px;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            }
            .unity-otc-toolbar {
                padding: 16px 20px;
                border-bottom: 1px solid #dcdcde;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                background: #f6f7f7;
            }
            .unity-otc-filters {
                display: flex;
                gap: 6px;
                flex-wrap: wrap;
            }
            .unity-otc-filter-btn {
                background: #fff;
                border: 1px solid #c3c4c7;
                padding: 6px 12px;
                border-radius: 4px;
                font-size: 12px;
                color: #2c3338;
                text-decoration: none;
                font-weight: 500;
            }
            .unity-otc-filter-btn:hover {
                background: #f0f0f1;
                color: #1d2327;
            }
            .unity-otc-filter-btn.is-active {
                background: #004BA6;
                border-color: #004BA6;
                color: #fff;
            }
            .unity-otc-search {
                padding: 6px 12px;
                border: 1px solid #8c8f94;
                border-radius: 4px;
                font-size: 13px;
                width: 220px;
            }

            .unity-otc-table {
                width: 100%;
                border-collapse: collapse;
                text-align: left;
            }
            .unity-otc-table th {
                background: #f6f7f7;
                color: #50575e;
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                padding: 12px 18px;
                border-bottom: 1px solid #dcdcde;
            }
            .unity-otc-table td {
                padding: 12px 18px;
                border-bottom: 1px solid #f0f0f1;
                font-size: 13px;
                color: #2c3338;
            }
            .unity-otc-table tr:last-child td {
                border-bottom: none;
            }
            .unity-otc-table tr:hover td {
                background: #fbfbfb;
            }

            .unity-otc-site-badge {
                display: inline-block;
                padding: 3px 8px;
                border-radius: 3px;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
            }
            .unity-otc-site-badge--lichfield { background: #e7f5ea; color: #008a20; }
            .unity-otc-site-badge--fradley   { background: #fcf4dd; color: #996800; }
            .unity-otc-site-badge--burton    { background: #fce8e8; color: #b32d2e; }
            .unity-otc-site-badge--tamworth  { background: #f0ecf8; color: #5b4291; }
            .unity-otc-site-badge--other     { background: #f0f0f1; color: #50575e; }

            .unity-otc-drink-badge {
                display: inline-block;
                padding: 3px 8px;
                border-radius: 3px;
                font-size: 12px;
                font-weight: 600;
                background: #111;
                color: #fff;
            }
            .unity-otc-drink-badge--rosa {
                background: #7a1c43;
                color: #fff;
            }
            .unity-otc-drink-badge--fiesta {
                background: #187d71;
                color: #fff;
            }
            .unity-otc-drink-badge--water {
                background: #0073aa;
                color: #fff;
            }

            .unity-otc-empty {
                padding: 48px 24px;
                text-align: center;
                color: #646970;
            }
            .unity-otc-empty p {
                font-size: 15px;
                margin-bottom: 8px;
            }
        </style>

        <div class="unity-otc-header">
            <div>
                <h1>⚡ Gym Unity OTC Sales</h1>
                <p>Track drink sales per site from day pass kiosks</p>
            </div>
            <div class="unity-otc-header-actions">
                <a href="<?php echo esc_url(remove_query_arg(['export', 'deleted', 'cleared'])); ?>" class="unity-otc-btn">🔄 Refresh</a>
                <?php if ($total > 0): ?>
                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('⚠️ Are you sure you want to delete ALL test sales? This will clear the table completely.');">
                        <input type="hidden" name="otc_action" value="clear_all">
                        <button type="submit" class="unity-otc-btn unity-otc-btn--danger">🗑️ Clear All Sales</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_GET['cleared'])): ?>
            <div class="unity-otc-notice unity-otc-notice--success">
                ✓ All OTC sales records have been cleared.
            </div>
        <?php elseif (isset($_GET['deleted'])): ?>
            <div class="unity-otc-notice unity-otc-notice--success">
                ✓ Sale record deleted successfully.
            </div>
        <?php endif; ?>

        <div class="unity-otc-stats-grid">
            <div class="unity-otc-stat-card unity-otc-stat-card--total">
                <div class="unity-otc-stat-label">Total OTC Claims</div>
                <div class="unity-otc-stat-value"><?php echo (int)$total; ?></div>
                <div class="unity-otc-stat-sub">Across all sites</div>
            </div>

            <div class="unity-otc-stat-card unity-otc-stat-card--lichfield">
                <div class="unity-otc-stat-label">Lichfield</div>
                <div class="unity-otc-stat-value"><?php echo (int)($bySite['Lichfield'] ?? 0); ?></div>
                <div class="unity-otc-stat-sub"><?php echo $total > 0 ? round((($bySite['Lichfield'] ?? 0) / $total) * 100) : 0; ?>% of total</div>
            </div>

            <div class="unity-otc-stat-card unity-otc-stat-card--fradley">
                <div class="unity-otc-stat-label">Fradley</div>
                <div class="unity-otc-stat-value"><?php echo (int)($bySite['Fradley'] ?? 0); ?></div>
                <div class="unity-otc-stat-sub"><?php echo $total > 0 ? round((($bySite['Fradley'] ?? 0) / $total) * 100) : 0; ?>% of total</div>
            </div>

            <div class="unity-otc-stat-card unity-otc-stat-card--burton">
                <div class="unity-otc-stat-label">Burton</div>
                <div class="unity-otc-stat-value"><?php echo (int)($bySite['Burton'] ?? 0); ?></div>
                <div class="unity-otc-stat-sub"><?php echo $total > 0 ? round((($bySite['Burton'] ?? 0) / $total) * 100) : 0; ?>% of total</div>
            </div>

            <div class="unity-otc-stat-card unity-otc-stat-card--tamworth">
                <div class="unity-otc-stat-label">Tamworth</div>
                <div class="unity-otc-stat-value"><?php echo (int)($bySite['Tamworth'] ?? 0); ?></div>
                <div class="unity-otc-stat-sub"><?php echo $total > 0 ? round((($bySite['Tamworth'] ?? 0) / $total) * 100) : 0; ?>% of total</div>
            </div>
        </div>

        <div class="unity-otc-drinks-row">
            <span class="unity-otc-drinks-title">By Flavour:</span>
            <span class="unity-otc-drink-pill">
                Monster Ultra (White)
                <strong><?php echo (int)($byDrink['Monster Ultra'] ?? 0); ?></strong>
            </span>
            <span class="unity-otc-drink-pill">
                Monster Ultra Fiesta
                <strong><?php echo (int)($byDrink['Monster Ultra Fiesta'] ?? 0); ?></strong>
            </span>
            <span class="unity-otc-drink-pill">
                Still Spring Water
                <strong><?php echo (int)($byDrink['Still Spring Water'] ?? 0); ?></strong>
            </span>
            <?php if (!empty($byDrink['Other'])): ?>
                <span class="unity-otc-drink-pill">
                    Other
                    <strong><?php echo (int)$byDrink['Other']; ?></strong>
                </span>
            <?php endif; ?>
        </div>

        <div class="unity-otc-table-card">
            <?php if (empty($sales)): ?>
                <div class="unity-otc-empty">
                    <p>No OTC drink sales recorded yet.</p>
                    <small>When visitors claim a drink during checkout, it will be counted and displayed here.</small>
                </div>
            <?php else: ?>
                <table class="unity-otc-table" id="unityOtcTable">
                    <thead>
                        <tr>
                            <th>Date &amp; Time</th>
                            <th>Site</th>
                            <th>Drink Claimed</th>
                            <th style="text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sales as $sale):
                            $saleId = $sale['id'] ?? '';
                            $site = $sale['site'] ?? 'Other';
                            $siteClass = strtolower($site);
                            if (!in_array($siteClass, ['lichfield', 'fradley', 'burton', 'tamworth'])) $siteClass = 'other';
                            $drink = $sale['drink'] ?? '';
                            $isFiesta = strpos($drink, 'Fiesta') !== false || strpos($drink, 'Guava') !== false || strpos($drink, 'guva') !== false;
                            $isRosa = strpos($drink, 'Rosa') !== false;
                            $isWater = strpos($drink, 'Water') !== false;
                            $drinkBadgeClass = $isFiesta ? 'unity-otc-drink-badge--fiesta' : ($isRosa ? 'unity-otc-drink-badge--rosa' : ($isWater ? 'unity-otc-drink-badge--water' : ''));
                        ?>
                            <tr>
                                <td><?php echo esc_html($sale['created_at'] ?? ''); ?></td>
                                <td>
                                    <span class="unity-otc-site-badge unity-otc-site-badge--<?php echo esc_attr($siteClass); ?>">
                                        <?php echo esc_html($site); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="unity-otc-drink-badge <?php echo esc_attr($drinkBadgeClass); ?>">
                                        <?php echo esc_html($drink); ?>
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Delete this sale record?');">
                                        <input type="hidden" name="otc_action" value="delete_one">
                                        <input type="hidden" name="sale_id" value="<?php echo esc_attr($saleId); ?>">
                                        <button type="submit" class="unity-otc-btn--row-del" title="Delete record">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    <?php
}


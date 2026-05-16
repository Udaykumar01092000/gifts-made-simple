<?php
if (!defined('ABSPATH')) exit;

function sp_register_reviews_menu() {
    add_menu_page(
        'Product Reviews',
        'Reviews',
        'manage_woocommerce',
        'sp-reviews',
        'sp_reviews_page',
        'dashicons-star-filled',
        56
    );
}
add_action('admin_menu', 'sp_register_reviews_menu');

function sp_reviews_page() {
    // Security check
    if (!current_user_can('manage_woocommerce')) {
        wp_die(esc_html__('You do not have permission to access this page.'));
    }

    // ── HANDLE ACTIONS ──
    if (isset($_GET['action'], $_GET['comment_id'], $_GET['_wpnonce'])) {
        $comment_id = absint(wp_unslash($_GET['comment_id']));
        $action     = sanitize_key(wp_unslash($_GET['action']));

        if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'sp_review_' . $action . '_' . $comment_id)) {
            wp_die(esc_html__('Security check failed.'));
        }

        if ($action === 'approve') {
            wp_set_comment_status($comment_id, 'approve');
            $notice = ['type' => 'success', 'msg' => 'Review approved.'];
        } elseif ($action === 'unapprove') {
            wp_set_comment_status($comment_id, 'hold');
            $notice = ['type' => 'warning', 'msg' => 'Review unapproved.'];
        } elseif ($action === 'delete') {
            wp_delete_comment($comment_id, true);
            $notice = ['type' => 'error', 'msg' => 'Review deleted permanently.'];
        } elseif ($action === 'spam') {
            wp_spam_comment($comment_id);
            $notice = ['type' => 'warning', 'msg' => 'Review marked as spam.'];
        }

        // Redirect to avoid re-action on refresh
        wp_safe_redirect(add_query_arg([
            'page'    => 'sp-reviews',
            'notice'  => urlencode($notice['msg'] ?? ''),
            'ntype'   => $notice['type'] ?? 'success',
        ], admin_url('admin.php')));
        exit;
    }

    // ── BULK ACTION ──
    if (isset($_POST['bulk_action'], $_POST['review_ids'], $_POST['_wpnonce_bulk'])) {
        if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce_bulk'])), 'sp_bulk_reviews')) {
            wp_die(esc_html__('Security check failed.'));
        }

        $bulk_action = sanitize_key(wp_unslash($_POST['bulk_action']));
        $ids         = array_map('absint', (array) wp_unslash($_POST['review_ids']));

        foreach ($ids as $id) {
            if ($bulk_action === 'approve')   wp_set_comment_status($id, 'approve');
            if ($bulk_action === 'unapprove') wp_set_comment_status($id, 'hold');
            if ($bulk_action === 'spam')      wp_spam_comment($id);
            if ($bulk_action === 'delete')    wp_delete_comment($id, true);
        }

        wp_safe_redirect(add_query_arg([
            'page'   => 'sp-reviews',
            'notice' => urlencode('Bulk action applied to ' . count($ids) . ' review(s).'),
            'ntype'  => 'success',
        ], admin_url('admin.php')));
        exit;
    }

    // ── FETCH REVIEWS ──
    $status_filter = isset($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : 'all';
    $search        = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
    $paged         = isset($_GET['paged']) ? absint(wp_unslash($_GET['paged'])) : 1;
    $per_page      = 20;

    $query_args = [
        'type'    => 'review',
        'number'  => $per_page,
        'offset'  => ($paged - 1) * $per_page,
        'orderby' => 'comment_date',
        'order'   => 'DESC',
    ];

    if ($status_filter === 'approved')   $query_args['status'] = 'approve';
    elseif ($status_filter === 'pending') $query_args['status'] = 'hold';
    elseif ($status_filter === 'spam')    $query_args['status'] = 'spam';

    if (!empty($search)) {
        $query_args['search'] = $search;
    }

    $reviews       = get_comments($query_args);
    $total_reviews = get_comments(array_merge($query_args, ['count' => true, 'number' => 0, 'offset' => 0]));
    $total_pages   = ceil($total_reviews / $per_page);

    // ── COUNT BADGES ──
    $count_all      = get_comments(['type' => 'review', 'count' => true]);
    $count_approved = get_comments(['type' => 'review', 'status' => 'approve', 'count' => true]);
    $count_pending  = get_comments(['type' => 'review', 'status' => 'hold',    'count' => true]);
    $count_spam     = get_comments(['type' => 'review', 'status' => 'spam',    'count' => true]);

    // ── RENDER ──
    sp_reviews_render($reviews, $total_pages, $paged, $status_filter, $search, $count_all, $count_approved, $count_pending, $count_spam);
}

// ── FRONT-END USER REVIEW ACTIONS ──

add_action('admin_post_sp_update_review', 'sp_handle_update_review');
function sp_handle_update_review() {
    if (!is_user_logged_in()) wp_die('You must be logged in.');

    $comment_id = isset($_POST['comment_id']) ? absint($_POST['comment_id']) : 0;
    if (!$comment_id || !wp_verify_nonce($_POST['_wpnonce'], 'update_review_' . $comment_id)) {
        wp_die('Security check failed.');
    }

    $comment = get_comment($comment_id);
    if (!$comment || $comment->user_id != get_current_user_id()) {
        wp_die('You do not have permission to edit this review.');
    }

    $rating  = isset($_POST['rating']) ? absint($_POST['rating']) : 0;
    $content = isset($_POST['comment']) ? trim($_POST['comment']) : '';

    if ($rating < 1 || $rating > 5 || empty($content)) {
        wp_die('Invalid rating or review content.');
    }

    wp_update_comment([
        'comment_ID'      => $comment_id,
        'comment_content' => wp_kses_post($content),
        'comment_approved' => 0,
    ]);
    update_comment_meta($comment_id, 'rating', $rating);

    // Clear transients so rating aggregates update
    WC_Comments::clear_transients($comment->comment_post_ID);

    wp_safe_redirect(add_query_arg('review_pending', '1', get_permalink($comment->comment_post_ID)) . '#reviews');
    exit;
}

add_action('admin_post_sp_delete_review', 'sp_handle_delete_review');
function sp_handle_delete_review() {
    if (!is_user_logged_in()) wp_die('You must be logged in.');

    $comment_id = isset($_GET['comment_id']) ? absint($_GET['comment_id']) : 0;
    if (!$comment_id || !wp_verify_nonce($_GET['_wpnonce'], 'delete_review_' . $comment_id)) {
        wp_die('Security check failed.');
    }

    $comment = get_comment($comment_id);
    if (!$comment || $comment->user_id != get_current_user_id()) {
        wp_die('You do not have permission to delete this review.');
    }

    $product_id = $comment->comment_post_ID;

    wp_delete_comment($comment_id, true);
    WC_Comments::clear_transients($product_id);

    wp_safe_redirect(add_query_arg('review_deleted', '1', get_permalink($product_id)) . '#reviews');
    exit;
}

// ── PREVENT DUPLICATE REVIEWS ──
function sp_is_product_review_submission_request(): bool {
    if (wp_doing_ajax()) {
        return false;
    }

    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return false;
    }

    $request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '';
    $request_path = wp_parse_url($request_uri, PHP_URL_PATH);

    if (!is_string($request_path) || basename($request_path) !== 'wp-comments-post.php') {
        return false;
    }

    $post_id = isset($_POST['comment_post_ID']) ? absint(wp_unslash($_POST['comment_post_ID'])) : 0;

    return $post_id > 0 && get_post_type($post_id) === 'product';
}

function sp_get_review_submission_error_key(string $message): string {
    $normalized_message = strtolower(wp_strip_all_tags(html_entity_decode($message, ENT_QUOTES, 'UTF-8')));

    if (strpos($normalized_message, 'valid email address') !== false) {
        return 'invalid_email';
    }

    if (strpos($normalized_message, 'required fields') !== false) {
        return 'required_fields';
    }

    if (strpos($normalized_message, 'comment text') !== false) {
        return 'empty_review';
    }

    if (strpos($normalized_message, 'duplicate') !== false || strpos($normalized_message, 'already said that') !== false) {
        return 'duplicate';
    }

    if (strpos($normalized_message, 'too quickly') !== false || strpos($normalized_message, 'slow down') !== false) {
        return 'rate_limited';
    }

    if (strpos($normalized_message, 'logged in') !== false) {
        return 'login_required';
    }

    return 'submission_failed';
}

add_filter('wp_die_handler', 'sp_intercept_product_review_wp_die_handler');
function sp_intercept_product_review_wp_die_handler($handler) {
    if (sp_is_product_review_submission_request()) {
        return 'sp_handle_product_review_wp_die';
    }

    return $handler;
}

function sp_handle_product_review_wp_die($message, $title = '', $args = []) {
    $post_id = isset($_POST['comment_post_ID']) ? absint(wp_unslash($_POST['comment_post_ID'])) : 0;

    if ($post_id && get_post_type($post_id) === 'product' && !headers_sent()) {
        $error_key = sp_get_review_submission_error_key((string) $message);
        $redirect_url = add_query_arg('review_error', $error_key, get_permalink($post_id)) . '#reviews';

        wp_safe_redirect($redirect_url);
        exit;
    }

    if (function_exists('_default_wp_die_handler')) {
        _default_wp_die_handler($message, $title, $args);
        return;
    }

    die(wp_strip_all_tags((string) $message));
}

add_filter('comment_post_redirect', 'sp_handle_product_review_comment_redirect', 10, 2);
function sp_handle_product_review_comment_redirect($location, $comment) {
    if (!$comment instanceof WP_Comment) {
        return $location;
    }

    $post_id = absint($comment->comment_post_ID);
    if (!$post_id || get_post_type($post_id) !== 'product') {
        return $location;
    }

    $toast_param = wp_get_comment_status($comment) === 'approved'
        ? 'review_submitted'
        : 'review_pending';

    return add_query_arg($toast_param, '1', get_permalink($post_id)) . '#reviews';
}

add_filter('pre_comment_approved', 'sp_hold_product_reviews_for_dashboard_approval', 10, 2);
function sp_hold_product_reviews_for_dashboard_approval($approved, $commentdata) {
    $post_id = isset($commentdata['comment_post_ID']) ? absint($commentdata['comment_post_ID']) : 0;

    if (!$post_id || get_post_type($post_id) !== 'product') {
        return $approved;
    }

    return 0;
}

add_filter('comments_template_query_args', 'sp_hide_pending_product_reviews_from_frontend');
function sp_hide_pending_product_reviews_from_frontend($comment_args) {
    if (!is_singular('product')) {
        return $comment_args;
    }

    $comment_args['status'] = 'approve';
    $comment_args['include_unapproved'] = [];

    return $comment_args;
}

add_filter('preprocess_comment', 'sp_prevent_duplicate_product_reviews', 20, 1);
function sp_prevent_duplicate_product_reviews($commentdata) {
    $post_id = isset($commentdata['comment_post_ID']) ? absint($commentdata['comment_post_ID']) : 0;

    // Only apply to WooCommerce product reviews
    if ($post_id && get_post_type($post_id) === 'product') {
        if (!is_user_logged_in()) {
            wp_safe_redirect(add_query_arg('review_login_required', '1', get_permalink($post_id)) . '#reviews');
            exit;
        }

        $user_id = isset($commentdata['user_ID']) ? absint($commentdata['user_ID']) : get_current_user_id();

        $args = [
            'post_id' => $post_id,
            'status'  => ['approve', 'hold'], // We ignore trashed/deleted reviews
            'type'    => 'review',
            'user_id' => $user_id,
        ];

        $existing_reviews = get_comments($args);

        if (!empty($existing_reviews)) {
            wp_safe_redirect(add_query_arg('review_duplicate', '1', get_permalink($post_id)) . '#reviews');
            exit;
        }
    }

    return $commentdata;
}

function sp_reviews_render($reviews, $total_pages, $paged, $status_filter, $search, $count_all, $count_approved, $count_pending, $count_spam) {
    $notice = isset($_GET['notice']) ? sanitize_text_field(wp_unslash($_GET['notice'])) : '';
    $ntype  = isset($_GET['ntype'])  ? sanitize_key(wp_unslash($_GET['ntype'])) : 'success';
    ?>
    <div class="wrap sp-reviews-wrap">

        <h1 class="sp-page-title">
            <span class="dashicons dashicons-star-filled"></span>
            Product Reviews
        </h1>

        <?php if ($notice) : ?>
            <div class="notice notice-<?php echo esc_attr($ntype); ?> is-dismissible">
                <p><?php echo esc_html($notice); ?></p>
            </div>
        <?php endif; ?>

        <!-- STATUS TABS -->
        <ul class="subsubsub">
            <?php
            $tabs = [
                'all'      => ['label' => 'All',      'count' => $count_all],
                'approved' => ['label' => 'Approved',  'count' => $count_approved],
                'pending'  => ['label' => 'Pending',   'count' => $count_pending],
                'spam'     => ['label' => 'Spam',      'count' => $count_spam],
            ];
            $total_tabs = count($tabs);
            $current_index = 0;
            foreach ($tabs as $key => $tab) :
                $current_index++;
                $url     = add_query_arg(['page' => 'sp-reviews', 'status' => $key], admin_url('admin.php'));
                $current = ($status_filter === $key) ? 'current' : '';
            ?>
                <li>
                    <a href="<?php echo esc_url($url); ?>" class="<?php echo esc_attr($current); ?>">
                        <?php echo esc_html($tab['label']); ?> <span class="count">(<?php echo absint($tab['count']); ?>)</span>
                    </a>
                    <?php if ($current_index < $total_tabs) echo ' |'; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- SEARCH -->
        <form method="GET" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="sp-search-form">
            <input type="hidden" name="page" value="sp-reviews">
            <input type="hidden" name="status" value="<?php echo esc_attr($status_filter); ?>">
            <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search reviews…" class="sp-search-input">
            <?php submit_button('Search', 'secondary', '', false); ?>
        </form>

        <!-- BULK FORM -->
        <form method="POST" action="">
            <?php wp_nonce_field('sp_bulk_reviews', '_wpnonce_bulk'); ?>

            <div class="sp-bulk-bar">
                <select name="bulk_action" class="sp-bulk-select">
                    <option value="">— Bulk Action —</option>
                    <option value="approve">Approve</option>
                    <option value="unapprove">Unapprove</option>
                    <option value="spam">Mark as Spam</option>
                    <option value="delete">Delete Permanently</option>
                </select>
                <?php submit_button('Apply', 'secondary', '', false, ['id' => 'sp-bulk-apply']); ?>
            </div>

            <!-- TABLE -->
            <table class="wp-list-table widefat fixed striped sp-reviews-table">
                <thead>
                    <tr>
                        <th class="check-column"><input type="checkbox" id="sp-check-all"></th>
                        <th>Reviewer</th>
                        <th>Review</th>
                        <th>Rating</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reviews)) : ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding: 40px; color: #888;">
                                No reviews found.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($reviews as $review) :
                            $comment_id  = $review->comment_ID;
                            $author      = $review->comment_author;
                            $email       = $review->comment_author_email;
                            $content     = wp_trim_words($review->comment_content, 15);
                            $rating      = get_comment_meta($comment_id, 'rating', true);
                            $product_id  = $review->comment_post_ID;
                            $product     = wc_get_product($product_id);
                            $product_name = $product ? $product->get_name() : '—';
                            $product_url  = $product ? get_permalink($product_id) : '#';
                            $status      = $review->comment_approved;
                            $date        = get_comment_date('d M Y', $comment_id);

                            $approve_url   = wp_nonce_url(add_query_arg(['page' => 'sp-reviews', 'action' => 'approve',   'comment_id' => $comment_id], admin_url('admin.php')), 'sp_review_approve_'   . $comment_id);
                            $unapprove_url = wp_nonce_url(add_query_arg(['page' => 'sp-reviews', 'action' => 'unapprove', 'comment_id' => $comment_id], admin_url('admin.php')), 'sp_review_unapprove_' . $comment_id);
                            $delete_url    = wp_nonce_url(add_query_arg(['page' => 'sp-reviews', 'action' => 'delete',    'comment_id' => $comment_id], admin_url('admin.php')), 'sp_review_delete_'    . $comment_id);
                            $spam_url      = wp_nonce_url(add_query_arg(['page' => 'sp-reviews', 'action' => 'spam',      'comment_id' => $comment_id], admin_url('admin.php')), 'sp_review_spam_'      . $comment_id);
                        ?>
                        <tr>
                            <td><input type="checkbox" name="review_ids[]" value="<?php echo esc_attr($comment_id); ?>"></td>
                            <td>
                                <strong><?php echo esc_html($author); ?></strong><br>
                                <small style="color:#888"><?php echo esc_html($email); ?></small>
                            </td>
                            <td><?php echo esc_html($content); ?></td>
                            <td>
                                <?php if ($rating) :
                                    echo esc_html(str_repeat('★', absint($rating)) . str_repeat('☆', 5 - absint($rating)));
                                else : ?>—<?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo esc_url($product_url); ?>" target="_blank"><?php echo esc_html($product_name); ?></a>
                            </td>
                            <td>
                                <?php
                                $badge_map = [
                                    '1'    => ['label' => 'Approved', 'color' => '#e97c9d'],
                                    '0'    => ['label' => 'Pending',  'color' => '#f0a050'],
                                    'spam' => ['label' => 'Spam',     'color' => '#cc4444'],
                                ];
                                $badge = $badge_map[$status] ?? ['label' => 'Unknown', 'color' => '#999'];
                                ?>
                                <span style="background:<?php echo esc_attr($badge['color']); ?>;color:#fff;padding:2px 8px;border-radius:3px;font-size:11px;">
                                    <?php echo esc_html($badge['label']); ?>
                                </span>
                            </td>
                            <td><?php echo esc_html($date); ?></td>
                            <td class="sp-actions">
                                <?php if ($status !== '1') : ?>
                                    <a href="<?php echo esc_url($approve_url); ?>" class="button button-small sp-btn-approve">Approve</a>
                                <?php endif; ?>
                                <?php if ($status === '1') : ?>
                                    <a href="<?php echo esc_url($unapprove_url); ?>" class="button button-small">Unapprove</a>
                                <?php endif; ?>
                                <a href="<?php echo esc_url($spam_url); ?>" class="button button-small">Spam</a>
                                <a href="<?php echo esc_url($delete_url); ?>" class="button button-small sp-btn-delete"
                                   onclick="return confirm('Delete this review permanently?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>

        <!-- PAGINATION -->
        <?php if ($total_pages > 1) : ?>
            <div class="sp-pagination">
                <?php
                for ($i = 1; $i <= $total_pages; $i++) {
                    $url = add_query_arg(['page' => 'sp-reviews', 'status' => $status_filter, 'paged' => $i], admin_url('admin.php'));
                    $cls = ($i === $paged) ? 'button button-primary' : 'button';
                    echo '<a href="' . esc_url($url) . '" class="' . esc_attr($cls) . '">' . absint($i) . '</a> ';
                }
                ?>
            </div>
        <?php endif; ?>

    </div>

    <style>
        .sp-reviews-wrap { max-width: 1200px; }
        .sp-page-title { display: flex; align-items: center; gap: 8px; font-size: 22px; margin-bottom: 16px; }
        .sp-page-title .dashicons { color: #e97c9d; font-size: 26px; width: 26px; height: 26px; }
        .subsubsub { margin: 8px 0 16px; }
        .sp-search-form { display: flex; gap: 8px; align-items: center; margin-bottom: 12px; }
        .sp-search-input { width: 260px; }
        .sp-bulk-bar { display: flex; gap: 8px; align-items: center; margin-bottom: 10px; }
        .sp-bulk-select { min-width: 180px; }
        .sp-reviews-table th { font-weight: 600; }
        .sp-reviews-table .sp-actions { display: flex; flex-wrap: wrap; gap: 4px; }
        .sp-btn-approve { background: #e97c9d !important; border-color: #c45a7a !important; color: #fff !important; }
        .sp-btn-delete  { background: #cc4444 !important; border-color: #aa2222 !important; color: #fff !important; }
        .sp-pagination  { margin-top: 16px; display: flex; gap: 4px; }
    </style>

    <script>
        document.getElementById('sp-check-all').addEventListener('change', function() {
            document.querySelectorAll('input[name="review_ids[]"]').forEach(cb => cb.checked = this.checked);
        });
    </script>
    <?php
}

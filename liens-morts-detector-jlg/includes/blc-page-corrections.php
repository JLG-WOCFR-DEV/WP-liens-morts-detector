<?php

if (!defined('ABSPATH')) {
    exit;
}

function blc_page_corrections_url($post_id) {
    return add_query_arg(['page' => 'blc-page-corrections', 'post_id' => (int) $post_id], admin_url('admin.php'));
}

add_action('admin_menu', 'blc_register_page_corrections');
function blc_register_page_corrections() {
    $capability = current_user_can('manage_options') ? 'manage_options' : blc_get_required_capability('view_reports');
    $hook = add_submenu_page(
        'options.php',
        __('À corriger sur cette page', 'liens-morts-detector-jlg'),
        __('À corriger sur cette page', 'liens-morts-detector-jlg'),
        $capability,
        'blc-page-corrections',
        'blc_render_page_corrections'
    );

    if ($hook) {
        add_action('admin_enqueue_scripts', static function ($screen) use ($hook) {
            if ($screen === $hook) {
                $file = 'assets/js/page-corrections.js';
                wp_enqueue_script('blc-page-corrections', plugins_url($file, BLC_PLUGIN_PATH . 'liens-morts-detector-jlg.php'), [], filemtime(BLC_PLUGIN_PATH . $file), true);
            }
        });
    }
}

add_filter('page_row_actions', 'blc_page_corrections_row_action', 10, 2);
add_filter('post_row_actions', 'blc_page_corrections_row_action', 10, 2);
function blc_page_corrections_row_action($actions, $post) {
    if (blc_current_user_can_view_reports() && current_user_can('edit_post', $post->ID)) {
        $actions['blc-page-corrections'] = sprintf(
            '<a href="%s">%s</a>',
            esc_url(blc_page_corrections_url($post->ID)),
            esc_html__('À corriger sur cette page', 'liens-morts-detector-jlg')
        );
    }

    return $actions;
}

function blc_render_page_corrections() {
    $post_id = isset($_GET['post_id']) && is_scalar($_GET['post_id']) ? absint($_GET['post_id']) : 0;
    $post = $post_id ? get_post($post_id) : null;
    if (!$post || !blc_current_user_can_view_reports() || !current_user_can('edit_post', $post_id)) {
        wp_die(esc_html__('Cette page de correction est inaccessible.', 'liens-morts-detector-jlg'), '', ['response' => 403]);
    }

    $cursor = isset($_GET['after']) && is_scalar($_GET['after']) ? absint($_GET['after']) : 0;
    global $wpdb;
    $table = $wpdb->prefix . 'blc_broken_links';
    $rows = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT id, url, anchor, context_excerpt, http_status FROM $table
            WHERE post_id = %d AND type = 'link' AND ignored_at IS NULL
            AND http_status BETWEEN 400 AND 599 AND id > %d ORDER BY id LIMIT 21",
            $post_id,
            $cursor
        ),
        ARRAY_A
    );
    $has_more = is_array($rows) && count($rows) > 20;
    $rows = array_slice((array) $rows, 0, 20);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('À corriger sur cette page', 'liens-morts-detector-jlg'); ?></h1>
        <p><strong><?php echo esc_html(get_the_title($post)); ?></strong></p>
        <p><a class="button button-primary" href="<?php echo esc_url(get_edit_post_link($post_id, 'raw')); ?>">
            <?php esc_html_e('Modifier la page', 'liens-morts-detector-jlg'); ?>
        </a></p>

        <h2><?php esc_html_e('Liens en erreur', 'liens-morts-detector-jlg'); ?></h2>
        <?php if (!$rows) : ?>
            <p><?php esc_html_e('Aucun lien en erreur enregistré pour cette page.', 'liens-morts-detector-jlg'); ?></p>
        <?php endif; ?>
        <?php foreach ($rows as $row) : ?>
            <article class="card">
                <h3><?php echo esc_html($row['anchor'] ?: __('Lien sans texte', 'liens-morts-detector-jlg')); ?></h3>
                <?php if (!empty($row['context_excerpt'])) : ?>
                    <blockquote><p><?php echo esc_html($row['context_excerpt']); ?></p></blockquote>
                <?php endif; ?>
                <p style="overflow-wrap:anywhere"><code><?php echo esc_html($row['url']); ?></code></p>
                <p><?php esc_html_e('Dernier contrôle HTTP', 'liens-morts-detector-jlg'); ?>
                    <span data-blc-http-status><?php echo esc_html($row['http_status']); ?></span>
                </p>
                <?php if (blc_current_user_can_fix_links()) : ?>
                    <form class="blc-page-recheck" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                        <?php wp_nonce_field('blc_recheck_link_nonce', '_ajax_nonce', false); ?>
                        <input type="hidden" name="action" value="blc_recheck_link">
                        <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">
                        <input type="hidden" name="row_id" value="<?php echo esc_attr($row['id']); ?>">
                        <input type="hidden" name="check_saved_content" value="1">
                        <button class="button" type="submit"
                            aria-label="<?php echo esc_attr(sprintf(__('Revérifier : %s', 'liens-morts-detector-jlg'), $row['anchor'] ?: $row['url'])); ?>">
                            <?php esc_html_e('Revérifier', 'liens-morts-detector-jlg'); ?>
                        </button>
                        <p role="status" aria-atomic="true"
                            data-pending="<?php esc_attr_e('Vérification en cours…', 'liens-morts-detector-jlg'); ?>"
                            data-error="<?php esc_attr_e('Vérification indisponible. Réessayez.', 'liens-morts-detector-jlg'); ?>"></p>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
        <?php if ($cursor || $has_more) : ?>
            <p>
                <?php if ($cursor) : ?>
                    <a class="button" href="<?php echo esc_url(blc_page_corrections_url($post_id)); ?>"><?php esc_html_e('Premiers liens', 'liens-morts-detector-jlg'); ?></a>
                <?php endif; ?>
                <?php if ($has_more) : ?>
                    <a class="button" href="<?php echo esc_url(add_query_arg('after', end($rows)['id'], blc_page_corrections_url($post_id))); ?>"><?php esc_html_e('Liens suivants', 'liens-morts-detector-jlg'); ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <?php do_action('blc_page_corrections_after_links', $post_id); ?>
    </div>
    <?php
}

/**
 * Returns null if the saved HTML could not be parsed.
 */
function blc_saved_content_contains_link($post, $target) {
    if (!blc_html_contains_reference_candidates($post->post_content)) {
        return false;
    }

    $site = home_url('/');
    $permalink = get_permalink($post);
    $found = false;
    $parsed = blc_process_link_nodes_from_html(
        $post->post_content,
        get_bloginfo('charset'),
        static function ($url) use ($site, $permalink, $target, &$found) {
            $found = $found || blc_normalize_link_url($url, $site, null, $permalink) === $target;
        }
    );

    return $parsed ? $found : null;
}

<?php
if (!defined('ABSPATH')) {
    exit();
}
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/theme-options.php';
require_once get_template_directory() . '/inc/home-options.php';
require_once get_template_directory() . '/inc/catalogues-options.php';

// Requetes et traitements des ressources.
require_once get_template_directory() . '/inc/resource-queries.php';
require_once get_template_directory() . '/inc/resource-ajax.php';
require_once get_template_directory() . '/inc/resource-admin.php';

// Transformations de blocs et selection des gabarits.
require_once get_template_directory() . '/inc/gutenberg.php';
require_once get_template_directory() . '/inc/templates.php';


/**
 * Mode maintenance OMEES
 */
require_once get_theme_file_path('inc/maintenance-settings.php');

add_action('admin_enqueue_scripts', function ($hook) {

    if (!in_array($hook, ['term.php', 'edit-tags.php'], true)) {
        return;
    }

    wp_enqueue_media();

}, 20);

add_filter('wp_theme_editor_filetypes', function ($filetypes) {
    return array_unique(array_merge($filetypes, [
        'scss',
        'sass',
        'toml',
        'json',
        'svg',
        'html',
        'txt',
        'md'
    ]));
});
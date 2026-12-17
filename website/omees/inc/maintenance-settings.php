<?php
/**
 * OMEES - Gestion du mode maintenance
 */

/**
 * 1. Ajouter une page dans Apparence
 */
add_action('admin_menu', function () {

    add_submenu_page(
        'omees-theme',               // Slug du menu parent
        'Mode maintenance',             // Titre de la page
        'Maintenance',                  // Nom du sous-menu
        'manage_options',               // Permission
        'omees-maintenance',            // Slug de la page
        'omees_maintenance_admin_page'  // Fonction d'affichage
    );

});


/**
 * 2. Enregistrer le réglage WordPress
 */
add_action('admin_init', function () {

    register_setting(
        'omees_maintenance_settings',
        'omees_maintenance',
        [
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => false,
        ]
    );

});


/**
 * 3. Interface d'administration
 */
function omees_maintenance_admin_page() {

    if (!current_user_can('manage_options')) {
        return;
    }
    ?>

    <div class="wrap">

        <h1>Mode maintenance OMEES</h1>

        <p>
            Activez le mode maintenance pour masquer
            temporairement le site aux visiteurs.
            Les administrateurs connectés conservent
            un accès normal.
        </p>

        <form method="post" action="options.php" class="omees-general-section">

            <?php settings_fields('omees_maintenance_settings'); ?>

            <label>
                <input
                    type="hidden"
                    name="omees_maintenance"
                    value="0"
                >

                <input
                    type="checkbox"
                    name="omees_maintenance"
                    value="1"
                    <?php checked(get_option('omees_maintenance', false)); ?>
                >

                Activer le mode maintenance
            </label>

            <?php submit_button('Enregistrer'); ?>

        </form>

    </div>

    <?php
}


/**
 * 4. Afficher la maintenance aux visiteurs
 */
add_action('template_redirect', function () {

    // Maintenance désactivée
    if (!get_option('omees_maintenance', false)) {
        return;
    }

    // Accès normal pour les administrateurs
    if (current_user_can('manage_options')) {
        return;
    }

    // Réponse HTTP temporaire
    status_header(503);
    header('Retry-After: 3600');
    nocache_headers();

    // Charger la page de maintenance à la racine
    include get_theme_file_path('maintenance.php');

    exit;

});


/**
 * 5. Indicateur dans la barre d'administration
 */
add_action('admin_bar_menu', function ($wp_admin_bar) {

    if (!get_option('omees_maintenance', false)) {
        return;
    }

    if (!current_user_can('manage_options')) {
        return;
    }

    $wp_admin_bar->add_node([
        'id'    => 'omees-maintenance',
        'title' => '⚠ Maintenance active',
        'href'  => admin_url('admin.php?page=omees-maintenance'),
    ]);

}, 100);

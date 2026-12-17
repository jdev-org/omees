<?php get_header(); ?>

    <div class="errorPage" class="error404Page">

        <section class="errorPage__content">

            <div class="errorPage__logo">
                <?php $logo = wp_get_attachment_url(get_option('omees_theme_options', [])['nav_logo'] ?? 0); ?>
                                <img
                                    src="<?= esc_url($logo) ?>"
                                    alt="Logo OMEES"
                                    height="35"
                                />
            </div>

            <div class="errorPage__message">
                <span class="errorPage__label">
                    Erreur 404
                </span>

                <h1 class="errorPage__title">
                    Oups, cette page s'est perdue dans la <span class="errorPage__badge">nature</span>
                </h1>

                <p>
                    Le chemin que vous cherchez n'existe plus
                    ou a changé d'adresse.
                </p>

                <div class="error404Page__actions">

                    <a
                        href="<?php echo esc_url(home_url('/')); ?>"
                        class="error404Page__button error404Page__button--primary"
                    >
                        <i class="ri-arrow-left-line" aria-hidden="true"></i>
                        Retour à l'accueil
                    </a>

                    <a
                        href="<?php echo esc_url(home_url('/mediatheque/')); ?>"
                        class="error404Page__button error404Page__button--outline"
                    >
                        Explorer les ressources
                        <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                    </a>

                </div>

                <div class="error404Page__search">

                <p>Vous recherchez quelque chose en particulier ?</p>

                <form
                    role="search"
                    method="get"
                    action="<?php echo esc_url(home_url('/')); ?>"
                    class="error404Page__searchForm"
                >
                    <label class="visually-hidden" for="error404-search">
                        Rechercher sur le site
                    </label>

                    <input
                        id="error404-search"
                        type="search"
                        name="s"
                        placeholder="Rechercher un contenu..."
                        required
                    >

                    <button type="submit" aria-label="Lancer la recherche">
                        <i class="ri-search-line" aria-hidden="true"></i>
                    </button>
                </form>

            </div>
            </div>
            
<div></div>

        </section>

        <div class="errorPage__visual" style="background-image: url('<?php echo esc_url(get_theme_file_uri('assets/img/OMEES_illustrationCity_square.svg')); ?>');"></div>

</div>


<?php get_footer(); ?>

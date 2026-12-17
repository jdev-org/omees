<?php
/**
 * Page de maintenance OMEES
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Site en construction — OMEES</title>

    <?php wp_head(); ?>
</head>

<body <?php body_class('maintenance-page'); ?>>

    <main class="maintenance">

        <section class="maintenance__content">

            <div class="maintenance__logo">
                <?php $logo = wp_get_attachment_url(get_option('omees_theme_options', [])['nav_logo'] ?? 0); ?>
                                <img
                                    src="<?= esc_url($logo) ?>"
                                    alt="Logo OMEES"
                                    height="35"
                                />
            </div>

            <div class="maintenance__message">
                <span class="maintenance__label">
                    Bientôt en ligne
                </span>

                <h1 class="maintenance__title">
                    Notre site<br>
                    prend <span class="maintenance__badge">racine</span>
                </h1>

                <p>
                    Nous construisons un nouvel espace pour partager, comprendre et explorer les enjeux de l'écologie de la santé. <br><br>

                    Encore un peu de patience, nous arrivons bientôt !
                </p>

                <!--<a href="mailto:contact@exemple.fr"
                class="maintenance__contact ">
                    Nous contacter <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                </a>-->
            </div>

            <footer class="maintenance__footer">
                © Observatoire Montpelliérain en Écologie et Évolution de la Santé
            </footer>

        </section>

        <div class="maintenance__visual" style="background-image: url('<?php echo esc_url(get_theme_file_uri('assets/img/OMEES_illustrationCity_square.svg')); ?>');"></div>

    </main>

    <?php wp_footer(); ?>
</body>
</html>

<style>
    .maintenance {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 100svh;
    }

    /* Partie gauche */
    .maintenance__content {
        padding: clamp(24px, 5vw, 80px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 48px;
    }

    .maintenance__message {
        max-width: 520px;
    }

    .maintenance__label {
        color: var(--bs-secondary);
        font-size: .8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
    }

    .maintenance__title {
        color: #133E5F;
        font-size: clamp(2.5rem, 4vw, 5rem);
        font-weight: 700;
        line-height: 1;
        margin: 0.5em 0;
        letter-spacing: -0.04em;
    }

    .maintenance__badge {
        display: inline-block;
        background: #2A818C;
        color: #fff;
        padding: 0em 0.18em 0.08em;
        border-radius: 1.25em;
        transform: rotate(-7deg);
        transform-origin: center;
        line-height: 1;
        white-space: nowrap;
    }

    .maintenance__message p {
        color: #1F617A;
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 32px;
    }

    .maintenance__contact {
        display: inline-flex;
        gap: 5px;
        align-items: center;
        padding: 14px 24px;
        border-radius: 100px;
        background: #133E5F;
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: background .2s, transform .2s;
    }

    .maintenance__contact:hover {
        background: var(--bs-info);
        transform: translateY(-2px);
    }

    /* Partie droite */
    .maintenance__visual {
        background-color: var(--bs-info);
        background-repeat: no-repeat;
        background-position: center right;
        background-size: cover;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .maintenance {
            grid-template-columns: 1fr;
        }

        .maintenance__content {
            min-height: 65svh;
            gap: 32px;
        }

        .maintenance__visual {
            min-height: 35svh;
        }

        .maintenance__message h1 {
            font-size: clamp(2.5rem, 5rem, 4rem);
        }
    }
</style>
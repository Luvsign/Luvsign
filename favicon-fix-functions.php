<?php
/**
 * Code à ajouter dans le functions.php de votre thème enfant Avada
 * ou dans Avada → Theme Options → Custom Code
 *
 * Ce code ajoute les balises favicon nécessaires pour Google Search
 */

// ====================================================================================
// OPTION 1 : Balises Favicon multiples pour Google Search
// ====================================================================================

/**
 * Ajoute les balises favicon optimisées pour les résultats de recherche Google
 */
function luvsign_add_favicon_meta_tags() {
    // Vérifier que WordPress a un Site Icon configuré
    if (function_exists('has_site_icon') && has_site_icon()) {
        ?>
        <!-- Favicon optimisé pour Google Search Results -->
        <link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url(get_site_icon_url(192)); ?>">
        <link rel="icon" type="image/png" sizes="180x180" href="<?php echo esc_url(get_site_icon_url(180)); ?>">
        <link rel="icon" type="image/png" sizes="152x152" href="<?php echo esc_url(get_site_icon_url(152)); ?>">
        <link rel="icon" type="image/png" sizes="144x144" href="<?php echo esc_url(get_site_icon_url(144)); ?>">
        <link rel="icon" type="image/png" sizes="120x120" href="<?php echo esc_url(get_site_icon_url(120)); ?>">
        <link rel="icon" type="image/png" sizes="96x96" href="<?php echo esc_url(get_site_icon_url(96)); ?>">
        <link rel="icon" type="image/png" sizes="72x72" href="<?php echo esc_url(get_site_icon_url(72)); ?>">
        <link rel="icon" type="image/png" sizes="48x48" href="<?php echo esc_url(get_site_icon_url(48)); ?>">
        <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url(get_site_icon_url(32)); ?>">
        <link rel="shortcut icon" href="<?php echo esc_url(get_site_icon_url()); ?>">
        <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_site_icon_url(180)); ?>">
        <meta name="msapplication-TileImage" content="<?php echo esc_url(get_site_icon_url(270)); ?>">
        <meta name="msapplication-TileColor" content="#ffffff">
        <?php
    }
}
add_action('wp_head', 'luvsign_add_favicon_meta_tags', 1);


// ====================================================================================
// OPTION 2 : Schema.org Organization avec Logo
// ====================================================================================

/**
 * Ajoute les données structurées Schema.org avec le logo
 * pour améliorer l'affichage dans les résultats de recherche Google
 */
function luvsign_add_schema_org_logo() {
    // Ne l'ajouter que sur la page d'accueil
    if (is_front_page()) {
        // Récupérer le logo personnalisé ou le Site Icon
        $logo_url = '';

        // Option 1 : Custom Logo (WordPress 4.5+)
        if (function_exists('get_custom_logo')) {
            $custom_logo_id = get_theme_mod('custom_logo');
            if ($custom_logo_id) {
                $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
            }
        }

        // Option 2 : Site Icon si pas de logo personnalisé
        if (empty($logo_url) && function_exists('has_site_icon') && has_site_icon()) {
            $logo_url = get_site_icon_url(512);
        }

        // Si on a un logo, générer le Schema.org
        if (!empty($logo_url)) {
            $site_name = get_bloginfo('name');
            $site_url = home_url('/');
            $site_description = get_bloginfo('description');

            ?>
            <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "Organization",
              "name": "<?php echo esc_js($site_name); ?>",
              "url": "<?php echo esc_url($site_url); ?>",
              "logo": {
                "@type": "ImageObject",
                "url": "<?php echo esc_url($logo_url); ?>",
                "width": 512,
                "height": 512
              },
              "description": "<?php echo esc_js($site_description); ?>",
              "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "Customer Service"
              }
            }
            </script>
            <?php
        }
    }
}
add_action('wp_head', 'luvsign_add_schema_org_logo', 5);


// ====================================================================================
// OPTION 3 : Empêcher l'indexation séparée des images (comme vous l'avez demandé)
// ====================================================================================

/**
 * Ajoute noindex aux pages d'attachement (images)
 * pour qu'elles ne soient pas indexées séparément dans Google
 */
function luvsign_noindex_attachment_pages() {
    if (is_attachment()) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
    }
}
add_action('wp_head', 'luvsign_noindex_attachment_pages', 1);

/**
 * Rediriger les pages d'attachement vers la page parent
 * Alternative à noindex : redirige vers la page où l'image est utilisée
 */
function luvsign_redirect_attachment_to_parent() {
    if (is_attachment()) {
        global $post;
        if ($post->post_parent) {
            // Rediriger vers la page parent
            wp_redirect(get_permalink($post->post_parent), 301);
            exit;
        } else {
            // Si pas de parent, rediriger vers l'accueil
            wp_redirect(home_url('/'), 301);
            exit;
        }
    }
}
// Décommenter la ligne suivante pour activer la redirection (choisir entre noindex OU redirection)
// add_action('template_redirect', 'luvsign_redirect_attachment_to_parent');


// ====================================================================================
// OPTION 4 : Autoriser spécifiquement le favicon dans robots.txt virtuel
// ====================================================================================

/**
 * Modifie le robots.txt virtuel de WordPress pour autoriser le favicon
 */
function luvsign_custom_robots_txt($output, $public) {
    if ('0' === $public) {
        // Si le site n'est pas public, ne rien changer
        return $output;
    }

    $custom_rules = "
# Autoriser le favicon et logos pour Google Search
User-agent: *
Allow: /favicon.ico
Allow: /wp-content/uploads/favicon/
Allow: /wp-content/uploads/logo/

# Bloquer l'indexation séparée des images
User-agent: Googlebot-Image
Disallow: /wp-content/uploads/

# Googlebot normal peut accéder au favicon
User-agent: Googlebot
Allow: /favicon.ico
Allow: /wp-content/uploads/favicon/
Allow: /wp-content/uploads/logo/

";

    return $output . $custom_rules;
}
add_filter('robots_txt', 'luvsign_custom_robots_txt', 10, 2);


// ====================================================================================
// OPTION 5 : Débogage - Afficher l'URL du favicon dans la console
// ====================================================================================

/**
 * Affiche l'URL du favicon dans la console du navigateur pour le débogage
 * À retirer une fois le problème résolu
 */
function luvsign_debug_favicon_url() {
    if (current_user_can('administrator') && has_site_icon()) {
        $favicon_url = get_site_icon_url(192);
        ?>
        <script>
        console.log('🔍 Favicon URL (192x192):', '<?php echo esc_js($favicon_url); ?>');
        console.log('🔍 Favicon accessible?', 'Vérifiez en ouvrant cette URL directement');
        </script>
        <?php
    }
}
add_action('wp_footer', 'luvsign_debug_favicon_url');


// ====================================================================================
// INSTRUCTIONS D'INSTALLATION
// ====================================================================================

/*
 * COMMENT UTILISER CE CODE :
 *
 * Méthode 1 (RECOMMANDÉE) : Via le thème enfant Avada
 * 1. Créez un thème enfant Avada si ce n'est pas déjà fait
 * 2. Ouvrez le fichier functions.php du thème enfant
 * 3. Copiez-collez TOUT le contenu de ce fichier à la fin de functions.php
 * 4. Sauvegardez et uploadez via FTP ou le gestionnaire de fichiers
 *
 * Méthode 2 : Via Avada Theme Options
 * 1. Allez dans Avada → Theme Options → Custom Code
 * 2. Dans "Space before </head>", ajoutez le code HTML des balises favicon
 * 3. Dans "Code Fields (CSS/JS)", ajoutez les fonctions PHP (sans les balises <?php ?>)
 *
 * Méthode 3 : Via un plugin de Code Snippets
 * 1. Installez le plugin "Code Snippets"
 * 2. Créez un nouveau snippet
 * 3. Collez ce code (sans les balises <?php ?>)
 * 4. Activez le snippet
 *
 * APRÈS INSTALLATION :
 * 1. Videz le cache d'Avada : Avada → Performance → Clear Fusion Caches
 * 2. Videz le cache de votre plugin de cache
 * 3. Vérifiez le code source de votre site (clic droit → Afficher le code source)
 * 4. Cherchez les balises <link rel="icon"> dans le <head>
 * 5. Vérifiez que les URLs des favicons sont accessibles
 * 6. Demandez une ré-indexation dans Google Search Console
 * 7. Patientez 2-4 semaines pour voir le favicon dans les résultats Google
 */

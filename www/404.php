<?php
/**
 * 404 Error Page
 * Syrina Bee
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Erreur 404 - Page Non Trouvée</title>
    <link href="<?php echo ASSETS_PATH; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <div class="page-wrapper">
        <!-- start error-404-section -->
        <section class="error-404-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="content clearfix">
                            <div class="error">
                                <img src="<?php echo ASSETS_PATH; ?>images/error-404.png" alt>
                            </div>
                            <div class="error-message">
                                <h3>Oops! Page Non Trouvée!</h3>
                                <p>Désolé, la page que vous recherchez n'existe pas ou a été déplacée. Veuillez vérifier l'adresse web saisie.</p>
                                <a href="<?php echo SITE_URL; ?>/" class="theme-btn">Retour à l'accueil</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>  
        <!-- end error-404-section -->
    </div>
</body>
</html>

        <!-- start of tp-site-footer-section -->
        <footer class="tp-site-footer">
            <div class="tp-upper-footer">
                <div class="container">
                    <div class="row">
                        <div class="col col-lg-3 col-md-6 col-sm-12 col-12">
                            <div class="widget about-widget">
                                <div class="logo widget-title">
                                    <a href="<?php echo SITE_URL; ?>/" style="font-size: 28px; display: flex; align-items: center;"><img src="<?php echo ASSETS_PATH; ?>images/annahl-logo.png" alt="<?php echo htmlspecialchars(getSetting('site_name', 'Syrina Bee')); ?>" style="height: 60px; width: auto; margin-right: 10px;"> <?php echo htmlspecialchars(getSetting('site_name', 'Syrina Bee')); ?></a>
                                </div>
                                <p>Découvrez notre sélection de miels naturels et biologiques. Qualité garantie, directement du producteur à votre table.</p>
                                <ul>
                                    <?php if (getSetting('social_facebook')): ?><li><a href="<?php echo htmlspecialchars(getSetting('social_facebook')); ?>" target="_blank"><i class="ti-facebook"></i></a></li><?php endif; ?>
                                    <?php if (getSetting('social_twitter')): ?><li><a href="<?php echo htmlspecialchars(getSetting('social_twitter')); ?>" target="_blank"><i class="ti-twitter-alt"></i></a></li><?php endif; ?>
                                    <?php if (getSetting('social_instagram')): ?><li><a href="<?php echo htmlspecialchars(getSetting('social_instagram')); ?>" target="_blank"><i class="ti-instagram"></i></a></li><?php endif; ?>
                                    <?php if (getSetting('social_youtube')): ?><li><a href="<?php echo htmlspecialchars(getSetting('social_youtube')); ?>" target="_blank"><i class="ti-youtube"></i></a></li><?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-sm-12 col-12">
                            <div class="widget tp-service-link-widget">
                                <div class="widget-title">
                                    <h3>Contact</h3>
                                </div>
                                <div class="contact-ft">
                                    <ul>
                                        <li><i class="fi flaticon-pin"></i><?php echo htmlspecialchars(getSetting('contact_address', 'Tunis, Tunisie')); ?></li>
                                        <li><i class="fi flaticon-call"></i><?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?></li>
                                        <li><i class="fi flaticon-envelope"></i><?php echo htmlspecialchars(getSetting('contact_email', 'contact@syrinabee.tn')); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-sm-12 col-12">
                            <div class="widget link-widget">
                                <div class="widget-title">
                                    <h3>Mon Compte</h3>
                                </div>
                                <ul>
                                    <li><a href="<?php echo SITE_URL; ?>/shop.php">Boutique</a></li>
                                    <li><a href="<?php echo SITE_URL; ?>/cart.php">Panier</a></li>
                                    <li><a href="<?php echo SITE_URL; ?>/checkout.php">Commander</a></li>
                                    <li><a href="<?php echo SITE_URL; ?>/track-order.php">Suivre commande</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-sm-12 col-12">
                            <div class="widget link-widget">
                                <div class="widget-title">
                                    <h3>Informations</h3>
                                </div>
                                <ul>
                                    <li><a href="<?php echo SITE_URL; ?>/about.php">À propos</a></li>
                                    <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                                    <li><i class="fa fa-money"></i> Paiement à la livraison</li>
                                    <li><i class="fa fa-truck"></i> Livraison partout en Tunisie</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tp-lower-footer">
                <div class="container">
                    <div class="row">
                        <div class="col col-xs-12">
                            <p class="copyright">Copyright &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(getSetting('site_name', 'Syrina Bee')); ?>. Tous droits réservés.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-shape1">
                <i class="fi flaticon-honeycomb"></i>
            </div>
            <div class="footer-shape2">
                <i class="fi flaticon-honey-1"></i>
            </div>
        </footer>
        <!-- end of tp-site-footer-section -->

    </div>
    <!-- end of page-wrapper -->

    <!-- All JavaScript files -->
    <script src="<?php echo ASSETS_PATH; ?>js/jquery.min.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/modernizr.custom.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/jquery-plugin-collection.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/script.js"></script>
</body>
</html>

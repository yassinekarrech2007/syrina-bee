<?php
/**
 * About Page
 * Syrina Bee - Original Template Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';

$pageTitle = 'À propos';

include 'includes/header.php';
?>

<!-- start of breadcumb-section -->
<div class="tp-breadcumb-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tp-breadcumb-wrap">
                    <h2>À Propos</h2>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/"><i class="fi flaticon-home"></i> Accueil</a></li>
                        <li>À Propos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-shape-img-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
    <div class="hero-shape-img-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
</div>
<!-- end of tp-breadcumb-section-->

<!-- start about-section -->
<section class="about-section section-padding p-t-0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col col-lg-5 col-12">
                <div class="video-area">
                    <img src="<?php echo ASSETS_PATH; ?>images/about-annahl.png" alt="Annahl - Miel Naturel">
                </div>
            </div>
            <div class="col col-lg-7 col-12">
                <div class="about-area">
                    <div class="about-wrap">
                        <div class="about-title">
                            <small>À propos de notre entreprise</small>
                            <h2>Du miel <span>100% naturel</span> directement de nos ruches</h2>
                        </div>
                        <p>Bienvenue chez Syrina Bee, votre destination de confiance pour le miel naturel et les produits de la ruche en Tunisie. Depuis notre création, nous nous engageons à vous offrir les meilleurs produits apicoles, récoltés avec soin et passion par nos apiculteurs expérimentés.</p>
                        <p>Notre miel est récolté de manière traditionnelle, respectant les abeilles et leur environnement. Chaque pot de miel que nous proposons est le fruit d'un travail minutieux et d'un engagement envers la qualité supérieure.</p>
                        <a href="<?php echo SITE_URL; ?>/shop.php" class="btn theme-btn">Voir nos produits<i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end about-section -->

<!-- category-area-start -->
<section class="category-area-s2 style-2 section-padding">
    <div class="container">
        <div class="category-wrap">
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-12">
                    <div class="category-item">
                        <div class="category-icon">
                            <img src="<?php echo ASSETS_PATH; ?>images/category/icon-1.png" alt="">
                        </div>
                        <div class="category-content">
                            <h2><a href="<?php echo SITE_URL; ?>/shop.php">Miel de Thym</a></h2>
                            <p>Réputé pour ses propriétés antiseptiques et antibactériennes, notre miel de thym est récolté dans les régions de la Tunisie.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-12">
                    <div class="category-item">
                        <div class="category-icon">
                            <img src="<?php echo ASSETS_PATH; ?>images/category/icon-2.png" alt="">
                        </div>
                        <div class="category-content">
                            <h2><a href="<?php echo SITE_URL; ?>/shop.php">Miel de Fleurs</a></h2>
                            <p>Un mélange naturel de nectars de différentes fleurs sauvages, offrant un goût doux et équilibré.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-12">
                    <div class="category-item">
                        <div class="category-icon">
                            <img src="<?php echo ASSETS_PATH; ?>images/category/icon-3.png" alt="">
                        </div>
                        <div class="category-content">
                            <h2><a href="<?php echo SITE_URL; ?>/shop.php">Miel d'Eucalyptus</a></h2>
                            <p>Aux vertus respiratoires reconnues, ce miel est idéal pour les périodes hivernales.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- category-area-end -->

<!-- start tp-fun-fact-section -->
<section class="tp-fun-fact-section section-padding pt0">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="tp-fun-fact-grids clearfix">
                    <div class="grid">
                        <div class="info">
                            <h3><span class="odometer" data-count="500">00</span>+</h3>
                            <p>Clients Satisfaits</p>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="info">
                            <h3><span class="odometer" data-count="10">00</span>+</h3>
                            <p>Types de Miel</p>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="info">
                            <h3><span class="odometer" data-count="5">00</span></h3>
                            <p>Années d'Expérience</p>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="info">
                            <h3><span class="odometer" data-count="24">00</span></h3>
                            <p>Gouvernorats Livrés</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end tp-fun-fact-section -->

<!-- testimonial-area-start -->
<section class="testimonial-area section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="section-title">
                    <h2>Témoignages <span>Clients</span></h2>
                    <p>Découvrez ce que nos clients disent de nos produits et de notre service.</p>
                </div>
            </div>
        </div>
        <div class="testimonial-wrap">
            <div class="testimonial-active">
                <div class="testimonial-item">
                    <div class="testimonial-img">
                        <div class="initials-avatar" style="width: 120px; height: 120px; background: linear-gradient(135deg, #d4a762, #c49652); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <span style="color: #fff; font-size: 36px; font-weight: 600;">AB</span>
                        </div>
                        <div class="t-quote">
                            <i class="fi flaticon-left-quote"></i>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <p>Excellent miel de qualité! La livraison était rapide et le produit est vraiment authentique. Je recommande vivement Syrina Bee pour tous ceux qui cherchent du vrai miel naturel tunisien.</p>
                        <div class="testimonial-author">
                            <h3>Ahmed Ben Ali</h3>
                            <span>Client fidèle</span>
                        </div>
                        <div class="t-content-quote">
                            <i class="fi flaticon-left-quote"></i>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-img">
                        <div class="initials-avatar" style="width: 120px; height: 120px; background: linear-gradient(135deg, #d4a762, #c49652); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <span style="color: #fff; font-size: 36px; font-weight: 600;">KT</span>
                        </div>
                        <div class="t-quote">
                            <i class="fi flaticon-left-quote"></i>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <p>J'ai commandé plusieurs fois chez Syrina Bee et je n'ai jamais été déçu. Le miel de thym est particulièrement délicieux et a vraiment aidé ma famille pendant l'hiver.</p>
                        <div class="testimonial-author">
                            <h3>Karim Trabelsi</h3>
                            <span>Tunis</span>
                        </div>
                        <div class="t-content-quote">
                            <i class="fi flaticon-left-quote"></i>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-img">
                        <div class="initials-avatar" style="width: 120px; height: 120px; background: linear-gradient(135deg, #d4a762, #c49652); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <span style="color: #fff; font-size: 36px; font-weight: 600;">MS</span>
                        </div>
                        <div class="t-quote">
                            <i class="fi flaticon-left-quote"></i>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <p>Le paiement à la livraison est très pratique. Le miel est arrivé bien emballé et le goût est exceptionnel. Je recommande à 100%!</p>
                        <div class="testimonial-author">
                            <h3>Mohamed Sassi</h3>
                            <span>Sfax</span>
                        </div>
                        <div class="t-content-quote">
                            <i class="fi flaticon-left-quote"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial-area-end -->

<!-- client-area start -->
<section class="client-area s2">
    <div class="container">
        <h2 class="hidden">Partenaires</h2>
        <div class="client-item">
            <div class="client-carousel owl-carousel">
                <img src="<?php echo ASSETS_PATH; ?>images/client/img-1.png" alt="partenaire">
                <img src="<?php echo ASSETS_PATH; ?>images/client/img-2.png" alt="partenaire">
                <img src="<?php echo ASSETS_PATH; ?>images/client/img-3.png" alt="partenaire">
                <img src="<?php echo ASSETS_PATH; ?>images/client/img-4.png" alt="partenaire">
                <img src="<?php echo ASSETS_PATH; ?>images/client/img-5.png" alt="partenaire">
            </div>
        </div>
    </div>
</section>
<!-- client-area end -->

<?php include 'includes/footer.php'; ?>

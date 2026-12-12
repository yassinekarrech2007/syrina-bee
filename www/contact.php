<?php
/**
 * Contact Page
 * Syrina Bee - Original Template Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';

$pageTitle = 'Contact';
$messageSent = false;
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Le nom est requis.';
    }
    
    if (empty($email) || !isValidEmail($email)) {
        $errors['email'] = 'Email invalide.';
    }
    
    if (empty($message)) {
        $errors['message'] = 'Le message est requis.';
    }
    
    if (empty($errors)) {
        // Here you would typically send an email or store the message
        $messageSent = true;
    }
}

include 'includes/header.php';
?>

<!-- start of breadcumb-section -->
<div class="tp-breadcumb-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tp-breadcumb-wrap">
                    <h2>Contactez-nous</h2>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/"><i class="fi flaticon-home"></i> Accueil</a></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-shape-img-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
    <div class="hero-shape-img-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
</div>
<!-- end of tp-breadcumb-section-->

<!-- start contact-pg-contact-section -->
<section class="contact-pg-contact-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-6 col-12">
                <div class="section-title-s3">
                    <h2>Nos Coordonnées</h2>
                </div>
                <div class="contact-details">
                    <p>N'hésitez pas à nous contacter pour toute question concernant nos produits ou vos commandes. Nous sommes là pour vous aider!</p>
                    <ul>
                        <li>
                            <div class="icon">
                                <i class="ti-location-pin"></i>
                            </div>
                            <h5>Notre Adresse</h5>
                            <p><?php echo htmlspecialchars(getSetting('contact_address', 'Tunis, Tunisie')); ?></p>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="ti-mobile"></i>
                            </div>
                            <h5>Téléphone</h5>
                            <p><?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?></p>
                        </li>
                        <?php if (getSetting('contact_whatsapp')): ?>
                        <li>
                            <div class="icon">
                                <i class="fa fa-whatsapp"></i>
                            </div>
                            <h5>WhatsApp</h5>
                            <p><?php echo htmlspecialchars(getSetting('contact_whatsapp')); ?></p>
                        </li>
                        <?php endif; ?>
                        <li>
                            <div class="icon">
                                <i class="ti-email"></i>
                            </div>
                            <h5>Email</h5>
                            <p><?php echo htmlspecialchars(getSetting('contact_email', 'contact@syrinabee.tn')); ?></p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col col-lg-6 col-12">
                <div class="contact-form-area">
                    <div class="section-title-s3">
                        <h2>Formulaire de Contact</h2>
                    </div>
                    
                    <?php if ($messageSent): ?>
                    <div class="alert alert-success">
                        <i class="fa fa-check-circle"></i> Merci! Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.
                    </div>
                    <?php else: ?>
                    
                    <div class="contact-form">
                        <form method="post" id="contact-form">
                            <div class="<?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                                <input type="text" class="form-control" name="name" id="name" placeholder="Votre Nom*" value="<?php echo $name ?? ''; ?>">
                                <?php if (isset($errors['name'])): ?>
                                    <span class="error-text"><?php echo $errors['name']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="<?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Votre Email*" value="<?php echo $email ?? ''; ?>">
                                <?php if (isset($errors['email'])): ?>
                                    <span class="error-text"><?php echo $errors['email']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <input type="text" class="form-control" name="phone" id="phone" placeholder="Téléphone" value="<?php echo $phone ?? ''; ?>">
                            </div>
                            <div>
                                <input type="text" class="form-control" name="address" id="address" placeholder="Adresse" value="<?php echo $address ?? ''; ?>">
                            </div>
                            <div class="comment-area <?php echo isset($errors['message']) ? 'has-error' : ''; ?>">
                                <textarea name="message" id="message" placeholder="Votre Message*"><?php echo $message ?? ''; ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <span class="error-text"><?php echo $errors['message']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="submit-area">
                                <button type="submit" class="theme-btn">Envoyer le message</button>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col col-xs-12">
                <div class="contact-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d408472.6912088092!2d9.83971615!3d36.8002068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12fd337f5e7ef543%3A0xd671924e714a0275!2sTunis%2C%20Tunisia!5e0!3m2!1sen!2s!4v1702200000000!5m2!1sen!2s"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end contact-pg-contact-section -->

<style>
.contact-details ul {
    list-style: none;
    padding: 0;
    margin: 30px 0;
}
.contact-details ul li {
    display: flex;
    align-items: flex-start;
    margin-bottom: 25px;
}
.contact-details ul li .icon {
    width: 50px;
    height: 50px;
    background: #f5a623;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
}
.contact-details ul li .icon i {
    color: #fff;
    font-size: 20px;
}
.contact-details ul li h5 {
    margin: 0 0 5px;
    font-size: 18px;
    color: #333;
}
.contact-details ul li p {
    margin: 0;
    color: #666;
}
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
}
.contact-form textarea {
    height: 150px;
    resize: vertical;
}
.contact-form input:focus,
.contact-form textarea:focus {
    border-color: #f5a623;
    outline: none;
}
.contact-form .has-error input,
.contact-form .has-error textarea {
    border-color: #dc3545;
}
.contact-form .error-text {
    color: #dc3545;
    font-size: 12px;
    display: block;
    margin-top: -10px;
    margin-bottom: 10px;
}
.contact-map iframe {
    width: 100%;
    border-radius: 10px;
}
.section-title-s3 h2 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #333;
}
.alert-success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px 20px;
    border-radius: 5px;
    margin-bottom: 20px;
}
</style>

<?php include 'includes/footer.php'; ?>

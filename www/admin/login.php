<?php
/**
 * Admin Login Page
 * Syrina Bee - Original Template Design
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/Admin.php';

// Redirect if already logged in
if (isAdminLoggedIn()) {
    redirect(SITE_URL . '/admin/');
}

$error = '';

// Create default admin if none exists
$adminModel = new Admin();
$adminModel->createDefaultAdmin();

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $admin = $adminModel->verify($email, $password);
        
        if ($admin) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = (string)$admin['_id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            
            redirect(SITE_URL . '/admin/');
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Syrina Bee">
    <link rel="shortcut icon" type="image/png" href="<?php echo ASSETS_PATH; ?>images/favicon.png">
    <title>Connexion Admin - <?php echo SITE_NAME; ?></title>
    
    <!-- CSS Files -->
    <link href="<?php echo ASSETS_PATH; ?>css/themify-icons.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/flaticon.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/animate.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/owl.carousel.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/owl.theme.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/slick.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/slick-theme.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/owl.transitions.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/odometer-theme-default.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/jquery.fancybox.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/style.css" rel="stylesheet">
</head>
<body>

    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- start preloader -->
        <div class="preloader">
            <div class="inner">
                <span class="icon"><i><img src="<?php echo ASSETS_PATH; ?>images/bee.png" alt=""></i></span>
            </div>
        </div>
        <!-- end preloader -->

        <!-- login-area start -->
        <div class="tp-login-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <form class="tp-accountWrapper" action="<?php echo SITE_URL; ?>/admin/login.php" method="POST">
                            <div class="tp-accountInfo">
                                <div class="tp-accountInfoHeader">
                                    <a href="<?php echo SITE_URL; ?>/">Syrina Bee</a>
                                    <span class="tp-accountBtn" style="background: #d4a762; color: #fff; padding: 8px 15px; border-radius: 5px;">
                                        <span class=""><i class="fa fa-lock"></i> Admin</span>
                                    </span>
                                </div>
                                <div class="image">
                                    <img src="<?php echo ASSETS_PATH; ?>images/login.png" alt="">
                                </div>
                                <div class="back-home">
                                    <a class="tp-accountBtn" href="<?php echo SITE_URL; ?>/">
                                        <span class=""><i class="fa fa-arrow-left"></i> Retour au site</span>
                                    </a>
                                </div>
                            </div>
                            <div class="tp-accountForm form-style">
                                <div class="fromTitle">
                                    <h2>Administration</h2>
                                    <p>Connectez-vous à votre panneau d'administration</p>
                                </div>
                                
                                <?php if ($error): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo htmlspecialchars($error); ?>
                                </div>
                                <?php endif; ?>
                                
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <label>Email</label>
                                        <input type="email" id="email" name="email" placeholder="admin@syrinabee.tn" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="form-group">
                                            <label>Mot de passe</label>
                                            <input class="pwd" type="password" placeholder="Votre mot de passe" name="password" required>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default reveal" type="button"><i class="fa fa-eye"></i></button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <button type="submit" class="tp-accountBtn"><i class="fa fa-sign-in"></i> Connexion</button>
                                    </div>
                                </div>
                                
                                <div style="margin-top: 20px; padding: 15px; background: #f9f9f9; border-radius: 5px; text-align: center;">
                                    <p style="margin: 0; color: #666; font-size: 13px;"><i class="fa fa-info-circle"></i> Identifiants par défaut:</p>
                                    <p style="margin: 5px 0 0 0; color: #333; font-size: 12px;"><strong>Email:</strong> admin@syrinabee.tn | <strong>Mot de passe:</strong> admin123</p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- login-area end -->

    </div>
    <!-- end of page-wrapper -->

    <!-- JavaScript files -->
    <script src="<?php echo ASSETS_PATH; ?>js/jquery.min.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/jquery-ui.min.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/jquery-plugin-collection.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/script.js"></script>
    <script src="<?php echo ASSETS_PATH; ?>js/modernizr.custom.js"></script>
    
    <script>
        // Password visibility toggle
        document.querySelector('.reveal').addEventListener('click', function() {
            var pwd = document.querySelector('.pwd');
            var icon = this.querySelector('i');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>

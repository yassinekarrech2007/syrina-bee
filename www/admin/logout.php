<?php
/**
 * Admin Logout
 * Syrina Bee
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config/config.php';

// Destroy session
session_destroy();

// Redirect to login
redirect(SITE_URL . '/admin/login.php');

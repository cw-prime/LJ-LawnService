<?php
/**
 * User Logout Page
 *
 * Purpose: Securely destroy user session and redirect to homepage
 * Features: Session destruction, audit logging, secure redirect
 * Dependencies: includes/auth.php, includes/session.php
 *
 * @author Lawrence Jackson Lawn Service - Phase 5: Authentication System
 * @version 1.0
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/auth.php';

// Initialize session
init_session();

// Logout user and redirect to homepage
logout_user('/public/index.php');

// This code should never be reached due to the redirect above
exit;

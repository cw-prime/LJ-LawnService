<?php
/**
 * Public-facing proxy for the admin AJAX endpoint.
 *
 * Routes requests from /admin/api/update-appointment-status(.php)
 * to the core script located outside the public web root.
 */

require_once __DIR__ . '/../../../admin/api/update-appointment-status.php';

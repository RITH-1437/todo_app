<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once '../../config/app.php';
require_once '../../helpers/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setToast('Invalid request.', 'error');
    redirect('../index.php');
}

session_unset();
session_destroy();
header('Location: login.php');
exit();
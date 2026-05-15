<?php
require_once __DIR__ . '/config.php';
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'franchisor') header('Location: ' . BASE_URL . '/dashboard/franchisor.php');
    else header('Location: ' . BASE_URL . '/dashboard/outlet.php');
} else {
    header('Location: ' . BASE_URL . '/auth/login.php');
}
exit;

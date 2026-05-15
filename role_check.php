<?php
if (($_SESSION['role'] ?? '') !== 'franchisor') {
    header('Location: ' . BASE_URL . '/dashboard/outlet.php');
    exit;
}

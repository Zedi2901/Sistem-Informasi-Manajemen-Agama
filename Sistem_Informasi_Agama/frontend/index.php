<?php
// frontend/index.php — entry point
session_start();
require_once __DIR__ . '/../backend/helpers/functions.php';
if (isset($_SESSION['user_id'])) {
    redirect('frontend/dashboard/index.php');
} else {
    redirect('frontend/auth/login.php');
}

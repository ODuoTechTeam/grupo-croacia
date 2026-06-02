<?php
require_once __DIR__ . '/../config/auth.php';
admin_logout();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;

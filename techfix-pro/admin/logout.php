<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../config/database.php';
session_destroy();
redirect(SITE_URL . '/admin/login.php');

<?php
/**
 * Student Event Management System - Logout
 * Handles user logout and session cleanup
 */

require_once 'includes/auth.php';

// Logout user and redirect to login page
logoutUser();
header('Location: login.php');
exit();
?>
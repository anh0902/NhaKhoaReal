<?php
session_start();
require 'header.php';

// Route based on login status
if (!empty($_SESSION['user'])) {
    // If admin, redirect to admin panel
    
    // Customer logged in
    require 'home_customer.php';
} else {
    // Not logged in
    require 'home_public.php';
}

require 'footer.php';

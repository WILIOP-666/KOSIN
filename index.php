<?php
// Main entry point for the Kosin Aja application
session_start();

// Include configuration
require_once 'config/database.php';
require_once 'config/app.php';

// Include models
require_once 'models/UserModel.php';
require_once 'models/KostModel.php';
require_once 'models/BookingModel.php';
require_once 'models/PaymentModel.php';
require_once 'models/ReviewModel.php';

// Include controllers
require_once 'controllers/BaseController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/KostController.php';
require_once 'controllers/BookingController.php';
require_once 'controllers/PaymentController.php';

// Include libraries
require_once 'lib/midtrans.php';

// Simple routing mechanism
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Handle logout separately
if ($page === 'logout') {
    $authController = new AuthController();
    $authController->logout();
    exit();
}

// Page routing
switch($page) {
    case 'home':
        include 'views/home.php';
        break;
    case 'search':
        include 'views/search.php';
        break;
    case 'detail':
        include 'views/detail.php';
        break;
    case 'login':
        include 'views/auth/login.php';
        break;
    case 'register':
        include 'views/auth/register.php';
        break;
    case 'booking':
        include 'views/booking.php';
        break;
    case 'payment':
        include 'views/payment.php';
        break;
    case 'dashboard':
        include 'views/dashboard.php';
        break;
    case 'owner/dashboard':
        include 'views/owner/dashboard.php';
        break;
    case 'admin/dashboard':
        include 'views/admin/dashboard.php';
        break;
    default:
        include 'views/404.php';
        break;
}
?>
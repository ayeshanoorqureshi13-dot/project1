<?php
require_once __DIR__ . '/../../backend/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Art Gallery' : 'Art Gallery'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Raleway', sans-serif;
        }
        .heading-font {
            font-family: 'Playfair Display', serif;
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #d4af37;
            transition: width 0.3s;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/art-gallery-website/frontend/index.php" class="flex items-center space-x-2">
                    <i class="fas fa-palette text-3xl text-yellow-600"></i>
                    <span class="heading-font text-2xl font-bold text-gray-800">Art Gallery</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/art-gallery-website/frontend/index.php" class="nav-link text-gray-700 hover:text-yellow-600 font-medium">Gallery</a>
                    <a href="/art-gallery-website/frontend/cart.php" class="nav-link text-gray-700 hover:text-yellow-600 font-medium">
                        <i class="fas fa-shopping-cart"></i> Cart
                        <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                            <span class="ml-1 bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                <?php echo $_SESSION['cart_count']; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <a href="/art-gallery-website/backend/admin/dashboard.php" class="nav-link text-gray-700 hover:text-yellow-600 font-medium">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="/art-gallery-website/frontend/profile.php" class="nav-link text-gray-700 hover:text-yellow-600 font-medium">
                            <i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                        </a>
                        <a href="/art-gallery-website/frontend/logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="/art-gallery-website/frontend/login.php" class="text-gray-700 hover:text-yellow-600 font-medium">Login</a>
                        <a href="/art-gallery-website/frontend/register.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                            Register
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden py-4 border-t">
                <div class="flex flex-col space-y-4">
                    <a href="/art-gallery-website/frontend/index.php" class="text-gray-700 hover:text-yellow-600 font-medium">Gallery</a>
                    <a href="/art-gallery-website/frontend/cart.php" class="text-gray-700 hover:text-yellow-600 font-medium">
                        <i class="fas fa-shopping-cart"></i> Cart
                        <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                            <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                <?php echo $_SESSION['cart_count']; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <a href="/art-gallery-website/backend/admin/dashboard.php" class="text-gray-700 hover:text-yellow-600 font-medium">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="/art-gallery-website/frontend/profile.php" class="text-gray-700 hover:text-yellow-600 font-medium">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a href="/art-gallery-website/frontend/logout.php" class="text-red-500 hover:text-red-600 font-medium">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="/art-gallery-website/frontend/login.php" class="text-gray-700 hover:text-yellow-600 font-medium">Login</a>
                        <a href="/art-gallery-website/frontend/register.php" class="text-yellow-600 hover:text-yellow-700 font-medium">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printers Club - Premium Printing Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A', // Blue-900
                        secondary: '#F59E0B', // Amber-500
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">
    <!-- Top Bar -->
    <div class="bg-primary text-white text-sm py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex space-x-4">
                <span><i class="fas fa-phone mr-2"></i> +91 98765 43210</span>
                <span class="hidden md:inline"><i class="fas fa-envelope mr-2"></i> info@printersclub.example.com</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-secondary transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-secondary transition"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-secondary transition"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-primary flex items-center">
                <i class="fas fa-print text-secondary mr-2 text-3xl"></i>
                Printers<span class="text-secondary">Club</span>
            </a>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-600 focus:outline-none" id="mobile-menu-btn">
                <i class="fas fa-bars text-2xl"></i>
            </button>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex space-x-8 font-medium">
                <a href="index.php" class="text-gray-700 hover:text-primary transition <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'text-primary border-b-2 border-secondary' : ''; ?>">Home</a>
                <a href="services.php" class="text-gray-700 hover:text-primary transition <?php echo (basename($_SERVER['PHP_SELF']) == 'services.php') ? 'text-primary border-b-2 border-secondary' : ''; ?>">Services</a>
                <a href="#" class="text-gray-700 hover:text-primary transition">Products</a>
                <a href="#" class="text-gray-700 hover:text-primary transition">About Us</a>
                <a href="contact.php" class="text-gray-700 hover:text-primary transition <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'text-primary border-b-2 border-secondary' : ''; ?>">Contact</a>
            </nav>

            <a href="contact.php" class="hidden md:inline-block bg-secondary text-white px-6 py-2 rounded-md font-medium hover:bg-yellow-600 transition shadow-sm">
                Get a Quote
            </a>
        </div>

        <!-- Mobile Nav Menu -->
        <div class="md:hidden hidden bg-white border-t border-gray-100 absolute w-full" id="mobile-menu">
            <div class="container mx-auto px-4 py-3 flex flex-col space-y-3">
                <a href="index.php" class="text-gray-700 hover:text-primary block py-2 border-b border-gray-50">Home</a>
                <a href="services.php" class="text-gray-700 hover:text-primary block py-2 border-b border-gray-50">Services</a>
                <a href="#" class="text-gray-700 hover:text-primary block py-2 border-b border-gray-50">Products</a>
                <a href="#" class="text-gray-700 hover:text-primary block py-2 border-b border-gray-50">About Us</a>
                <a href="contact.php" class="text-gray-700 hover:text-primary block py-2">Contact</a>
            </div>
        </div>
    </header>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });
    </script>

    <!-- Main Content Wrapper -->
    <main class="flex-grow">

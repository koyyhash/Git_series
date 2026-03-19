<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Utol Builders | Green · Glass · Steel · Aluminum — Cavite</title>

  <!-- Tailwind + Font Awesome + modern font -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .card-hover { transition: all 0.25s ease; }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 25px -5px rgba(5, 150, 105, 0.15), 0 10px 10px -5px rgba(5, 150, 105, 0.1); }
    .green-gradient-bg { background: linear-gradient(145deg, #f0fdf4 0%, #dcfce7 100%); }
    .hero-overlay-green { background: linear-gradient(135deg, rgba(2, 84, 47, 0.75) 0%, rgba(5, 122, 85, 0.7) 100%); }

    /* Mobile menu animation */
    .mobile-menu-enter {
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, opacity 0.2s ease;
    }
    .mobile-menu-enter-active {
      max-height: 300px; /* enough for menu items */
      opacity: 1;
    }
  </style>
</head>
<body class="bg-white text-gray-800 antialiased">

  <!-- ===== RESPONSIVE HEADER WITH MOBILE MENU ===== -->
  <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-sm border-b border-green-100 shadow-sm">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between flex-wrap">
      <!-- Logo / brand -->
      <a href="index.php" class="text-2xl font-bold text-green-700 tracking-tight flex items-center gap-2">
        <i class="fa-solid fa-building text-green-500 text-3xl"></i>
        <span>UTOL <span class="text-green-600">BUILDERS</span></span>
      </a>

      <!-- Desktop navigation (hidden on mobile) -->
      <nav class="hidden md:flex items-center space-x-8 text-gray-700 font-medium">
        <a href="index.php" class="hover:text-green-600 transition">Home</a>
        <a href="services.php" class="hover:text-green-600 transition">Services</a>
        <a href="project.php" class="hover:text-green-600 transition">Projects</a>
        <a href="about.php" class="hover:text-green-600 transition">About</a>
        <a href="contact.php" class="hover:text-green-600 transition">Contact</a>
      </nav>

      <!-- CTA button & mobile menu icon -->
      <div class="flex items-center gap-3">
        <a href="https://web.facebook.com/messages/t/100406852052287" target="_blank" class="hidden sm:inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-5 rounded-full shadow-md transition text-sm">
          <i class="fa-brands fa-facebook-messenger mr-1"></i> Message us
        </a>

        <!-- Hamburger button (visible on mobile) -->
        <button id="menuBtn" class="md:hidden text-green-700 text-2xl focus:outline-none transition-transform duration-200">
          <i id="menuIcon" class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>

    <!-- Mobile menu (hidden by default) -->
    <div id="mobileMenu" class="md:hidden bg-white border-t border-green-100 shadow-lg overflow-hidden transition-all duration-300 max-h-0 opacity-0">
      <div class="container mx-auto px-6 py-4 flex flex-col space-y-3">
        <a href="index.php" class="text-gray-700 hover:text-green-600 font-medium py-2 border-b border-green-50">Home</a>
        <a href="services.php" class="text-gray-700 hover:text-green-600 font-medium py-2 border-b border-green-50">Services</a>
        <a href="project.php" class="text-gray-700 hover:text-green-600 font-medium py-2 border-b border-green-50">Projects</a>
        <a href="about.php" class="text-gray-700 hover:text-green-600 font-medium py-2 border-b border-green-50">About</a>
        <a href="contact.php" class="text-gray-700 hover:text-green-600 font-medium py-2 border-b border-green-50">Contact</a>
        <!-- Mobile CTA (shown only in menu) -->
        <a href="https://web.facebook.com/messages/t/100406852052287" target="_blank" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-full text-center mt-2 transition">
          <i class="fa-brands fa-facebook-messenger mr-1"></i> Message us
        </a>
      </div>
    </div>
  </header>

  <!-- Rest of your page content goes here... -->
  <main>
    <!-- Your existing content -->
  </main>

  <!-- Tiny script for mobile menu toggle -->
  <script>
    (function() {
      const menuBtn = document.getElementById('menuBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      const menuIcon = document.getElementById('menuIcon');

      if (menuBtn && mobileMenu && menuIcon) {
        menuBtn.addEventListener('click', function() {
          // Toggle classes for animation
          if (mobileMenu.classList.contains('max-h-0')) {
            mobileMenu.classList.remove('max-h-0', 'opacity-0');
            mobileMenu.classList.add('max-h-96', 'opacity-100'); // enough height
            menuIcon.classList.remove('fa-bars');
            menuIcon.classList.add('fa-times');
          } else {
            mobileMenu.classList.remove('max-h-96', 'opacity-100');
            mobileMenu.classList.add('max-h-0', 'opacity-0');
            menuIcon.classList.remove('fa-times');
            menuIcon.classList.add('fa-bars');
          }
        });
      }
    })();
  </script>

</body>
</html>
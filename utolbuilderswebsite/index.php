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
    /* subtle green glow for cards */
    .card-hover {
      transition: all 0.25s ease;
    }
    .card-hover:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 25px -5px rgba(5, 150, 105, 0.15), 0 10px 10px -5px rgba(5, 150, 105, 0.1);
    }
    .green-gradient-bg {
      background: linear-gradient(145deg, #f0fdf4 0%, #dcfce7 100%);
    }
    .hero-overlay-green {
      background: linear-gradient(135deg, rgba(2, 84, 47, 0.75) 0%, rgba(5, 122, 85, 0.7) 100%);
    }
  </style>
</head>
<body class="bg-white text-gray-800 antialiased">

  <!-- ===== MODERN HEADER (green accents) ===== -->
     <?php include 'includes/header.php'; ?>

  <main>
    <!-- ===== HERO SECTION – fresh green overlay / architectural glass bg ===== -->
    <section class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1574097656146-0b43b7660cb6?q=80&w=2070&auto=format&fit=crop');">
      <!-- rich green gradient overlay (instead of white) -->
      <div class="hero-overlay-green absolute inset-0"></div>
      
      <div class="relative container mx-auto px-6 py-28 md:py-36 text-center">
        <!-- subtle badge -->
        <span class="inline-block bg-green-100 text-green-800 text-sm font-semibold px-4 py-1 rounded-full mb-5 shadow-sm"><i class="fa-regular fa-building mr-1"></i> Cavite's trusted builders</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight drop-shadow-md max-w-4xl mx-auto">
          Glass · Aluminum · Steel <br class="hidden sm:block"><span class="text-green-100">precision work in Cavite</span>
        </h1>
        <p class="text-xl text-green-50 mt-6 max-w-2xl mx-auto font-light drop-shadow">
          Reliable fabrication & installation for residential & commercial projects — built with durability and modern design.
        </p>

        <!-- CTA buttons -->
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-10">
          <a href="https://web.facebook.com/messages/t/100406852052287" class="bg-white text-green-700 hover:bg-green-50 font-semibold py-3 px-8 rounded-full shadow-xl transition flex items-center justify-center gap-2 text-base">
            <i class="fa-brands fa-facebook-messenger text-xl"></i> Message us now
          </a>
          <a href="#" class="bg-transparent border-2 border-white text-white hover:bg-white/10 font-semibold py-3 px-8 rounded-full transition backdrop-blur-sm">
            View projects
          </a>
        </div>
      </div>

      <!-- wave separator (optional) -->
      <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto text-white">
          <path d="M0 0L60 10C120 20 240 40 360 48C480 56 600 52 720 44C840 36 960 24 1080 20C1200 16 1320 20 1380 22L1440 24V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V0Z" fill="currentColor"/>
        </svg>
      </div>
    </section>

    <!-- ===== TRUST BADGES / MINI FEATURES ===== -->
    <section class="py-12 bg-white border-b border-green-100">
      <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-5 text-center">
        <div class="flex flex-col items-center p-2">
          <i class="fa-regular fa-calendar-check text-3xl text-green-600 mb-2"></i>
          <span class="font-semibold text-gray-800">15+ years experience</span>
        </div>
        <div class="flex flex-col items-center p-2">
          <i class="fa-regular fa-building text-3xl text-green-600 mb-2"></i>
          <span class="font-semibold text-gray-800">200+ projects</span>
        </div>
        <div class="flex flex-col items-center p-2">
          <i class="fa-regular fa-face-smile text-3xl text-green-600 mb-2"></i>
          <span class="font-semibold text-gray-800">100% client satisfaction</span>
        </div>
        <div class="flex flex-col items-center p-2">
          <i class="fa-regular fa-clock text-3xl text-green-600 mb-2"></i>
          <span class="font-semibold text-gray-800">on-time delivery</span>
        </div>
      </div>
    </section>

    <!-- ===== SERVICES SECTION – modern 3x3 grid, green aesthetic ===== -->
    <section class="py-20 green-gradient-bg">
      <div class="container mx-auto px-6">
        <div class="text-center mb-14">
          <span class="text-green-600 font-semibold tracking-wider uppercase text-sm">Our expertise</span>
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">Glass, aluminum & steel <span class="text-green-600">specialists</span></h2>
          <p class="text-gray-600 max-w-2xl mx-auto mt-3">Every project combines functionality with clean, modern aesthetics</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- card 1 - glass -->
          <div class="bg-white/90 backdrop-blur-sm p-7 rounded-3xl shadow-md card-hover border border-green-100">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mb-5 text-3xl">
              <i class="fa-regular fa-window-maximize"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Glass works</h3>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">Tempered glass windows, frameless doors, shower enclosures, storefronts, and glass railings — custom cut and installed.</p>
            <a href="#" class="inline-flex items-center text-green-600 font-medium text-sm hover:text-green-800">Learn more <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <!-- card 2 - aluminum -->
          <div class="bg-white/90 backdrop-blur-sm p-7 rounded-3xl shadow-md card-hover border border-green-100">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mb-5 text-3xl">
              <i class="fa-regular fa-square"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Aluminum systems</h3>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">Sliding windows, curtain walls, partitions, and cladding. Lightweight, corrosion-resistant, and available in various finishes.</p>
            <a href="#" class="inline-flex items-center text-green-600 font-medium text-sm hover:text-green-800">Learn more <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <!-- card 3 - steel -->
          <div class="bg-white/90 backdrop-blur-sm p-7 rounded-3xl shadow-md card-hover border border-green-100">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mb-5 text-3xl">
              <i class="fa-solid fa-wrench"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Steel fabrication</h3>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">Custom steel gates, grilles, handrails, structural frames, and canopies — welding and finishing with precision.</p>
            <a href="#" class="inline-flex items-center text-green-600 font-medium text-sm hover:text-green-800">Learn more <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <!-- card 4 - stainless -->
          <div class="bg-white/90 backdrop-blur-sm p-7 rounded-3xl shadow-md card-hover border border-green-100">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mb-5 text-3xl">
              <i class="fa-regular fa-star"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Stainless steel</h3>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">Polished railings, kitchen fittings, and marine-grade applications. Durable, rust-resistant, and elegant.</p>
            <a href="#" class="inline-flex items-center text-green-600 font-medium text-sm hover:text-green-800">Learn more <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <!-- card 5 - glass & aluminum combo -->
          <div class="bg-white/90 backdrop-blur-sm p-7 rounded-3xl shadow-md card-hover border border-green-100">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mb-5 text-3xl">
              <i class="fa-regular fa-sun"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Skylights & canopies</h3>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">Structural glass canopies, aluminum louver systems, and polycarbonate roofing — maximize natural light.</p>
            <a href="#" class="inline-flex items-center text-green-600 font-medium text-sm hover:text-green-800">Learn more <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <!-- card 6 - consultation -->
          <div class="bg-white/90 backdrop-blur-sm p-7 rounded-3xl shadow-md card-hover border border-green-100">
            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mb-5 text-3xl">
              <i class="fa-regular fa-clipboard"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Free quotation & ocular</h3>
            <p class="text-gray-600 text-sm leading-relaxed mb-4">We visit your site, assess needs, and provide transparent quotes. No obligation — just expert advice.</p>
            <a href="#" class="inline-flex items-center text-green-600 font-medium text-sm hover:text-green-800">Schedule now <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== HOW WE WORK (process steps) ===== -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-800">Simple, transparent process</h2>
          <p class="text-gray-500 mt-2">From first chat to finished installation</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8 relative">
          <!-- connector line (hidden on mobile) -->
          <div class="hidden md:block absolute top-20 left-1/4 right-1/4 h-0.5 bg-green-200 -z-0"></div>
          
          <div class="text-center relative z-10">
            <div class="w-16 h-16 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">1</div>
            <h3 class="text-xl font-semibold text-gray-800">Quotation</h3>
            <p class="text-gray-500 text-sm mt-1">Share your vision — we prepare a detailed estimate within 24h.</p>
          </div>
          <div class="text-center relative z-10">
            <div class="w-16 h-16 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">2</div>
            <h3 class="text-xl font-semibold text-gray-800">Ocular visit</h3>
            <p class="text-gray-500 text-sm mt-1">We visit the site, take measurements, and finalize design.</p>
          </div>
          <div class="text-center relative z-10">
            <div class="w-16 h-16 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">3</div>
            <h3 class="text-xl font-semibold text-gray-800">Construction</h3>
            <p class="text-gray-500 text-sm mt-1">Precision fabrication & installation, with clean wrap-up.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== PORTFOLIO SNEAK PEEK ===== -->
    <section class="py-16 bg-gray-50">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12">
          <span class="text-green-600 font-semibold text-sm">RECENT PROJECTS</span>
          <h2 class="text-3xl font-bold text-gray-800 mt-1">Cavite builds we're proud of</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition group">
            <img src="https://images.unsplash.com/photo-1600607688962-a3bf9f647c3b?q=80&w=2070&auto=format&fit=crop" alt="glass facade" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500">
            <div class="p-5 bg-white">
              <h3 class="font-bold text-gray-800">Glass storefront · Dasmariñas</h3>
              <p class="text-sm text-gray-500">Tempered glass + aluminum frame</p>
            </div>
          </div>
          <div class="rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition group">
            <img src="https://images.unsplash.com/photo-1595428310075-41a3a1ccb2bc?q=80&w=2070&auto=format&fit=crop" alt="steel railing" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500">
            <div class="p-5 bg-white">
              <h3 class="font-bold text-gray-800">Steel handrail · Tagaytay</h3>
              <p class="text-sm text-gray-500">Powder-coated steel + wood cap</p>
            </div>
          </div>
          <div class="rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition group">
            <img src="https://images.unsplash.com/photo-1574359411659-15573a27fd0c?q=80&w=2070&auto=format&fit=crop" alt="aluminum window" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500">
            <div class="p-5 bg-white">
              <h3 class="font-bold text-gray-800">Aluminum windows · Imus</h3>
              <p class="text-sm text-gray-500">Sliding series with dark bronze finish</p>
            </div>
          </div>
        </div>
        <div class="text-center mt-10">
          <a href="#" class="inline-flex items-center text-green-700 border border-green-300 hover:bg-green-50 rounded-full px-6 py-3 font-medium transition">View full portfolio <i class="fa-solid fa-arrow-right ml-2"></i></a>
        </div>
      </div>
    </section>

    <!-- ===== GREEN CTA SECTION (vibrant) ===== -->
    <section class="bg-gradient-to-r from-green-700 to-green-600 py-20">
      <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to build something lasting?</h2>
        <p class="text-green-100 text-lg mb-8 max-w-2xl mx-auto">Let's talk about your glass, aluminum, or steel project — free consultation and quote.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="https://web.facebook.com/messages/t/100406852052287" class="bg-white text-green-700 hover:bg-gray-100 font-semibold py-3 px-8 rounded-full shadow-xl transition inline-flex items-center gap-2">
            <i class="fa-brands fa-facebook-messenger"></i> Message on Messenger
          </a>
          <a href="#" class="bg-green-800 text-white hover:bg-green-900 font-semibold py-3 px-8 rounded-full shadow-lg transition inline-flex items-center gap-2">
            <i class="fa-solid fa-phone"></i> (046) 432 1234
          </a>
        </div>
        <p class="text-green-200 text-sm mt-6"><i class="fa-regular fa-clock mr-1"></i> Usually replies within 1 hour</p>
      </div>
    </section>
  </main>

  <!-- ===== MODERN FOOTER (green tones) ===== -->
<?php include 'includes/footer.php'; ?>
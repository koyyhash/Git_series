<?php include 'includes/header.php'; ?>
<main>
    <!-- Page Title -->
    <section class="bg-green-50 py-12 border-b border-green-100">
      <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">Our projects</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">A selection of residential and commercial works across Cavite.</p>
      </div>
    </section>

    <!-- Filter / categories (optional) -->
    <section class="py-8 bg-white border-b border-green-100">
      <div class="container mx-auto px-6 flex flex-wrap justify-center gap-3">
        <button class="bg-green-600 text-white px-5 py-2 rounded-full text-sm font-medium">All</button>
        <button class="bg-green-50 hover:bg-green-100 text-gray-700 px-5 py-2 rounded-full text-sm font-medium transition">Glass</button>
        <button class="bg-green-50 hover:bg-green-100 text-gray-700 px-5 py-2 rounded-full text-sm font-medium transition">Aluminum</button>
        <button class="bg-green-50 hover:bg-green-100 text-gray-700 px-5 py-2 rounded-full text-sm font-medium transition">Steel</button>
        <button class="bg-green-50 hover:bg-green-100 text-gray-700 px-5 py-2 rounded-full text-sm font-medium transition">Stainless</button>
      </div>
    </section>

    <!-- Project grid -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Project 1 -->
          <div class="rounded-3xl overflow-hidden shadow-lg card-hover group">
            <img src="https://images.unsplash.com/photo-1600607688962-a3bf9f647c3b?q=80&w=2070&auto=format&fit=crop" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500" alt="Glass storefront">
            <div class="p-5 bg-white">
              <span class="text-xs text-green-600 font-semibold">GLASS</span>
              <h3 class="font-bold text-xl mt-1">Commercial storefront</h3>
              <p class="text-gray-500 text-sm">Dasmariñas – tempered glass, aluminum frame</p>
            </div>
          </div>
          <!-- Project 2 -->
          <div class="rounded-3xl overflow-hidden shadow-lg card-hover group">
            <img src="https://images.unsplash.com/photo-1595428310075-41a3a1ccb2bc?q=80&w=2070&auto=format&fit=crop" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500" alt="Steel railing">
            <div class="p-5 bg-white">
              <span class="text-xs text-green-600 font-semibold">STEEL</span>
              <h3 class="font-bold text-xl mt-1">Stair railing</h3>
              <p class="text-gray-500 text-sm">Tagaytay – powder-coated steel + wood</p>
            </div>
          </div>
          <!-- Project 3 -->
          <div class="rounded-3xl overflow-hidden shadow-lg card-hover group">
            <img src="https://images.unsplash.com/photo-1574359411659-15573a27fd0c?q=80&w=2070&auto=format&fit=crop" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500" alt="Aluminum windows">
            <div class="p-5 bg-white">
              <span class="text-xs text-green-600 font-semibold">ALUMINUM</span>
              <h3 class="font-bold text-xl mt-1">Sliding windows</h3>
              <p class="text-gray-500 text-sm">Imus – dark bronze finish</p>
            </div>
          </div>
          <!-- Project 4 -->
          <div class="rounded-3xl overflow-hidden shadow-lg card-hover group">
            <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=2070&auto=format&fit=crop" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500" alt="Glass canopy">
            <div class="p-5 bg-white">
              <span class="text-xs text-green-600 font-semibold">GLASS + STEEL</span>
              <h3 class="font-bold text-xl mt-1">Entrance canopy</h3>
              <p class="text-gray-500 text-sm">Silang – structural glass, steel supports</p>
            </div>
          </div>
          <!-- Project 5 -->
          <div class="rounded-3xl overflow-hidden shadow-lg card-hover group">
            <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?q=80&w=2074&auto=format&fit=crop" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500" alt="Stainless railings">
            <div class="p-5 bg-white">
              <span class="text-xs text-green-600 font-semibold">STAINLESS</span>
              <h3 class="font-bold text-xl mt-1">Pool railings</h3>
              <p class="text-gray-500 text-sm">Bacoor – marine-grade 304</p>
            </div>
          </div>
          <!-- Project 6 -->
          <div class="rounded-3xl overflow-hidden shadow-lg card-hover group">
            <img src="https://images.unsplash.com/photo-1604014237800-1c9102c219da?q=80&w=2070&auto=format&fit=crop" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500" alt="Aluminum composite panel">
            <div class="p-5 bg-white">
              <span class="text-xs text-green-600 font-semibold">ALUMINUM</span>
              <h3 class="font-bold text-xl mt-1">Building cladding</h3>
              <p class="text-gray-500 text-sm">General Trias – ACP installation</p>
            </div>
          </div>
        </div>
        <!-- load more (optional) -->
        <div class="text-center mt-12">
          <a href="#" class="inline-flex items-center border border-green-300 text-green-700 hover:bg-green-50 rounded-full px-8 py-3 font-medium transition">Load more projects <i class="fa-solid fa-arrow-right ml-2"></i></a>
        </div>
      </div>
    </section>
  </main>
<?php include 'includes/footer.php'; ?>
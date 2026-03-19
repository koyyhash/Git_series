<?php include 'includes/header.php'; ?>
<main>
    <!-- Page Title -->
    <section class="bg-green-50 py-12 border-b border-green-100">
      <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">Get in touch</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">We're here to answer your questions and discuss your project.</p>
      </div>
    </section>

    <!-- Contact cards + form -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-3 gap-8 mb-12">
          <!-- card 1: visit -->
          <div class="bg-green-50 p-6 rounded-2xl text-center card-hover border border-green-100">
            <div class="w-14 h-14 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4"><i class="fa-regular fa-map"></i></div>
            <h3 class="font-bold text-gray-800 text-lg">Visit us</h3>
            <p class="text-gray-600 text-sm mt-2">Governor's Drive, Brgy. Sampaloc 1, Dasmariñas, Cavite</p>
          </div>
          <!-- card 2: call -->
          <div class="bg-green-50 p-6 rounded-2xl text-center card-hover border border-green-100">
            <div class="w-14 h-14 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4"><i class="fa-regular fa-phone"></i></div>
            <h3 class="font-bold text-gray-800 text-lg">Call us</h3>
            <p class="text-gray-600 text-sm mt-2">(046) 432 1234<br>+63 917 123 4567</p>
          </div>
          <!-- card 3: chat -->
          <div class="bg-green-50 p-6 rounded-2xl text-center card-hover border border-green-100">
            <div class="w-14 h-14 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4"><i class="fa-regular fa-message"></i></div>
            <h3 class="font-bold text-gray-800 text-lg">Chat with us</h3>
            <p class="text-gray-600 text-sm mt-2">FB Messenger: @utolbuilders<br>Viber: +63 917 123 4567</p>
          </div>
        </div>

        <!-- Contact form + map -->
        <div class="grid md:grid-cols-2 gap-12 items-start">
          <!-- form -->
          <div class="bg-white p-8 rounded-3xl shadow-lg border border-green-100">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Send us a message</h2>
            <form action="#" method="POST" class="space-y-5">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Your name</label>
                <input type="text" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-300 focus:border-green-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                <input type="email" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-300 focus:border-green-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone (optional)</label>
                <input type="tel" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-300 focus:border-green-500 outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-300 focus:border-green-500 outline-none transition"></textarea>
              </div>
              <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition">Send message</button>
            </form>
          </div>
          <!-- map & social -->
          <div>
            <div class="rounded-3xl overflow-hidden shadow-lg border border-green-100 h-64 md:h-80 mb-6">
              <!-- Embed Google Maps placeholder (iframe) -->
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3865.123456789!2d120.123456!3d14.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTTCsDA3JzQ0LjQiTiAxMjDCsDA4JzUyLjgiRQ!5e0!3m2!1sen!2sph!4v1234567890" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="bg-green-50 p-6 rounded-2xl border border-green-100">
              <h3 class="font-bold text-gray-800 mb-3">Follow us</h3>
              <div class="flex gap-4">
                <a href="#" class="bg-white w-12 h-12 rounded-full flex items-center justify-center text-green-600 hover:bg-green-600 hover:text-white transition shadow-sm"><i class="fa-brands fa-facebook-f text-xl"></i></a>
                <a href="#" class="bg-white w-12 h-12 rounded-full flex items-center justify-center text-green-600 hover:bg-green-600 hover:text-white transition shadow-sm"><i class="fa-brands fa-instagram text-xl"></i></a>
                <a href="#" class="bg-white w-12 h-12 rounded-full flex items-center justify-center text-green-600 hover:bg-green-600 hover:text-white transition shadow-sm"><i class="fa-brands fa-viber text-xl"></i></a>
              </div>
              <p class="text-sm text-gray-500 mt-4"><i class="fa-regular fa-clock mr-1"></i> Office hours: Mon–Sat 8:00am – 5:00pm</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php include 'includes/footer.php'; ?>
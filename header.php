<header class="sticky top-0 z-50 bg-white shadow-xl"> <nav class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

    <a href="index.php" class="flex items-center space-x-3 group">
      <div class="w-14 h-14 rounded-full overflow-hidden border-4 border-[#fc0fc0] shadow-lg group-hover:shadow-2xl transition"> <img src="assets/mathru-shree-.jpg" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
      </div>
      <div>
        <h1 class="text-2xl font-bold text-[#fc0fc0] group-hover:text-[#d946ef] transition">Mathrushree</h1>
        <p class="text-xs text-pink-700 font-semibold">Fertility Center</p>
      </div>
    </a>

    <div class="hidden md:flex items-center space-x-8 text-gray-700 font-medium">

      <a href="index.php" class="hover:text-[#fc0fc0] font-semibold transition">Home</a>

      <div class="relative group cursor-pointer">
        <span class="hover:text-[#fc0fc0] font-semibold flex items-center gap-1 transition">Services </span>
        <div class="absolute hidden group-hover:block bg-white shadow-2xl rounded-lg w-60 py-3 text-gray-700 border border-pink-100 transition duration-300"> <a href="ivf.php" class="block px-5 py-2 hover:bg-pink-50 hover:text-[#d946ef] transition">IVF</a>
          <a href="icsi.php" class="block px-5 py-2 hover:bg-pink-50 hover:text-[#d946ef] transition">ICSI</a>
          <a href="iui.php" class="block px-5 py-2 hover:bg-pink-50 hover:text-[#d946ef] transition">IUI</a>
          <a href="embryofreezing.php" class="block px-5 py-2 hover:bg-pink-50 hover:text-[#d946ef] transition">Embryo Freezing</a>
          <a href="donorprogram.php" class="block px-5 py-2 hover:bg-pink-50 hover:text-[#d946ef] transition">Donor Program</a>
          <a href="pcos.php" class="block px-5 py-2 hover:bg-pink-50 hover:text-[#d946ef] transition">PCOS Care</a>
        </div>
      </div>

      <a href="doctors.php" class="hover:text-[#fc0fc0] transition">Doctors</a>
      <a href="successstories.php" class="hover:text-[#fc0fc0] transition">Success Stories</a>
      <a href="contact.php" class="hover:text-[#fc0fc0] transition">Contact</a>
      <a href="booking.php" class="px-6 py-3 rounded-full text-white font-bold btn-pink shadow-xl">Book Consultation</a>
    </div>
    <button class="md:hidden" id="menu-btn">
      <svg class="w-8 h-8" fill="none" stroke="#fc0fc0" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </nav>

  <div id="mobile-menu" class="hidden bg-white shadow-xl md:hidden"> <a href="index.php" class="block py-3 px-6 hover:bg-pink-50 transition">Home</a>

    <button onclick="this.nextElementSibling.classList.toggle('hidden')"
      class="block py-3 px-6 hover:bg-pink-50 text-left w-full font-semibold transition">
      Services 
    </button>
    <div class="hidden">
      <a href="IVF.php" class="block py-3 px-10 hover:bg-pink-100 transition">IVF</a> <a href="services.php" class="block py-3 px-10 hover:bg-pink-100 transition">ICSI</a>
      <a href="ICSI.PHP" class="block py-3 px-10 hover:bg-pink-100 transition">IUI</a>
      <a href="embryofreezing.php" class="block py-3 px-10 hover:bg-pink-100 transition">Embryo Freezing</a>
      <a href="doner.php" class="block py-3 px-10 hover:bg-pink-100 transition">Donor Program</a>
      <a href="pcoscare.php"
       class="block py-3 px-10 hover:bg-pink-100 transition">PCOS Care</a>
    </div>

    <a href="doctors.php" class="block py-3 px-6 hover:bg-pink-50 transition">Doctors</a>
    <a href="successstories.php" class="block py-3 px-6 hover:bg-pink-50 transition">Success Stories</a>
    <a href="contact.php" class="block py-3 px-6 hover:bg-pink-50 transition">Contact</a>
    <a href="booking.php" class="block py-3 px-6 bg-gradient-to-r from-[#fc0fc0] to-[#d946ef] text-white font-bold transition hover:opacity-90">Book Now</a>
  </div>
</header>

<script>
  document.getElementById('menu-btn')
    .addEventListener('click', () =>
      document.getElementById('mobile-menu').classList.toggle('hidden')
    );
</script>
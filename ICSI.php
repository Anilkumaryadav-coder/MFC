<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ICSI Treatment | Mathrushree Fertility Center</title>
<link href="https://cdn.tailwindcss.com" rel="stylesheet">
<style>
  body { font-family: 'Poppins', sans-serif; background:#faf5ff; }
  .title-main { font-size: 44px; font-weight: 700; color:#4c1d95; }
  .section-box { background:white; border-radius:20px; padding:35px; box-shadow:0 10px 30px rgba(0,0,0,0.08); }
  .section-box:hover { transform:translateY(-3px); transition:0.3s; }
  .book-btn { background:#4c1d95; padding:14px 45px; border-radius:50px; color:white; font-size:21px; font-weight:600; }
  .book-btn:hover { background:#2e1065; transition:0.3s; }
</style>
</head>
<body>

<section class="py-20">
<div class="max-w-7xl mx-auto px-6">

  <!-- Title -->
  <h2 class="title-main text-center">ICSI Treatment</h2>
  <p class="text-center text-gray-600 text-lg max-w-3xl mx-auto mt-4">
    ICSI (Intracytoplasmic Sperm Injection) helps couples overcome severe male infertility by injecting a selected single sperm directly into an egg to achieve successful fertilization.
  </p>

  <!-- Hero Card -->
  <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-0 bg-white shadow-2xl rounded-2xl overflow-hidden">

    <!-- Image -->
    <div class="h-[600px]">
      <img src="assets/icsi.jpg" class="w-full h-full object-cover" alt="ICSI Treatment">
    </div>

    <!-- Content -->
    <div class="flex flex-col justify-center p-12 space-y-6">
      <h3 class="text-3xl font-bold text-[#4c1d95]">What is ICSI?</h3>
      <p class="text-gray-700 text-lg leading-relaxed">
        Unlike standard IVF which mixes eggs and sperm together, ICSI injects a single best-quality sperm directly into the egg. 
        This method is extremely useful when sperm count, movement, or structure is poor, increasing the chances of healthy embryo development.
      </p>

      <h3 class="text-2xl font-semibold text-[#4c1d95]">When is ICSI recommended?</h3>
      <ul class="space-y-2 text-gray-700 text-lg">
        <li>• Very low sperm count</li>
        <li>• Poor sperm motility (slow-moving sperm)</li>
        <li>• Abnormal sperm morphology</li>
        <li>• Previous IVF failure</li>
        <li>• Obstructive azoospermia</li>
        <li>• Using frozen or surgically extracted sperm</li>
      </ul>
    </div>
  </div>

  <!-- Sections -->
  <div class="grid md:grid-cols-2 gap-12 mt-20">

    <div class="section-box">
      <h4 class="text-2xl font-bold text-[#4c1d95] mb-4">Steps in ICSI Procedure</h4>
      <ul class="space-y-2 text-gray-700 text-lg">
        <li>• Ovarian stimulation</li>
        <li>• Egg retrieval</li>
        <li>• Sperm selection under high magnification</li>
        <li>• Single sperm injection into egg</li>
        <li>• Embryo culture for 3–5 days</li>
        <li>• Embryo transfer to uterus</li>
      </ul>
    </div>

    <div class="section-box">
      <h4 class="text-2xl font-bold text-[#4c1d95] mb-4">Benefits of ICSI</h4>
      <ul class="space-y-2 text-gray-700 text-lg">
        <li>• Highest fertilization rate among treatments</li>
        <li>• Best solution for male infertility</li>
        <li>• Works even with extremely low sperm count</li>
        <li>• Ideal for couples with multiple IVF failures</li>
        <li>• Helps in cases of sperm extraction-based treatments</li>
        <li>• Increased pregnancy success rate</li>
      </ul>
    </div>
  </div>

  <!-- Success Rate -->
  <div class="text-center mt-20">
    <h3 class="text-3xl font-bold text-[#4c1d95]">Success Rate of ICSI</h3>
    <p class="max-w-3xl mx-auto text-gray-700 text-lg mt-3 leading-relaxed">
      Mathrushree Fertility Center provides world-class micro-lab technology and highly skilled embryologists
      ensuring superior embryo development and pregnancy outcomes for couples undergoing ICSI.
    </p>
  </div>

  <!-- CTA Button -->
  <div class="text-center mt-14">
    <a href="book_appointment.php" class="book-btn shadow-lg">Book Consultation Now</a>
    <p class="text-gray-600 mt-3 text-lg">Our fertility specialists are here to support you.</p>
  </div>

</div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>

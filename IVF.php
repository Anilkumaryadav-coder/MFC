<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mathrushree Fertility Center | Best IVF & Mother Care in India</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet"/>
  
</head>
<body class="bg-[#fdf2f8] text-gray-800">
  
<?php include 'header.php';?>
<style>
/* ===== IVF PAGE MODERN STYLES ===== */
.ivf-hero {
  background: linear-gradient(135deg, #ffe4f1, #e7d4ff);
  padding: 60px 20px;
}

.ivf-container {
  max-width: 1200px;
  margin: auto;
  padding: 0 18px;
}

.ivf-title {
  font-size: 52px;
  font-weight: 800;
  color: #4c1d95;
  text-align: center;
}

.ivf-sub {
  font-size: 19px;
  color: #4a4a4a;
  text-align: center;
  max-width: 780px;
  margin: 15px auto 0;
}

.ivf-card {
  background: #fff;
  border-radius: 30px;
  overflow: hidden;
  display: flex;
  flex-wrap: wrap;
  margin-top: 50px;
  box-shadow: 0 10px 28px rgba(100, 0, 200, .15);
  border: 2px solid #ede1ff;
  transition: .3s;
}
.ivf-card:hover {
  box-shadow: 0 14px 38px rgba(100, 0, 200, .25);
  transform: scale(1.01);
}

.ivf-img {
  width: 50%;
  min-height: 500px;
  object-fit: cover;
}
.ivf-text {
  width: 50%;
  padding: 45px;
}

.ivf-text h3 {
  font-size: 32px;
  font-weight: 700;
  color: #4c1d95;
  margin-bottom: 12px;
}

.ivf-text p, .ivf-text ul li {
  font-size: 18px;
  color: #555;
  line-height: 1.55;
}

.section-box {
  background: white;
  border-radius: 22px;
  padding: 30px;
  border: 2px solid #e5d5ff;
  box-shadow: 0 10px 25px rgba(200, 150, 255, 0.15);
  transition: .3s;
}
.section-box:hover {
  transform: translateY(-5px);
}

.book-btn {
  display: inline-block;
  background: #4c1d95;
  padding: 14px 45px;
  color: #fff;
  border-radius: 12px;
  font-size: 22px;
  box-shadow: 0 8px 18px rgba(100, 0, 200, .25);
  transition: .3s;
}
.book-btn:hover {
  background: #3b1681;
  box-shadow: 0 12px 26px rgba(100, 0, 200, .38);
  transform: translateY(-3px);
}

/* MOBILE */
@media (max-width: 992px) {
  .ivf-img, .ivf-text {
    width: 100%;
  }
  .ivf-img {
    min-height: 350px;
  }
  .ivf-text {
    padding: 25px;
  }
  .ivf-title {
    font-size: 42px;
  }
}
</style>

<!-- IVF WEBPAGE -->
<section class="ivf-hero">
  <div class="ivf-container">

    <h2 class="ivf-title">IVF Treatment</h2>
    <p class="ivf-sub">
      In Vitro Fertilization (IVF) is one of the most successful and advanced fertility treatments that helps couples overcome infertility and achieve pregnancy.
    </p>

    <!-- Main Card -->
    <div class="ivf-card">
      <img src="assets/ivf.jpg" class="ivf-img" alt="IVF Treatment">

      <div class="ivf-text">
        <h3>What is IVF?</h3>
        <p>
          IVF is recommended for couples struggling with infertility caused by PCOS, low sperm count, blocked fallopian tubes, reduced egg quality, unexplained infertility, or failed IUI cycles.
        </p>

        <h3>Steps in IVF Procedure</h3>
        <ul style="margin-left: 22px;">
          <li>Ovarian stimulation to produce multiple mature eggs</li>
          <li>Egg retrieval under mild sedation</li>
          <li>Laboratory fertilization with sperm</li>
          <li>Embryo growth and monitoring for 3–5 days</li>
          <li>Transfer of healthiest embryo into the uterus</li>
        </ul>

        <h3>Success Rate</h3>
        <p>
          IVF success depends on age, reproductive health, egg quality, sperm quality, embryo growth and body conditions. Our advanced lab offers high success rates.
        </p>
      </div>
    </div>

    <!-- Lower 2 blocks -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 28px; margin-top: 55px;">
      <div class="section-box">
        <h3 style="color:#4c1d95; font-size: 28px; font-weight:700; margin-bottom: 12px;">Who Should Consider IVF?</h3>
        <ul style="margin-left: 22px;">
          <li>Women with blocked or damaged fallopian tubes</li>
          <li>Low ovarian reserve or poor egg quality</li>
          <li>PCOS / hormonal imbalance</li>
          <li>Male infertility (low sperm count or motility)</li>
          <li>Unexplained infertility for more than a year</li>
          <li>Multiple failed IUI cycles</li>
        </ul>
      </div>

      <div class="section-box">
        <h3 style="color:#4c1d95; font-size: 28px; font-weight:700; margin-bottom: 12px;">Benefits of IVF</h3>
        <ul style="margin-left: 22px;">
          <li>High pregnancy success rate</li>
          <li>Safe and scientifically proven</li>
          <li>Suitable for both male and female infertility</li>
          <li>Option to preserve embryos for future use</li>
        </ul>
      </div>
    </div>

    <div style="text-align:center; margin-top: 60px;">
      <a href="book_appointment.php" class="book-btn">Book Consultation Now</a>
    </div>

  </div>
</section>

<?php

include 'footer.php';

?>


</body>
</html>
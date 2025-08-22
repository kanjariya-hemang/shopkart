<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - Shopkart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>

    .set-border{
      border: 1px solid #cce7d0;
      width: 100%;
      margin: auto;
    }
    
    .about-section {
  background-color: #ffffff;
  color: #333;
  font-family: 'Segoe UI', sans-serif;
}

.section-title3 {
  font-size: 22px;
  font-weight: 500;
  color: #555;
}

.section-title3 .highlight {
  font-weight: bold;
  color: #000;
}

.underline {
  width: 60px;
  height: 3px;
  background-color: #000;
  border: none;
  margin-top: 5px;
}

.why-choose-us .border:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}
.underline2 {
  width: 60px;
  height: 3px;
  background-color: #000;
  border: none;
  margin-top: 5px;
}

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white px-4 py-3">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand fw-bold fs-3" href="index.html">Shopkart<span class="text-pink">.</span></a>

    <!-- Toggle for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links and icons -->
    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item px-2">
          <a class="nav-link" href="index.php">HOME</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link" href="collection.php">COLLECTION</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link" href="about.php">ABOUT</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link" href="contact.php">CONTACT</a>
        </li>
      </ul>

      <!-- Icons -->
      <div class="d-flex gap-3 align-items-center">
        <i class="bi bi-search fs-5"></i>
        <i class="bi bi-person fs-5"></i>
        <div class="position-relative">
        <i class="bi bi-bag fs-5"></i>
        </div>
      </div>
    </div>
  </div>
</nav>
<div class="set-border"></div>

  <!-- About Us Section -->
  <section class="about-section py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h3 class="section-title2"><span style="color:gray;">ABOUT</span> <span style="font-weight: bold;">US ──</span></h3>
      </div>
      <div class="row align-items-center">
        <!-- Image -->
        <div class="col-md-5 mb-4 mb-md-0">
          <img src="shopkart-assets/frontend_assets/about_img.png" alt="About Forever" class="img-fluid shadow-sm">
        </div>

        <!-- Text Content -->
        <div class="col-md-6">
          <p>
            shopkart was born out of a passion for innovation and a desire to revolutionize the way people shop online. Our journey began with a simple idea: to provide a platform where customers can easily discover, explore, and purchase a wide range of products from the comfort of their homes.
          </p>
          <p>
            Since our inception, we've worked tirelessly to curate a diverse selection of high-quality products that cater to every taste and preference. From fashion and beauty to electronics and home essentials, we offer an extensive collection sourced from trusted brands and suppliers.
          </p>
          <p><strong>Our Mission</strong></p>
          <p>
            Our mission at Forever is to empower customers with choice, convenience, and confidence. We're dedicated to providing a seamless shopping experience that exceeds expectations, from browsing and ordering to delivery and beyond.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US Section -->
<section class="why-choose-us py-5">
  <div class="container">
    <!-- Section Title -->
    <div class="mb-4">
      <h4 class="section-title3">WHY <span class="highlight ms-2">CHOOSE US ──</span></h4>
    </div>

    <!-- Cards Row -->
    <div class="row">
      <!-- Card 1 -->
      <div class="col-md-4 mb-4">
        <div class="p-4 border h-100">
          <h6 class="fw-bold">Quality Assurance:</h6>
          <p class="text-muted">
            We meticulously select and vet each product to ensure it meets our stringent quality standards.
          </p>
        </div>
      </div>
      <!-- Card 2 -->
      <div class="col-md-4 mb-4">
        <div class="p-4 border h-100">
          <h6 class="fw-bold">Convenience:</h6>
          <p class="text-muted">
            With our user-friendly interface and hassle-free ordering process, shopping has never been easier.
          </p>
        </div>
      </div>
      <!-- Card 3 -->
      <div class="col-md-4 mb-4">
        <div class="p-4 border h-100">
          <h6 class="fw-bold">Exceptional Customer Service:</h6>
          <p class="text-muted">
            Our team of dedicated professionals is here to assist you the way, ensuring your satisfaction is our top priority.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
  <footer class="footer-section mt-5">
    <div class="container py-5">
      <div class="row">
        <!-- Logo and Description -->
        <div class="col-md-6 col-lg-6 mb-4">
          <h2 class="logo-text">Shopkart<span class="dot">.</span></h2>
          <p class="text-muted">
            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s...
          </p>
        </div>

        <!-- Company Links -->
        <div class="col-md-3 col-lg-3 mb-4">
          <h5 class="fw-bold">COMPANY</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-muted text-decoration-none">Home</a></li>
            <li><a href="about.html" class="text-muted text-decoration-none">About us</a></li>
            <li><a href="#" class="text-muted text-decoration-none">Delivery</a></li>
            <li><a href="#" class="text-muted text-decoration-none">Privacy policy</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-md-3 col-lg-3 mb-4">
          <h5 class="fw-bold">GET IN TOUCH</h5>
          <ul class="list-unstyled text-muted">
            <li>+1-000-000-0000</li>
            <li>shopkart@gmail.com</li>
            <li>Cash on Delivery</li>
          </ul>
        </div>
      </div>

      <hr>

      <!-- Footer Bottom -->
      <div class="text-center text-muted">
        Copyright 2025© - All Right Reserved.
      </div>
    </div>
  </footer>
</body>
</html>

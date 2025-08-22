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

    .contact-section {
      max-width: 1000px;
      margin: 50px auto;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 40px;
    }

    .contact-section h2 {
      text-align: center;
      font-size: 22px;
      margin-bottom: 30px;
      font-weight: 500;
    }

    .contact-section h2 span {
      font-weight: bold;
      color: #000;
    }

    .contact-section .image-box {
      flex: 1;
    }

    .contact-section .image-box img {
      width: 100%;
      border-radius: 5px;
      box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
    }

    .contact-info {
      flex: 1;
    }

    .contact-info h3 {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #333;
    }

    .contact-info p {
      font-size: 15px;
      color: #555;
      margin-bottom: 10px;
      line-height: 1.6;
    }

    .contact-info a {
      color: #333;
      text-decoration: none;
    }

    .contact-info a:hover {
      text-decoration: underline;
    }

    .btn {
      margin-top: 20px;
      padding: 10px 20px;
      font-size: 14px;
      background: #fff;
      border: 1px solid #000;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn:hover {
      background: #000;
      color: #fff;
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

<!---------Conatact section ----------->
    <h2 style="text-align:center; margin-top:20px; font-size:23px; letter-spacing: 1px;"><span style="color:gray;">CONTACT </span><span>US ──</span></h2>
    <div class="contact-section">
    <!-- Left Image -->
    <div class="image-box">
      <img src="shopkart-assets\frontend_assets\contact_img.png" alt="Contact Image">
    </div>

    <!-- Right Info -->
    <div class="contact-info">
      <h3>Our Store</h3>
      <p>54709 Willms Station<br>
         Suite 350, Washington, USA</p>
      <p>Tel: (415) 555-0132<br>
         Email: <a href="mailto:admin@forever.com">shopkart@gmail.com</a></p>

      <h3>Careers at Forever</h3>
      <p>Learn more about our teams and job openings.</p>

      <button class="btn" onclick="exploreJobs()">Explore Jobs</button>
    </div>
  </div>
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
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hero Section</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .hero-section {
      margin: 40px auto;
      border: 1px solid #ddd;
      max-width: 1200px;
    }
    .hero-text {
      padding: 70px;
    }
    .hero-text h5 {
      font-size: 14px;
      font-weight: 500;
      letter-spacing: 1px;
      color: #333;
      display: flex;
      align-items: center;
    }
    .hero-text h5::before {
      content: "";
      display: inline-block;
      width: 30px;
      height: 1px;
      background: black;
      margin-right: 10px;
    }
    .hero-text h1 {
      font-size: 48px;
      font-weight: 600;
      margin: 15px 0;
    }
    .hero-text a {
      text-decoration: none;
      font-weight: 600;
      color: #000;
      border-bottom: 1px solid #000;
      padding-bottom: 2px;
    }
    .hero-img {
      background-color: #ffdce1;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .hero-img img {
      max-width: 100%;
      height: auto;
    }
    /*-------------product style----------*/
    .collections {
      max-width: 1200px;
      margin: 50px auto;
      text-align: center;
      padding: 20px;
    }

    .collections h2 {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 10px;
      letter-spacing: 1px;
    }

    .collections h2 span {
      color: #000;
    }

    .collections p {
      font-size: 14px;
      color: #555;
      margin-bottom: 30px;
    }

    .product-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      justify-content: center;
      align-items: start;
    }

    .product {
      text-align: center;
    }

    .product img {
      width: 100%;
      border-radius: 4px;
      box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      cursor: pointer;
    }

    .product img:hover {
      transform: scale(1.05);
    }

    .product p {
      font-size: 14px;
      margin: 10px 0 5px ;
      color: #333;
      text-align: start;
      padding: 10px 0


    }
    .product .price {
      font-weight: bold;
      font-size: 14px;
      margin-top:10px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white px-4 py-3">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand fw-bold fs-3" href="index.php">Shopkart<span class="text-pink">.</span></a>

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
  <!-- Hero Section -->
  <div class="container hero-section">
    <div class="row g-0">
      <!-- Left Text -->
      <div class="col-md-6 hero-text d-flex flex-column justify-content-center">
        <h5>OUR BESTSELLERS</h5>
        <h1>Latest Arrivals</h1>
        <a href="collection.php">SHOP NOW</a>
      </div>
      <!-- Right Image -->
      <div class="col-md-6 hero-img">
        <img src="shopkart-assets\frontend_assets\hero_img.png" alt="Model Image">
      </div>
    </div>
  </div>

<!------------------product section 1------------------->
<div class="collections">
    <h2><span style="color:gray;">LATEST</span> <span>COLLECTIONS</span> ──</h2>
    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the.</p>

    <div class="product-container">
      <!-- Product 1 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img47.png" alt="Kid Tapered Slim Fit Trouser">
        <p>Kid Tapered Slim Fit Trouser</p>
        <p class="price">$38</p>
      </div>
      <!-- Product 2 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img8.png" alt="Men Round Neck Pure Cotton T-shirt">
        <p>Men Round Neck Pure Cotton T-shirt</p>
        <p class="price">$64</p>
      </div>
      <!-- Product 3 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img14.png" alt="Boy Round Neck Pure Cotton T-shirt">
        <p>Boy Round Neck Pure Cotton T-shirt</p>
        <p class="price">$60</p>
      </div>
      <!-- Product 4 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img35.png" alt="Women Zip-Front Relaxed Fit Jacket">
        <p>Women Zip-Front Relaxed Fit Jacket</p>
        <p class="price">$74</p>
      </div>
      <!-- Product 5 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img15.png" alt="Men Tapered Fit Flat-Front Trousers">
        <p>Men Tapered Fit Flat-Front Trousers</p>
        <p class="price">$58</p>
      </div>
      <!-- Product 6 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img30.png" alt="Girls Round Neck Cotton Top">
        <p>Girls Round Neck Cotton Top</p>
        <p class="price">$56</p>
      </div>
      <!-- Product 7 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img51.png" alt="Women Zip-Front Relaxed Fit Jacket">
        <p>Women Zip-Front Relaxed Fit Jacket</p>
        <p class="price">$68</p>
      </div>
      <!-- Product 8 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img50.png" alt="Kid Tapered Slim Fit Trouser">
        <p>Kid Tapered Slim Fit Trouser</p>
        <p class="price">$40</p>
      </div>
      <!-- Product 9 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img39.png" alt="Men Printed Plain Cotton Shirt">
        <p>Men Printed Plain Cotton Shirt</p>
        <p class="price">$52</p>
      </div>
      <!-- Product 10 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img36.png" alt="Women Zip-Front Relaxed Fit Jacket">
        <p>Women Zip-Front Relaxed Fit Jacket</p>
        <p class="price">$78</p>
      </div>
    </div>
  </div>
  <!---------------product section 2------------>
  <!------------------product section 1------------------->
<div class="collections">
    <h2><span style="color:gray;">BEST</span> <span>SELLERS</span> ──</h2>
    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the.</p>

    <div class="product-container">
      <!-- Product 1 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img23.png" alt="Boy Round Neck Pure Cotton T-shirt">
        <p>Boy Round Neck Pure Cotton T-shirt</p>
        <p class="price">$26</p>
      </div>
      <!-- Product 2 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img46.png" alt="Men Slim Fit Relaxed Denim Jacket">
        <p>Men Slim Fit Relaxed Denim Jacket</p>
        <p class="price">$72</p>
      </div>
      <!-- Product 3 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img52.png" alt="Men Slim Fit Relaxed Denim Jacket">
        <p>Men Slim Fit Relaxed Denim Jacket</p>
        <p class="price">$84</p>
      </div>
      <!-- Product 4 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img44.png" alt="Women Zip-Front Relaxed Fit Jacket">
        <p>Women Zip-Front Relaxed Fit Jacket</p>
        <p class="price">$78</p>
      </div>
      <!-- Product 5 -->
      <div class="product">
        <img src="shopkart-assets\frontend_assets\p_img45.png" alt="Men Slim Fit Relaxed Denim Jacket">
        <p>Men Slim Fit Relaxed Denim Jacket</p>
        <p class="price">$86</p>
      </div>
  </div>
</div>
  <!----------------footer---------------->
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

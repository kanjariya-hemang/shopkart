<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopkart Navbar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .set-border{
      border: 1px solid #cce7d0;
      width: 100%;
      margin: auto;
    }
    /* Layout */
    .container {
      display: flex;
      padding: 20px 40px;
      gap: 30px;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
    }

    .filter-heading {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 15px;
      letter-spacing: 1px;
    }

    .filter-group {
      border: 1px solid #ccc;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
      margin-top: 28px;
    }

    .filter-group h4 {
      margin-bottom: 10px;
      font-size: 14px;
      text-transform: uppercase;
    }

    .filter-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 8px;
      cursor: pointer;
    }

    /* Main Content */
    .main {
      flex: 1;
    }

    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .main-header h3{
      font-size: 22px;
      font-weight: 500;
      letter-spacing: 2px;
      color: #555;
      margin-left:5px ;
    }

    select {
      padding: 5px 10px;
      font-size: 14px;
    }

    /* Products Grid */
    .products{
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 25px;
    }

    .product-card {
      text-align: center;
    }

    .product-card img {
      width: 100%;
      height: auto;
      border-radius: 5px;
      border: 1px solid #eee;
    }

    .product-card h4 {
      font-size: 14px;
      margin: 10px 0 5px ;
    }

    .product-card p {
      font-weight: bold;
    }
    .product-card .des{
      text-align: start;
      padding: 10px 0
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

<!-- Page Content -->
  <div class="container">
    <!-- Sidebar Filters -->
    <div class="sidebar">
      <div class="filter-heading">FILTERS</div>

      <div class="filter-group">
        <h4>CATEGORIES</h4>
        <label><input type="checkbox" class="filter" value="Men"> Men</label>
        <label><input type="checkbox" class="filter" value="Women"> Women</label>
        <label><input type="checkbox" class="filter" value="Kids"> Kids</label>
      </div>

      <div class="filter-group">
        <h4>TYPE</h4>
        <label><input type="checkbox" class="filter" value="Topwear"> Topwear</label>
        <label><input type="checkbox" class="filter" value="Bottomwear"> Bottomwear</label>
        <label><input type="checkbox" class="filter" value="Winterwear"> Winterwear</label>
      </div>
    </div>

    <!-- Main Products Section -->
    <div class="main">
      <div class="main-header">
        <h3 class="section-title2"><span style="color:gray;">ALL</span> <span style="font-weight: bold;">COLLECTIONS</span>
        <span class="ms-2">──</span></h3>
        <select id="sort">
          <option>Sort by: Relevant</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
        </select>
      </div>

      <div class="products" id="productList">
        <!-- Product 1 -->
        <div class="product-card" data-category="Kids" data-type="Bottomwear" data-price="38">
          <img src="shopkart-assets\frontend_assets\p_img47.png" alt="Kids Trouser">
          <div class="des">
            <h4>Kid Tapered Slim Fit Trouser</h4>
            <p>$38</p>
          </div>
        </div>

        <!-- Product 2 -->
        <div class="product-card" data-category="Men" data-type="Topwear" data-price="64">
          <img src="shopkart-assets\frontend_assets\p_img32.png" alt="Men T-shirt">
          <div class="des">
            <h4>Men Round Neck Pure Cotton T-shirt</h4>
            <p>$64</p>
          </div>
        </div>

        <!-- Product 3 -->
        <div class="product-card" data-category="Kids" data-type="Topwear" data-price="60">
          <img src="shopkart-assets\frontend_assets\p_img38.png" alt="Boy T-shirt">
          <div class="des">
            <h4>Boy Round Neck Pure Cotton T-shirt</h4>
            <p>$60</p>
          </div>
        </div>

        <!-- Product 4 -->
        <div class="product-card" data-category="Women" data-type="Winterwear" data-price="74">
          <img src="shopkart-assets\frontend_assets\p_img35.png" alt="Women Jacket">
          <div class="des">
            <h4>Women Zip-Front Relaxed Fit Jacket</h4>
            <p>$74</p>
          </div>
        </div>
        <!-- Product 5 -->
        <div class="product-card" data-category="Men" data-type="Bottomwear" data-price="58">
          <img src="shopkart-assets\frontend_assets\p_img15.png" alt="">
          <div class="des">
            <h4>Men Tapered Fit Flat-Front Trousers</h4>
            <p>$58</p>
          </div>
        </div>
        <!-- Product 6 -->
        <div class="product-card" data-category="Kids" data-type="Topwear" data-price="56">
          <img src="shopkart-assets\frontend_assets\p_img6.png" alt="">
          <div class="des">
            <h4>Girls Round Neck Cotton Top</h4>
            <p>$56</p>
          </div>
        </div>
        <!-- Product 7-->
        <div class="product-card" data-category="Women" data-type="Topwear" data-price="78">
          <img src="shopkart-assets\frontend_assets\p_img36.png" alt="">
          <div class="des">
            <h4>Women Zip-Front Relaxed Fit Jacket</h4>
            <p>$78</p>
          </div>
        </div>
      <!-- Product 8 -->
        <div class="product-card" data-category="Men" data-type="Winterwear" data-price="79">
          <img src="shopkart-assets\frontend_assets\p_img28.png" alt="">
          <div class="des">
            <h4>Men Slim Fit Relaxed Denim Jacket</h4>
            <p>$79</p>
          </div>
        </div>
      <!-- Product 9 -->
        <div class="product-card" data-category="Kids" data-type="Topwear" data-price="40">
          <img src="shopkart-assets\frontend_assets\p_img16.png" alt="">
          <div class="des">
            <h4>Girls Round Neck Cotton Top</h4>
            <p>$40</p>
          </div>
        </div>
      <!-- Product 10-->
        <div class="product-card" data-category="Men" data-type="Bottomwear" data-price="63">
          <img src="shopkart-assets\frontend_assets\p_img17.png" alt="">
          <div class="des">
            <h4>Men Tapered Fit Flat-Front Trousers</h4>
            <p>$63</p>
          </div>
        </div>
      <!-- Product 11 -->
        <div class="product-card" data-category="Women" data-type="Winterwear" data-price="78">
          <img src="shopkart-assets\frontend_assets\p_img44.png" alt="">
          <div class="des">
            <h4>Women Zip-Front Relaxed Fit Jacket</h4>
            <p>$78</p>
          </div>
        </div>
      <!-- Product 12 -->
        <div class="product-card" data-category="Kids" data-type="Topwear" data-price="26">
          <img src="shopkart-assets\frontend_assets\p_img23.png" alt="">
          <div class="des">
            <h4>Boy Round Neck Pure Cotton T-shirt</h4>
            <p>$26</p>
          </div>
        </div>

      </div>
    </div>
  </div>

   <script>
    const filters = document.querySelectorAll('.filter');
    const products = document.querySelectorAll('.product-card');
    const sortSelect = document.getElementById('sort');

    // Filter Functionality
    filters.forEach(filter => {
      filter.addEventListener('change', () => {
        let selectedFilters = Array.from(filters).filter(f => f.checked).map(f => f.value);

        products.forEach(product => {
          let category = product.getAttribute('data-category');
          let type = product.getAttribute('data-type');

          if (selectedFilters.length === 0 ||
              selectedFilters.includes(category) ||
              selectedFilters.includes(type)) {
            product.style.display = "block";
          } else {
            product.style.display = "none";
          }
        });
      });
    });

    // Sorting
    sortSelect.addEventListener('change', () => {
      let productList = document.getElementById('productList');
      let productArray = Array.from(products);

      if (sortSelect.value === "Price: Low to High") {
        productArray.sort((a, b) => a.dataset.price - b.dataset.price);
      } else if (sortSelect.value === "Price: High to Low") {
        productArray.sort((a, b) => b.dataset.price - a.dataset.price);
      }

      productArray.forEach(product => productList.appendChild(product));
    });
  </script>
</body>
</html>

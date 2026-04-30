 <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VANNAM</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>

<body>
  <nav class="navbar navbar-expand-lg fixed-top px-5 fs-5 " id="navbar">
    <div class="container-fluid">
      <img src="images/nobg.png" alt="Logo" width="80px" height="80px">
      <a class="navbar-brand text-white" href="#">CLARA</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navEnd">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navEnd">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active text-white" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="product.php">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="contact.php">Contact Us</a>
          </li>
         <input type="text" id="searchbar" class="serach1" placeholder=" Search products..." onkeyup="searchContent()">

        </ul>
      </div>
    </div>
  </nav>
  <section>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide position-relative" >
          <img src="images/slider1.png" alt="">
        </div>
        <div class="swiper-slide position-relative" >
          <img src="images/slide4.png" alt="">
        </div>
        <div class="swiper-slide position-relative" >
          <img src="images/slide3 (2).png" alt="">
        </div>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
  </section>

    <section class="services-section py-5" id="product">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Premium Collection</span>
                <h1 class="section-title">Our Services</h1>
                <p class="section-subtitle">
                    Explore stylish furniture and home essentials designed for comfort, beauty, and everyday living.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-xl-3" id="1">
                    <div class="service-card" >
                        <img src="images/product/pro1.jpg" alt="Sculptural Bookshelf">
                        <div class="service-content">
                            <h5>Sculptural Bookshelf</h5>
                            <p>A wooden bookshelf with artistic curves, perfect for elegant storage and display.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="2">
                    <div class="service-card">
                        <img src="images/product/pro2.jpg" alt="Ergonomic Office Chair">
                        <div class="service-content">
                            <h5>Ergonomic Office Chair</h5>
                            <p>A cushioned swivel chair with armrests and wheels for comfortable working hours.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="3">
                    <div class="service-card">
                        <img src="images/product/pro3.jpg" alt="Modern Upholstered Bed">
                        <div class="service-content">
                            <h5>Modern Upholstered Bed</h5>
                            <p>A sleek padded bed frame that brings comfort and style to your bedroom.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="4">
                    <div class="service-card">
                        <img src="images/product/pro4.jpg" alt="Side-by-Side Refrigerator">
                        <div class="service-content">
                            <h5>Side-by-Side Refrigerator</h5>
                            <p>A modern refrigerator with spacious storage and efficient cooling performance.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="5">
                    <div class="service-card">
                        <img src="images/product/pro5.jpg" alt="Modern Upholstered Sofa">
                        <div class="service-content">
                            <h5>Modern Upholstered Sofa</h5>
                            <p>A soft, stylish sofa designed to make your living room feel warm and inviting.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="6">
                    <div class="service-card">
                        <img src="images/product/pro6.jpg" alt="Accent Chair">
                        <div class="service-content">
                            <h5>Accent Chair</h5>
                            <p>A statement chair that adds elegance, comfort, and personality to any corner.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="7">
                    <div class="service-card">
                        <img src="images/product/pro7.jpg" alt="Sculptural Floor Lamp">
                        <div class="service-content">
                            <h5>Sculptural Floor Lamp</h5>
                            <p>A decorative floor lamp that blends modern lighting with artistic design.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="8">
                    <div class="service-card">
                        <img src="images/product/pro8.jpg" alt="Dining Table Set">
                        <div class="service-content">
                            <h5>Dining Table Set</h5>
                            <p>A durable and stylish dining set made for family meals and special gatherings.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="9">
                    <div class="service-card">
                        <img src="images/product/pro9.jpg" alt="Upholstered Dining Chairs">
                        <div class="service-content">
                            <h5>Upholstered Dining Chairs</h5>
                            <p>Comfortable dining chairs with soft padding and a polished modern look.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="10">
                    <div class="service-card">
                        <img src="images/product/pro10.jpg" alt="Hanging Egg Chair">
                        <div class="service-content">
                            <h5>Hanging Egg Chair</h5>
                            <p>A cozy hanging chair that creates a relaxing lounge space indoors or outdoors.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="11">
                    <div class="service-card">
                        <img src="images/product/pro11.jpg" alt="Storage Cabinet">
                        <div class="service-content">
                            <h5>Storage Cabinet</h5>
                            <p>A practical cabinet that keeps your essentials organized while enhancing your decor.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3" id="12">
                    <div class="service-card">
                        <img src="images/product/pro12.jpg" alt="Luxury Sofa">
                        <div class="service-content">
                            <h5>Luxury Sofa</h5>
                            <p>A comfortable sofa with a refined finish, ideal for modern living spaces.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <?php include('footer.php')?>

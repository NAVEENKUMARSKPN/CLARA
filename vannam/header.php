<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CLARA</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
   <link rel="icon" type="image/png" href="images/image.png ">
</head>
<body>
  <nav class="navbar navbar-expand-lg fixed-top px-3 px-lg-5 fs-5">
    <div class="container-fluid">
      <div class="d-flex align-items-center">
        <img src="images/image.png" alt="Logo" width="80px" height="80px" style="color: lightblue;">
        <a class="navbar-brand text-white ms-2 mb-0 fs-4" href="#">CLARA</a>
      </div>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navEnd">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navEnd">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link text-white py-2" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white py-2" href="product.php">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white py-2" href="contact.php">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <section>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide position-relative">
          <img src="images/slider1.png" alt="">
        </div>
        <div class="swiper-slide position-relative">
          <img src="images/slide4.png" alt="">
        </div>
        <div class="swiper-slide position-relative">
          <img src="images/slide3 (2).png" alt="">
        </div>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
  </section>
<?php

require 'functions.php';

$matcha = getALLMatcha();

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Greeny Cup</title>
    <link rel="stylesheet" href="style.css">
    <!-- aos -->
     <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
     <!-- aos end -->
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- end awesome -->
<!-- bootatrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- bootatrap end -->
</head>
  <body>

   <!-- navbar -->
                <nav class="navbar navbar-expand-lg bg-success-subtle sticky-lg-top">
            <div class="container">
                <a class="navbar-brand text-success fw-bold" href="#Home">Greeny Cup</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="#Home">Home</a>
                    <a class="nav-link" href="#produk">produk</a>
                    <a class="nav-link" href="#about us">about us</a>
                    <a class="btn btn-success ms-lg-3"href="login.php">login</a>
                
                
                </div>
            </div>
            </nav>
    <!-- end navbar -->
     <!-- carousel -->
            <div id="carouselExampleCaptions Home" class="carousel slide mt-5 mb-5" data-aos="zoom-in">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
            <img src="img/ice-cream-matcha-di-jakarta-04.webp" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>First slide label</h5>
                <p>Some representative placeholder content for the first slide.</p>
            </div>
            </div>
            <div class="carousel-item">
            <img src="img/matcha-latte-1.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>Second slide label</h5>
                <p>Some representative placeholder content for the second slide.</p>
            </div>
            </div>
            <div class="carousel-item">
            <img src="img/vegan-matcha-ice-cream-7.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>Third slide label</h5>
                <p>Some representative placeholder content for the third slide.</p>
            </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        </div>
      <!-- end carausel -->
       <!-- produk -->
            <div class="container text-center"id="produk">
                <h1 class="text-success">Produk Kami</h1>
                <div class="row">
                    <?php foreach($matcha as $m) : ?>
                     <div class="col mt-5"data-aos="fade-up">
                        <div class="card border-2 border-success-subtle" style="width: 18rem;">
                     <img src="img/products/<?php echo $m["gambar"];?>" class="card-img-top" alt="..." height="300"> 
                <div class="card-body">
                <h5 class="card-title"><?php echo $m["nama"]; ?></h5>
                <p>Rp.<?php echo $m["harga"];?></p>
                <a href="#" class="btn btn-success">Beli</a>
             </div>
                </div>
                    </div>
                    <?php endforeach; ?>
                         </div>
                         </div>
        <!-- end produk -->
         <!-- about -->
          <div class="container mt-5" id="about us" data-aos="fade-up"
     data-aos-duration="3000">
            <div class="card ">
                <div class="card-header text-center bg-success-subtle">
                    <h3>About us</h3>
                    </div>
                <div class="card-body">
                    <div class="row">
                    <div class="col-12 col-lg-6"data-aos="fade-right" data-aos-delay="500">
                    <img src="img/vegan-matcha-ice-cream-7.jpg" alt="" width="500" height="600">
                    </div>
                    <div class="col-12 col-lg-6"data-aos="fade-left"data-aos-delay="700">
                        <h2 class="text-success fw-bold">Greeny cup</h2>
                <div class="mt-3">
                    <p>GreenyCup adalah toko minuman modern yang berfokus menghadirkan berbagai kreasi minuman berbahan dasar matcha dengan kualitas terbaik. Berdiri sejak 2025, GreenyCup hadir untuk memberikan pengalaman rasa yang lebih segar, sehat, dan penuh energi bagi para pecinta matcha.</p>
                    <p>Di GreenyCup, kami percaya bahwa minuman bukan hanya sekadar pelepas dahaga, tetapi juga sebuah seni yang menggabungkan cita rasa, kesehatan, dan inovasi. Oleh karena itu, kami selalu berusaha untuk menciptakan varian minuman matcha yang
                    <p>Di GreenyCup, kami berkomitmen untuk:</p>
                    <p>Menghadirkan menu matcha premium dengan rasa autentik.
                    Memberikan pelayanan yang ramah dan cepat.
                    Menjadi tempat favorit untuk bersantai, bekerja, atau sekadar menikmati minuman hijau favorit Anda.
                    Dengan semangat inovasi, kami terus mengembangkan variasi menu baru yang unik dan mengikuti tren minuman terkini tanpa meninggalkan cita rasa khas matcha.</p>
                
                </div>
                <div class="contact mt-4">
                    <h4>Contact us</h4>
                    <a href="" class="btn btn-success"><i class="fa-brands fa-whatsapp"></i> whatsapp</a>
                </div>
                <div class="Alamat mt-4">
                <h4>Alamat</h4>
                <p>kota binjai,jln.pemerintah daerah setempat,blok17.no.763,pos,666</p>
                </div>
                    </div>
                </div>
                </div>
                </div>
            </div>
         </div>
          <!-- end about -->
        
         <!-- footer -->
          <div class="card mt-5">
            <div class="card-header bg-success text-light">
                copyright @2025 Greeny Cup 
            </div>
            <div class="card-body bg-success-subtle">
                <figure>
                <blockquote class="blockquote">
                    <p>copyright&copy;2025 Rpl-1</p>
                </blockquote>
                <figcaption class="blockquote-footer">
                    Develop by : <cite title="Source Title">windi</cite>
                </figcaption>
                </figure>
            </div>
            </div>
             <!-- end footer -->
              <!-- aos js -->
               <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
               <script>
                    AOS.init();
                 </script>
               <!-- aos js end -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
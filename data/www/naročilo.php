<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mizar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-sm custom-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
        <img src="images/logo.png" alt="Mizarstvo Logo" style="height: 50px;">
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
        <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="mynavbar">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
            <a class="nav-link" href="index.php">DOMOV</a>
            </li>
            <li class="nav-separator">|</li>
            <li class="nav-item">
            <a class="nav-link" href="storitve.php">STORITVE</a>
            </li>
            <li class="nav-separator">|</li>
            <li class="nav-item">
            <a class="nav-link" href="galerija.php">GALERIJA</a>
            </li>
            <li class="nav-separator">|</li>
            <li class="nav-item">
            <a class="nav-link" href="kontakt.php">KONTAKT</a>
            </li>
            <li class="nav-separator">|</li>
            <li class="nav-item">
            <a class="nav-link" href="naročilo.php">NAROČILO</a>
            </li>
        </ul>
        </div>
    </div>
    </nav>
    <main class="container my-5">
        <h1 class="text-center mb-5 display-4 fw-normal text-uppercase">Naročilo</h1>

        <div class="row align-items-start g-5">
            <div class="col-md-6">
                <form action="poslji_narocilo.php" method="POST">
                    <div class="mb-3 d-flex align-items-center custom-input-group">
                        <label class="form-label me-2 mb-0">Ime:</label>
                        <input type="text" name="ime" class="form-control custom-input">
                    </div>
                    <div class="mb-3 d-flex align-items-center custom-input-group">
                        <label class="form-label me-2 mb-0">Priimek:</label>
                        <input type="text" name="priimek" class="form-control custom-input">
                    </div>
                    <div class="mb-3 d-flex align-items-center custom-input-group">
                        <label class="form-label me-2 mb-0">Email:</label>
                        <input type="email" name="email" class="form-control custom-input">
                    </div>
                    <div class="mb-3 d-flex align-items-center custom-input-group">
                        <label class="form-label me-2 mb-0">Telefon:</label>
                        <input type="tel" name="telefon" class="form-control custom-input">
                    </div>
                    <div class="mb-3 d-flex align-items-center custom-input-group">
                        <label class="form-label me-2 mb-0">Izdelek:</label>
                        <input type="text" name="izdelek" class="form-control custom-input">
                    </div>
                    <div class="mb-3 d-flex align-items-center custom-input-group">
                        <label class="form-label me-2 mb-0">Dimenzije:</label>
                        <input type="text" name="dimenzije" class="form-control custom-input">
                    </div>
                    <div class="mb-4 d-flex align-items-start custom-input-group p-3 rounded-4" style="background-color: #ede0d0;">
                        <label class="form-label me-2 mb-0 mt-1">Opis:</label>
                        <textarea name="opis" class="form-control border-0 bg-transparent" rows="4" style="box-shadow: none;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-black w-100 rounded-pill py-2 text-uppercase fw-bold">Oddaj naročilo</button>
                </form>
            </div>

            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="images/kuhinja1.png" alt="Kuhinja" class="img-fluid rounded-3 shadow-sm order-gallery-img">
                    </div>
                    <div class="col-6">
                        <img src="images/omara6.jpg" alt="Omara" class="img-fluid rounded-3 shadow-sm order-gallery-img">
                    </div>
                    
                    <div class="col-6">
                        <img src="images/miza1.jpg" alt="Miza" class="img-fluid rounded-3 shadow-sm order-gallery-img">
                    </div>
                    <div class="col-6">
                        <img src="images/kuhinja3.png" alt="Kuhinja 2" class="img-fluid rounded-3 shadow-sm order-gallery-img">
                    </div>

                    <div class="col-6">
                        <img src="images/omara4.jpg" alt="Omara 2" class="img-fluid rounded-3 shadow-sm order-gallery-img">
                    </div>
                    <div class="col-6">
                        <div class="more-photos-box rounded-3 d-flex align-items-center justify-content-center">
                            <a href="galerija.php" class="text-dark text-decoration-none fw-bold">+ VEČ SLIK</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="custom-footer py-5">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-md-4 mb-4 mb-md-0 d-flex flex-column align-items-center align-items-md-start">
                    <div class="d-flex align-items-center mb-3">
                        <img src="images/lokacija.png" alt="Lokacija" class="footer-icon me-3">
                        <p class="m-0">Gozdna ulica 12<br>2310 Slovenska Bistrica</p>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <img src="images/gmail.png" alt="Email" class="footer-icon me-3">
                        <p class="m-0">info@mizar.si</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="images/telefon.png" alt="Telefon" class="footer-icon me-3">
                        <p class="m-0">041 722 315 (Andrej)<br>070 615 228 (Nina)</p>
                    </div>
                </div>

                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <div class="social-icons d-flex justify-content-center gap-3">
                        <a href="#"><img src="images/fb2.png" alt="Facebook"></a>
                        <a href="#"><img src="images/tt2.png" alt="TikTok"></a>
                        <a href="#"><img src="images/yt2.png" alt="YouTube"></a>
                        <a href="#"><img src="images/ig3.png" alt="Instagram"></a>
                    </div>
                </div>

                <div class="col-md-4 text-center text-md-end">
                    <ul class="list-unstyled footer-nav d-inline-block text-center text-md-end">
                        <li><a href="index.php">DOMOV</a></li>
                        <li><a href="storitve.php">STORITVE</a></li>
                        <li><a href="galerija.php">GALERIJA</a></li>
                        <li><a href="kontakt.php">KONTAKT</a></li>
                        <li><a href="naročilo.php">NAROČILO</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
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
        <h1 class="text-center mb-5 display-4 fw-normal text-uppercase">Galerija</h1>

        <div class="gallery-category text-center mb-4">
            <span class="text-uppercase fw-medium">Kuhinje</span>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <img src="images/kuhinja1.png" alt="Kuhinja 1" class="img-fluid gallery-img">
            </div>
            <div class="col-md-4">
                <img src="images/kuhinja3.png" alt="Kuhinja 2" class="img-fluid gallery-img">
            </div>
            <div class="col-md-4">
                <img src="images/kuhinja4.png" alt="Kuhinja 3" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="gallery-category text-center mb-4">
            <span class="text-uppercase fw-medium">Omare</span>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <img src="images/omara4.jpg" alt="Omara 1" class="img-fluid gallery-img">
            </div>
            <div class="col-md-4">
                <img src="images/omara5.jpg" alt="Omara 2" class="img-fluid gallery-img">
            </div>
            <div class="col-md-4">
                <img src="images/omara6.jpg" alt="Omara 3" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="gallery-category text-center mb-4">
            <span class="text-uppercase fw-medium">Mize</span>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <img src="images/miza1.jpg" alt="Miza 1" class="img-fluid gallery-img">
            </div>
            <div class="col-md-4">
                <img src="images/miza2.jpg" alt="Miza 2" class="img-fluid gallery-img">
            </div>
            <div class="col-md-4">
                <img src="images/miza3.jpg" alt="Miza 3" class="img-fluid gallery-img">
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
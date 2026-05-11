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
        <h1 class="text-center mb-5 display-4 fw-normal">STORITVE</h1>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card h-100 p-4 text-center d-flex flex-column align-items-center">
                    <h3 class="mb-4 text-uppercase">Pohištvo po meri</h3>
                    <div class="bg-white p-3 rounded-4 mb-4 flex-grow-1">
                        <p class="service-description">
                            Izdelujemo unikatno pohištvo po meri, prilagojeno vašim željam, prostoru in življenjskemu slogu. Vsak kos je skrbno načrtovan z mislijo na funkcionalnost, estetiko in trajnost. Uporabljamo kakovostne materiale in sodobne tehnike obdelave, kar zagotavlja dolgo življenjsko dobo in brezhiben videz.
                        </p>
                    </div>
                    <a href="naročilo.php" class="btn btn-black rounded-pill px-5 py-2">NAROČI ZDAJ</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card h-100 p-4 text-center d-flex flex-column align-items-center">
                    <h3 class="mb-4 text-uppercase">Obnova pohištva</h3>
                    <div class="bg-white p-3 rounded-4 mb-4 flex-grow-1">
                        <p class="service-description">
                            Staremu ali poškodovanemu pohištvu vdahnemo novo življenje. S strokovno obnovo ohranjamo značaj in vrednost vaših kosov, hkrati pa jih prilagodimo sodobnim standardom in vašim željam. Izvajamo brušenje, lakiranje, tapeciranje, menjavo okovja ter druge restavratorske posege.
                        </p>
                    </div>
                    <a href="naročilo.php" class="btn btn-black rounded-pill px-5 py-2">NAROČI ZDAJ</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card h-100 p-4 text-center d-flex flex-column align-items-center">
                    <h3 class="mb-4 text-uppercase text-wrap" style="max-width: 200px;">Notranje oblikovanje</h3>
                    <div class="bg-white p-3 rounded-4 mb-4 flex-grow-1">
                        <p class="service-description">
                            Nudimo celostno načrtovanje in oblikovanje notranjih prostorov, ki združujejo estetiko, funkcionalnost in udobje. Skupaj z vami ustvarimo harmoničen prostor, prilagojen vašim potrebam in okusu. Pripravimo idejne zasnove, izbiro materialov, barvne sheme ter postavitev pohištva.
                        </p>
                    </div>
                    <a href="naročilo.php" class="btn btn-black rounded-pill px-5 py-2">NAROČI ZDAJ</a>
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
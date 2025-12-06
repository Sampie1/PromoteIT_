<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/artiesten.css">
    <title>Artiesten</title>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light fixed-top"> <!--fixed-top(sticky boven) fixed-bottom(stinky beneden)-->
    <div class="container-xxl">
        <a href="../PHP/home.php" class="navbar-brand">
                <span class="fw-bold text-secondary">
                    <img class="logo" src="../media/IMGS/ohm-fest-logo.png">
                   <p class="pietjep titel pink-text titel-size">OHM</p>
                </span>
        </a>
        <!--toggle button for mobile nav-->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="flase" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!--navbar links-->
        <div class="collapse navbar-collapse justify-content-end align-center" id="main-nav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="../PHP/tijdschema.php" class="nav-link pink-text header-size navbar-hover">Tijdschema</a>
                </li>
                <li class="nav-item">
                    <a href="../PHP/snacks.php" class="nav-link pink-text header-size navbar-hover">Snacks</a>
                </li>
                <li class="nav-item">
                    <a href="../PHP/artiesten.php" class="nav-link pink-text header-size navbar-hover">Artiesten</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
<section id="artiesten" style="padding: 60px 0;">
    <div class="container-lg">
        <div class="row my-5 align-items-center justify-content-center g-5">
            <?php foreach ($artiesten as $artiest): ?>
                <div class="col-8 col-lg-4 fade-in scroll-up active">
                    <div class="card border-0">
                        <div class="card-body text-center py-4">
                            <img src="<?= $artiest->getImage() ?>">
                            <h4 class="card-title"><?= $artiest->getNaam() ?></h4>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>



</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tijdschema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/home.css">
</head>

<body>
<nav class="navbar navbar-expand-md navbar-light">
    <div class="container-xxl">
        <a href="../PHP/home.php" class="navbar-brand">
                <span class="fw-bold text-secondary">
                    <img class="logo" src="../media/IMGS/ohm-fest-logo.png">
                   <p class="titel pink-text titel-size">OHM</p>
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
<br><br>
<div class="parent">
    <div class="div1"><h1>Podium 1</h1><br><img class="podium1-img" src="../media/IMGS/podium1.jpg"></div>
    <div class="div2"><h4 class="tijdschema-informatie"> <?= $podiumData1; ?> </h4></div>
    <br>
    <br>
    <div class="div3"><h1>Podium 2</h1><br><img class="podium1-img" src="../media/IMGS/podium2.jpg"></div>
    <div class="div4"><h4 class="tijdschema-informatie"> <?= $podiumData2; ?> </h4></div>
    <br>
    <div class="div5"><h1>Podium 3</h1><br><img class="podium1-img" src="../media/IMGS/podium3.jpg"></div>
    <div class="div6"><h4 class="tijdschema-informatie"><?= $podiumData3; ?> </h4></div>
</div>


</body>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const elements = document.querySelectorAll(".tijdschema-informatie");

        elements.forEach(el => {
            const lines = el.innerHTML.split("<br>");
            const wrappedLines = lines.map(line => {
                return `<div class="tijdschema-regel">${line.trim()}</div>`;
            });
            el.innerHTML = wrappedLines.join("");
        });
    });
</script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</html>
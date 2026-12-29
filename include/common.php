<?php
// configurazione database
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASSWORD = "";
$DB_NAME = "ProgettoQuinta";

function connettiDB(){
    global $DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME;
    // errori gestiti con if
    mysqli_report(MYSQLI_REPORT_OFF);
    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
    return $db;
}

// cartella della pagina corrente (funziona anche senza / finale)
function cartellaPagina(){
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
}

function scriviNavBarAdmin(){
    $base = cartellaPagina();
    echo('<nav class="navbar navbar-expand-lg bg-body-tertiary mb-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="'.$base.'index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="'.$base.'proprietario.php?scelta=listaProprietari">Proprietari</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="'.$base.'citta.php?scelta=listaCitta">Citta</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="'.$base.'immobile.php?scelta=listaImmobileTipologia">Immobile e Tipologia</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>');
}

function scriviNavBarUtente(){
    $base = cartellaPagina();
    echo('<nav class="navbar navbar-expand-lg bg-body-tertiary mb-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="'.$base.'index.php">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="'.$base.'immobili.php?scelta=listaImmobili">Immobili</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="'.$base.'proprietari.php?scelta=listaProprietari">Proprietari</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>');
}

?>

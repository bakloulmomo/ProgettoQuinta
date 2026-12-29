<!doctype html>
<?php
    require(__DIR__ . "/../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Agente Immobiliare</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&family=Geist:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Pagina Admin</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarAdmin();?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO DASHBOARD
                - Riepilogo dei dati
            -->
            <?php
                $db = connettiDB();
            ?>
            <div class="row">
                <!--- mostra/gestisci Immobili e tipologie presenti -->
                <div class="col-md-3">
                    <div class="alert alert-success text-center" role="alert"><h3>Immobili</h3>
                    <?php
                        $sql = "SELECT COUNT(id) AS totale FROM Immobile";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>


                <!--- mostra/gestisci citta presenti -->
                <div class="col-md-3">
                    <div class="alert alert-success text-center" role="alert"><h3>Citta</h3>
                    <?php
                        $sql = "SELECT COUNT(ISTAT) AS totale FROM Citta";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>


                <!--- mostra/gestisci Tipi di Immobile -->
                <div class="col-md-3">
                    <div class="alert alert-success text-center" role="alert"><h3>Tipi Immobile</h3>
                    <?php
                        $sql = "SELECT COUNT(id) AS totale FROM Tipo_immobile";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>


                <!--- mostra/gestisci Proprietario -->
                <div class="col-md-3">
                    <div class="alert alert-success text-center" role="alert"><h3>Proprietari</h3>
                    <?php
                        $sql = "SELECT COUNT(CF) AS totale FROM Proprietario";
                        $rs = $db->query($sql);
                        $row = $rs->fetch_assoc();
                        echo('<h1><p class="text-center text-primary fw-bold">'.$row['totale'].'</p></h1>');
                    ?>
                    </div>
                </div>


            </div>
            <?php
                $db->close();
            ?>
            <!-- FINE DASHBOARD -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>

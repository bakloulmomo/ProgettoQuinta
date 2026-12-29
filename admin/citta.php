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
            <h1><p class="text-center">Agente Immobiliare</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarAdmin(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO BOTTONI GESTIONE TABELLA -->
            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="citta.php?scelta=listaCitta" role="button">Lista Città</a>
                <a class="btn btn-outline-primary" href="citta.php?scelta=formNuovaCitta" role="button">Nuova Città</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Città</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaCitta":{
                        $db = connettiDB();
                        $sql = "SELECT * FROM Citta";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Città presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ISTAT</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Provincia</th>
                                    <th scope="col">Regione</th>
                                    <th scope="col">Abitanti</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['ISTAT'].'</th>
                                        <td>'.$record['nome'].'</td>
                                        <td>'.$record['provincia'].'</td>
                                        <td>'.$record['regione'].'</td>
                                        <td>'.$record['numero_abitanti'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-lg" href="citta.php?scelta=formModificaCitta&ISTAT='.$record['ISTAT'].'"><i class="bi bi-pencil-square"></i></a>
                                            <a class="btn btn-outline-danger btn-lg" href="citta.php?scelta=cancellaCitta&ISTAT='.$record['ISTAT'].'"><i class="bi bi-trash2-fill"></i></a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessuna città presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovaCitta":{
                        ?>
                        <!-- form nuova città -->
                        <form action="citta.php" method="post">
                            <div class="row">   <!-- prima riga -->
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputISTAT" class="form-label">Codice ISTAT</label>
                                        <input type="text" class="form-control" id="inputISTAT" name="inputISTAT" placeholder="es. 017029" minlength="6" maxlength="6" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" placeholder="es. Brescia" maxlength="50" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- seconda riga -->
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputProvincia" class="form-label">Provincia</label>
                                        <input type="text" class="form-control" id="inputProvincia" name="inputProvincia" placeholder="es. BS" minlength="2" maxlength="2" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputRegione" class="form-label">Regione</label>
                                        <input type="text" class="form-control" id="inputRegione" name="inputRegione" placeholder="es. Lombardia" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputAbitanti" class="form-label">Numero abitanti</label>
                                        <input type="number" class="form-control" id="inputAbitanti" name="inputAbitanti" placeholder="es. 196000" min="0" max="4294967295" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- hidden e bottone -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciCitta">
                                    <button type="submit" class="btn btn-primary">Aggiungi la nuova Città</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "inserisciCitta":{
                        $istat = $_REQUEST['inputISTAT'];
                        $nome = $_REQUEST['inputNome'];
                        $provincia = $_REQUEST['inputProvincia'];
                        $regione = $_REQUEST['inputRegione'];
                        $abitanti = $_REQUEST['inputAbitanti'];
                        $db = connettiDB();

                        $sql = "INSERT INTO Citta(ISTAT, nome, provincia, regione, numero_abitanti) VALUES(?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssssi", $istat, $nome, $provincia, $regione, $abitanti);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuova città inserita correttamente</h3><h5>Verifica in Lista Città</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova città</h3><h5>Controlla che il codice ISTAT non sia già presente</h5></div>');
                        $db->close();
                        break;
                    }
                    case "formModificaCitta":{
                        $istat = $_REQUEST['ISTAT'];
                        $db = connettiDB();

                        // leggo la città da modificare
                        $sql = "SELECT * FROM Citta WHERE ISTAT=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $istat);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        ?>
                        <!-- form modifica città -->
                        <form action="citta.php" method="post">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome (ISTAT <?php echo($record['ISTAT']); ?>)</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" value="<?php echo($record['nome']); ?>" maxlength="50" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputProvincia" class="form-label">Provincia</label>
                                        <input type="text" class="form-control" id="inputProvincia" name="inputProvincia" value="<?php echo($record['provincia']); ?>" minlength="2" maxlength="2" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputRegione" class="form-label">Regione</label>
                                        <input type="text" class="form-control" id="inputRegione" name="inputRegione" value="<?php echo($record['regione']); ?>" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputAbitanti" class="form-label">Numero abitanti</label>
                                        <input type="number" class="form-control" id="inputAbitanti" name="inputAbitanti" value="<?php echo($record['numero_abitanti']); ?>" min="0" max="4294967295" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <!-- ISTAT non toccato -->
                                    <input type="hidden" name="inputISTAT" value="<?php echo($record['ISTAT']); ?>">
                                    <input type="hidden" name="scelta" value="modificaCitta">
                                    <button type="submit" class="btn btn-primary">Salva le modifiche</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "modificaCitta":{
                        $istat = $_REQUEST['inputISTAT'];
                        $nome = $_REQUEST['inputNome'];
                        $provincia = $_REQUEST['inputProvincia'];
                        $regione = $_REQUEST['inputRegione'];
                        $abitanti = $_REQUEST['inputAbitanti'];
                        $db = connettiDB();

                        $sql = "UPDATE Citta SET nome=?, provincia=?, regione=?, numero_abitanti=? WHERE ISTAT=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssis", $nome, $provincia, $regione, $abitanti, $istat);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Città modificata correttamente</h3><h5>Verifica in Lista Città</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica città</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaCitta":{
                        $istat = $_REQUEST['ISTAT'];
                        $db = connettiDB();

                        $sql = "DELETE FROM Citta WHERE ISTAT=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $istat);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Città cancellata</h3><h5>Verifica in Lista Città</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione città</h3><h5>La città ha delle vie collegate</h5></div>');
                        $db->close();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>

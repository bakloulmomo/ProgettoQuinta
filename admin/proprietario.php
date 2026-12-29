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
                <a class="btn btn-outline-primary" href="proprietario.php?scelta=listaProprietari" role="button">Lista Proprietari</a>
                <a class="btn btn-outline-primary" href="proprietario.php?scelta=formNuovoProprietario" role="button">Nuovo Proprietario</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Proprietari</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaProprietari":{
                        $db = connettiDB();
                        $sql = "SELECT * FROM Proprietario";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Proprietari presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">CF</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Cognome</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col">Email</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['CF'].'</th>
                                        <td>'.$record['nome'].'</td>
                                        <td>'.$record['cognome'].'</td>
                                        <td>'.$record['telefono'].'</td>
                                        <td>'.$record['email'].'</td>
                                        <td class="text-center">
                                            <a class="btn btn-outline-primary btn-lg" href="proprietario.php?scelta=formModificaProprietario&CF='.$record['CF'].'"><i class="bi bi-pencil-square"></i></a>
                                            <a class="btn btn-outline-danger btn-lg" href="proprietario.php?scelta=cancellaProprietario&CF='.$record['CF'].'"><i class="bi bi-trash2-fill"></i></a>
                                        </td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun proprietario presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovoProprietario":{
                        ?>
                        <!-- form nuovo proprietario -->
                        <form action="proprietario.php" method="post">
                            <div class="row">   <!-- prima riga -->
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCF" class="form-label">Codice Fiscale</label>
                                        <input type="text" class="form-control" id="inputCF" name="inputCF" placeholder="es. RSSMRA80A01H501U" minlength="16" maxlength="16" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCognome" class="form-label">Cognome</label>
                                        <input type="text" class="form-control" id="inputCognome" name="inputCognome" maxlength="30" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- seconda riga -->
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono" placeholder="es. 3331234567" maxlength="20" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail" placeholder="es. nome@email.it" maxlength="100">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- hidden e bottone -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciProprietario">
                                    <button type="submit" class="btn btn-primary">Aggiungi il nuovo Proprietario</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "inserisciProprietario":{
                        $cf = $_REQUEST['inputCF'];
                        $nome = $_REQUEST['inputNome'];
                        $cognome = $_REQUEST['inputCognome'];
                        $telefono = $_REQUEST['inputTelefono'];
                        $email = $_REQUEST['inputEmail'];
                        $db = connettiDB();

                        $sql = "INSERT INTO Proprietario(CF, nome, cognome, telefono, email) VALUES(?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssss", $cf, $nome, $cognome, $telefono, $email);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo proprietario inserito correttamente</h3><h5>Verifica in Lista Proprietari</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo proprietario</h3><h5>Controlla che il codice fiscale non sia già presente</h5></div>');
                        $db->close();
                        break;
                    }
                    case "formModificaProprietario":{
                        $cf = $_REQUEST['CF'];
                        $db = connettiDB();

                        // leggo il proprietario da modificare
                        $sql = "SELECT * FROM Proprietario WHERE CF=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $cf);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        ?>
                        <!-- form modifica proprietario -->
                        <form action="proprietario.php" method="post">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome (CF <?php echo($record['CF']); ?>)</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" value="<?php echo($record['nome']); ?>" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCognome" class="form-label">Cognome</label>
                                        <input type="text" class="form-control" id="inputCognome" name="inputCognome" value="<?php echo($record['cognome']); ?>" maxlength="30" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono" value="<?php echo($record['telefono']); ?>" maxlength="20" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail" value="<?php echo($record['email']); ?>" maxlength="100">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="inputCF" value="<?php echo($record['CF']); ?>">
                                    <input type="hidden" name="scelta" value="modificaProprietario">
                                    <button type="submit" class="btn btn-primary">Salva le modifiche</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "modificaProprietario":{
                        $cf = $_REQUEST['inputCF'];
                        $nome = $_REQUEST['inputNome'];
                        $cognome = $_REQUEST['inputCognome'];
                        $telefono = $_REQUEST['inputTelefono'];
                        $email = $_REQUEST['inputEmail'];
                        $db = connettiDB();

                        $sql = "UPDATE Proprietario SET nome=?, cognome=?, telefono=?, email=? WHERE CF=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssss", $nome, $cognome, $telefono, $email, $cf);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Proprietario modificato correttamente</h3><h5>Verifica in Lista Proprietari</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica proprietario</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaProprietario":{
                        $cf = $_REQUEST['CF'];
                        $db = connettiDB();

                        $sql = "DELETE FROM Proprietario WHERE CF=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $cf);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Proprietario cancellato</h3><h5>Verifica in Lista Proprietari</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione proprietario</h3><h5>Il proprietario possiede degli immobili</h5></div>');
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

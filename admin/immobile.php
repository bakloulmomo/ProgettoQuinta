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
                <a class="btn btn-outline-primary" href="immobile.php?scelta=listaImmobileTipologia" role="button">Lista Immobile e Tipologia</a>
                <a class="btn btn-outline-primary" href="immobile.php?scelta=formNuovoImmobile" role="button">Nuovo Immobile</a>
                <a class="btn btn-outline-primary" href="immobile.php?scelta=formNuovaTipologia" role="button">Nuova Tipologia</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaImmobileTipologia":{
                        $db = connettiDB();
                        ?>
                        <div class="row">
                            <div class="col-8">
                                <div class="alert alert-success"><h1>Immobili</h1></div>
                                <?php
                                    $sql = "SELECT i.id, i.cod_riferimento, i.piano, i.numero_stanze, i.immagine_url, i.valore, i.numero_civico, i.via_nome, t.nome AS tipo
                                            FROM Immobile AS i, Tipo_immobile AS t
                                            WHERE i.tipo_immobile_id = t.id
                                            ORDER BY i.cod_riferimento";
                                    $rs = $db->query($sql);

                                    if($rs->num_rows > 0){
                                        echo('<table class="table table-striped">
                                            <caption>Immobili presenti: '.$rs->num_rows.'</caption>
                                            <thead>
                                                <tr>
                                                <th scope="col">Codice</th>
                                                <th scope="col">Tipologia</th>
                                                <th scope="col">Indirizzo</th>
                                                <th scope="col">Piano</th>
                                                <th scope="col">Stanze</th>
                                                <th scope="col">Valore</th>
                                                <th scope="col" class="text-center">Foto</th>
                                                <th scope="col" class="text-center">Gestisci</th>
                                                </tr>
                                            </thead>
                                            <tbody>');
                                            while($record = $rs->fetch_assoc()){
                                                echo('<tr>
                                                    <th scope="row">'.$record['cod_riferimento'].'</th>
                                                    <td>'.$record['tipo'].'</td>
                                                    <td>'.$record['via_nome'].' '.$record['numero_civico'].'</td>
                                                    <td>'.$record['piano'].'</td>
                                                    <td>'.$record['numero_stanze'].'</td>
                                                    <td>€'.$record['valore'].'</td>
                                                    <td class="text-center">
                                                        <!-- COSTRUZIONE DEL MODAL PER LA PREVIEW DELL IMMAGINE -->
                                                        <!-- Button trigger modal -->
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#l'.$record['id'].'">
                                                            <i class="bi bi-file-image"></i>
                                                        </button>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="l'.$record['id'].'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h1 class="modal-title fs-5" id="exampleModalLabel">'.$record['cod_riferimento'].'</h1>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <img src="'.$record['immagine_url'].'" style="width: 75%;"alt="'.$record['cod_riferimento'].' - nessuna immagine"/>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="btn btn-outline-primary" href="immobile.php?scelta=formModificaImmobile&idImmobile='.$record['id'].'"><i class="bi bi-pencil-square"></i></a>
                                                        <a class="btn btn-outline-danger" href="immobile.php?scelta=cancellaImmobile&idImmobile='.$record['id'].'"><i class="bi bi-trash2-fill"></i></a>
                                                    </td>
                                                </tr>');
                                            }
                                            echo('</tbody>
                                        </table>');
                                    }
                                    else{
                                        echo('<div class="alert alert-warning" role="alert"><h4>Nessun immobile presente!</h4></div>');
                                    }
                                ?>
                            </div>
                            <div class="col-4">
                                <div class="alert alert-primary"><h1>Tipologie</h1></div>
                                <?php
                                    $sql = "SELECT t.id, t.nome, t.categoria
                                            FROM Tipo_immobile AS t";
                                    $rs = $db->query($sql);

                                    if($rs->num_rows > 0){
                                        echo('<table class="table table-striped">
                                            <caption>Tipologie presenti: '.$rs->num_rows.'</caption>
                                            <thead>
                                                <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Nome</th>
                                                <th scope="col">Categoria</th>
                                                <th scope="col" class="text-center">Gestisci</th>
                                                </tr>
                                            </thead>
                                            <tbody>');
                                            while($record = $rs->fetch_assoc()){
                                                echo('<tr>
                                                    <th scope="row">'.$record['id'].'</th>
                                                    <td>'.$record['nome'].'</td>
                                                    <td>'.$record['categoria'].'</td>
                                                    <td class="text-center">
                                                        <a class="btn btn-outline-primary" href="immobile.php?scelta=formModificaTipologia&idTipologia='.$record['id'].'"><i class="bi bi-pencil-square"></i></a>
                                                        <a class="btn btn-outline-danger" href="immobile.php?scelta=cancellaTipologia&idTipologia='.$record['id'].'"><i class="bi bi-trash2-fill"></i></a>
                                                    </td>
                                                </tr>');
                                            }
                                            echo('</tbody>
                                        </table>');
                                    }
                                    else{
                                        echo('<div class="alert alert-warning" role="alert"><h4>Nessuna tipologia presente!</h4></div>');
                                    }
                                ?>
                            </div>
                        </div>
                        <?php
                        $db->close();
                        break;
                    }
                    case "formNuovoImmobile":{
                        $db = connettiDB();
                        ?>
                        <div class="alert alert-success"><h1>Nuovo Immobile</h1></div>
                        <!-- form nuovo immobile -->
                        <form action="immobile.php" method="post">
                            <div class="row">   <!-- prima riga -->
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCodice" class="form-label">Codice riferimento</label>
                                        <input type="text" class="form-control" id="inputCodice" name="inputCodice" placeholder="es. CAS007" minlength="6" maxlength="6" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIdTipo" class="form-label">Tipologia</label>
                                        <select class="form-select" id="inputIdTipo" name="inputIdTipo">
                                            <?php
                                                $sql = "SELECT id, nome, categoria FROM Tipo_immobile";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['id'].'">'.$record['nome'].' ('.$record['categoria'].')</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputVia" class="form-label">Via</label>
                                        <select class="form-select" id="inputVia" name="inputVia">
                                            <?php
                                                // nome via e città separati da |
                                                $sql = "SELECT v.nome, v.citta_id, c.nome AS nomeCitta, c.provincia
                                                        FROM Via AS v, Citta AS c
                                                        WHERE v.citta_id = c.ISTAT
                                                        ORDER BY c.nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['nome'].'|'.$record['citta_id'].'">'.$record['nomeCitta'].' ('.$record['provincia'].') - '.$record['nome'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCivico" class="form-label">Numero civico</label>
                                        <input type="number" class="form-control" id="inputCivico" name="inputCivico" min="1" max="65535" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- seconda riga -->
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPiano" class="form-label">Piano</label>
                                        <input type="number" class="form-control" id="inputPiano" name="inputPiano" min="-32768" max="32767" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputStanze" class="form-label">Numero stanze</label>
                                        <input type="number" class="form-control" id="inputStanze" name="inputStanze" min="1" max="255" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputValore" class="form-label">Valore (€)</label>
                                        <input type="number" class="form-control" id="inputValore" name="inputValore" placeholder="es. 150000.00" min="0" max="9999999999.99" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputImmagine" class="form-label">URL immagine</label>
                                        <input type="text" class="form-control" id="inputImmagine" name="inputImmagine" placeholder="https://..." maxlength="500">
                                    </div>
                                </div>
                            </div>
                            <div class="row">   <!-- hidden e bottone -->
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciImmobile">
                                    <button type="submit" class="btn btn-primary">Aggiungi il nuovo Immobile</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "inserisciImmobile":{
                        $codice = $_REQUEST['inputCodice'];
                        $idTipo = $_REQUEST['inputIdTipo'];
                        $civico = $_REQUEST['inputCivico'];
                        $piano = $_REQUEST['inputPiano'];
                        $stanze = $_REQUEST['inputStanze'];
                        $valore = $_REQUEST['inputValore'];
                        $immagine = $_REQUEST['inputImmagine'];
                        // separo via e città
                        $via = explode("|", $_REQUEST['inputVia']);
                        $viaNome = $via[0];
                        $viaCitta = $via[1];
                        $db = connettiDB();

                        $sql = "INSERT INTO Immobile(cod_riferimento, piano, numero_stanze, immagine_url, valore, numero_civico, tipo_immobile_id, via_nome, via_citta)
                                VALUES(?,?,?,?,?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("siisdiiss", $codice, $piano, $stanze, $immagine, $valore, $civico, $idTipo, $viaNome, $viaCitta);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo immobile inserito correttamente</h3><h5>Verifica in Lista Immobile e Tipologia</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo immobile</h3><h5>Controlla che il codice non sia già presente</h5></div>');
                        $db->close();
                        break;
                    }
                    case "formModificaImmobile":{
                        $idImmobile = $_REQUEST['idImmobile'];
                        $db = connettiDB();

                        // leggo l'immobile da modificare
                        $sql = "SELECT * FROM Immobile WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idImmobile);
                        $stmt->execute();
                        $immobile = $stmt->get_result()->fetch_assoc();
                        ?>
                        <div class="alert alert-success"><h1>Modifica Immobile</h1></div>
                        <!-- form modifica immobile -->
                        <form action="immobile.php" method="post">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCodice" class="form-label">Codice riferimento</label>
                                        <input type="text" class="form-control" id="inputCodice" name="inputCodice" value="<?php echo($immobile['cod_riferimento']); ?>" minlength="6" maxlength="6" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIdTipo" class="form-label">Tipologia</label>
                                        <select class="form-select" id="inputIdTipo" name="inputIdTipo">
                                            <?php
                                                $sql = "SELECT id, nome, categoria FROM Tipo_immobile";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    // seleziono la tipologia attuale
                                                    if($record['id'] == $immobile['tipo_immobile_id'])
                                                        echo('<option value="'.$record['id'].'" selected>'.$record['nome'].' ('.$record['categoria'].')</option>');
                                                    else
                                                        echo('<option value="'.$record['id'].'">'.$record['nome'].' ('.$record['categoria'].')</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputVia" class="form-label">Via</label>
                                        <select class="form-select" id="inputVia" name="inputVia">
                                            <?php
                                                $sql = "SELECT v.nome, v.citta_id, c.nome AS nomeCitta, c.provincia
                                                        FROM Via AS v, Citta AS c
                                                        WHERE v.citta_id = c.ISTAT
                                                        ORDER BY c.nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    // seleziono la via attuale
                                                    if($record['nome'] == $immobile['via_nome'] && $record['citta_id'] == $immobile['via_citta'])
                                                        echo('<option value="'.$record['nome'].'|'.$record['citta_id'].'" selected>'.$record['nomeCitta'].' ('.$record['provincia'].') - '.$record['nome'].'</option>');
                                                    else
                                                        echo('<option value="'.$record['nome'].'|'.$record['citta_id'].'">'.$record['nomeCitta'].' ('.$record['provincia'].') - '.$record['nome'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCivico" class="form-label">Numero civico</label>
                                        <input type="number" class="form-control" id="inputCivico" name="inputCivico" value="<?php echo($immobile['numero_civico']); ?>" min="1" max="65535" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPiano" class="form-label">Piano</label>
                                        <input type="number" class="form-control" id="inputPiano" name="inputPiano" value="<?php echo($immobile['piano']); ?>" min="-32768" max="32767" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputStanze" class="form-label">Numero stanze</label>
                                        <input type="number" class="form-control" id="inputStanze" name="inputStanze" value="<?php echo($immobile['numero_stanze']); ?>" min="1" max="255" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputValore" class="form-label">Valore (€)</label>
                                        <input type="number" class="form-control" id="inputValore" name="inputValore" value="<?php echo($immobile['valore']); ?>" min="0" max="9999999999.99" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputImmagine" class="form-label">URL immagine</label>
                                        <input type="text" class="form-control" id="inputImmagine" name="inputImmagine" value="<?php echo($immobile['immagine_url']); ?>" maxlength="500">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="idImmobile" value="<?php echo($immobile['id']); ?>">
                                    <input type="hidden" name="scelta" value="modificaImmobile">
                                    <button type="submit" class="btn btn-primary">Salva le modifiche</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "modificaImmobile":{
                        $idImmobile = $_REQUEST['idImmobile'];
                        $codice = $_REQUEST['inputCodice'];
                        $idTipo = $_REQUEST['inputIdTipo'];
                        $civico = $_REQUEST['inputCivico'];
                        $piano = $_REQUEST['inputPiano'];
                        $stanze = $_REQUEST['inputStanze'];
                        $valore = $_REQUEST['inputValore'];
                        $immagine = $_REQUEST['inputImmagine'];
                        $via = explode("|", $_REQUEST['inputVia']);
                        $viaNome = $via[0];
                        $viaCitta = $via[1];
                        $db = connettiDB();

                        $sql = "UPDATE Immobile SET cod_riferimento=?, piano=?, numero_stanze=?, immagine_url=?, valore=?, numero_civico=?, tipo_immobile_id=?, via_nome=?, via_citta=?
                                WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("siisdiissi", $codice, $piano, $stanze, $immagine, $valore, $civico, $idTipo, $viaNome, $viaCitta, $idImmobile);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Immobile modificato correttamente</h3><h5>Verifica in Lista Immobile e Tipologia</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica immobile</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaImmobile":{
                        $idImmobile = $_REQUEST['idImmobile'];
                        $db = connettiDB();

                        // prima cancello da Proprieta
                        $sql = "DELETE FROM Proprieta WHERE immobile_id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idImmobile);
                        $stmt->execute();

                        $sql = "DELETE FROM Immobile WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idImmobile);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Immobile cancellato</h3><h5>Verifica in Lista Immobile e Tipologia</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione immobile</h3></div>');
                        $db->close();
                        break;
                    }
                    case "formNuovaTipologia":{
                        ?>
                        <div class="alert alert-primary"><h1>Nuova Tipologia</h1></div>
                        <!-- form nuova tipologia -->
                        <form action="immobile.php" method="post">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" placeholder="es. Bilocale" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCategoria" class="form-label">Categoria</label>
                                        <select class="form-select" id="inputCategoria" name="inputCategoria">
                                            <option value="abitazione">abitazione</option>
                                            <option value="ufficio">ufficio</option>
                                            <option value="negozio">negozio</option>
                                            <option value="altro">altro</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputDescrizione" class="form-label">Descrizione</label>
                                        <textarea class="form-control" id="inputDescrizione" name="inputDescrizione" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciTipologia">
                                    <button type="submit" class="btn btn-primary">Aggiungi la nuova Tipologia</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "inserisciTipologia":{
                        $nome = $_REQUEST['inputNome'];
                        $categoria = $_REQUEST['inputCategoria'];
                        $descrizione = $_REQUEST['inputDescrizione'];
                        $db = connettiDB();

                        $sql = "INSERT INTO Tipo_immobile(nome, categoria, descrizione) VALUES(?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sss", $nome, $categoria, $descrizione);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuova tipologia inserita correttamente</h3><h5>Verifica in Lista Immobile e Tipologia</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova tipologia</h3></div>');
                        $db->close();
                        break;
                    }
                    case "formModificaTipologia":{
                        $idTipologia = $_REQUEST['idTipologia'];
                        $db = connettiDB();

                        // leggo la tipologia da modificare
                        $sql = "SELECT * FROM Tipo_immobile WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idTipologia);
                        $stmt->execute();
                        $record = $stmt->get_result()->fetch_assoc();
                        ?>
                        <div class="alert alert-primary"><h1>Modifica Tipologia</h1></div>
                        <!-- form modifica tipologia -->
                        <form action="immobile.php" method="post">
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" value="<?php echo($record['nome']); ?>" maxlength="30" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCategoria" class="form-label">Categoria</label>
                                        <select class="form-select" id="inputCategoria" name="inputCategoria">
                                            <!-- categoria attuale per prima -->
                                            <option value="<?php echo($record['categoria']); ?>"><?php echo($record['categoria']); ?></option>
                                            <option value="abitazione">abitazione</option>
                                            <option value="ufficio">ufficio</option>
                                            <option value="negozio">negozio</option>
                                            <option value="altro">altro</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputDescrizione" class="form-label">Descrizione</label>
                                        <textarea class="form-control" id="inputDescrizione" name="inputDescrizione" rows="3"><?php echo($record['descrizione']); ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="idTipologia" value="<?php echo($record['id']); ?>">
                                    <input type="hidden" name="scelta" value="modificaTipologia">
                                    <button type="submit" class="btn btn-primary">Salva le modifiche</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "modificaTipologia":{
                        $idTipologia = $_REQUEST['idTipologia'];
                        $nome = $_REQUEST['inputNome'];
                        $categoria = $_REQUEST['inputCategoria'];
                        $descrizione = $_REQUEST['inputDescrizione'];
                        $db = connettiDB();

                        $sql = "UPDATE Tipo_immobile SET nome=?, categoria=?, descrizione=? WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssi", $nome, $categoria, $descrizione, $idTipologia);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Tipologia modificata correttamente</h3><h5>Verifica in Lista Immobile e Tipologia</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in modifica tipologia</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaTipologia":{
                        $idTipologia = $_REQUEST['idTipologia'];
                        $db = connettiDB();

                        $sql = "DELETE FROM Tipo_immobile WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idTipologia);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Tipologia cancellata</h3><h5>Verifica in Lista Immobile e Tipologia</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione tipologia</h3><h5>Ci sono immobili di questa tipologia</h5></div>');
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

<!doctype html>
<?php
    require(__DIR__ . "/../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Agente Immobiliare - Immobili</title>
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
            <?php scriviNavBarUtente(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO BOTTONI -->
            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="immobili.php?scelta=listaImmobili" role="button">Tutti gli immobili</a>
            </div>
            <!-- FINE BOTTONI -->

            <div class="alert alert-primary"><h1>Immobili</h1></div>

            <!-- INIZIO FORM DI RICERCA -->
            <?php
                $db = connettiDB();
            ?>
            <div class="row mb-3">
                <div class="col">
                    <form action="immobili.php" method="get">
                        <label for="inputTipo" class="form-label">Cerca per tipologia</label>
                        <select class="form-select mb-2" id="inputTipo" name="inputTipo">
                            <?php
                                $sql = "SELECT id, nome FROM Tipo_immobile";
                                $rs = $db->query($sql);
                                while($record = $rs->fetch_assoc()){
                                    echo('<option value="'.$record['id'].'">'.$record['nome'].'</option>');
                                }
                            ?>
                        </select>
                        <input type="hidden" name="scelta" value="cercaPerTipologia">
                        <button type="submit" class="btn btn-primary">Cerca</button>
                    </form>
                </div>
                <div class="col">
                    <form action="immobili.php" method="get">
                        <label for="inputCitta" class="form-label">Cerca per città</label>
                        <select class="form-select mb-2" id="inputCitta" name="inputCitta">
                            <?php
                                $sql = "SELECT ISTAT, nome, provincia FROM Citta";
                                $rs = $db->query($sql);
                                while($record = $rs->fetch_assoc()){
                                    echo('<option value="'.$record['ISTAT'].'">'.$record['nome'].' ('.$record['provincia'].')</option>');
                                }
                            ?>
                        </select>
                        <input type="hidden" name="scelta" value="cercaPerCitta">
                        <button type="submit" class="btn btn-primary">Cerca</button>
                    </form>
                </div>
                <div class="col">
                    <form action="immobili.php" method="get">
                        <label for="citta" class="form-label">Cerca per via</label>
                        <!-- select usata da filtroVie.js -->
                        <select class="form-select mb-2" id="citta">
                            <option value="">Tutte le città</option>
                            <?php
                                $sql = "SELECT ISTAT, nome FROM Citta";
                                $rs = $db->query($sql);
                                while($record = $rs->fetch_assoc()){
                                    echo('<option value="'.$record['ISTAT'].'">'.$record['nome'].'</option>');
                                }
                            ?>
                        </select>
                        <select class="form-select mb-2" id="via" name="inputVia" required>
                            <option value="">Scegli una via</option>
                            <?php
                                // valore: nome via  città
                                // data-citta per il filtro JS
                                $sql = "SELECT nome, citta_id FROM Via";
                                $rs = $db->query($sql);
                                while($record = $rs->fetch_assoc()){
                                    echo('<option value="'.$record['nome'].'|'.$record['citta_id'].'" data-citta="'.$record['citta_id'].'">'.$record['nome'].'</option>');
                                }
                            ?>
                        </select>
                        <input type="hidden" name="scelta" value="cercaPerVia">
                        <button type="submit" class="btn btn-primary">Cerca</button>
                    </form>
                </div>
                <div class="col">
                    <form action="immobili.php" method="get">
                        <label for="inputProprietario" class="form-label">Cerca per proprietario</label>
                        <select class="form-select mb-2" id="inputProprietario" name="inputProprietario">
                            <?php
                                $sql = "SELECT CF, nome, cognome FROM Proprietario";
                                $rs = $db->query($sql);
                                while($record = $rs->fetch_assoc()){
                                    echo('<option value="'.$record['CF'].'">'.$record['cognome'].' '.$record['nome'].'</option>');
                                }
                            ?>
                        </select>
                        <input type="hidden" name="scelta" value="cercaPerProprietario">
                        <button type="submit" class="btn btn-primary">Cerca</button>
                    </form>
                </div>
            </div>
            <!-- FINE FORM DI RICERCA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <?php
                // query base comune
                $sqlBase = "SELECT i.id, i.cod_riferimento, i.piano, i.numero_stanze, i.immagine_url, i.valore, i.numero_civico, i.via_nome,
                                   t.nome AS tipo, c.nome AS nomeCitta, c.provincia
                            FROM Immobile AS i, Tipo_immobile AS t, Citta AS c
                            WHERE i.tipo_immobile_id = t.id
                                AND i.via_citta = c.ISTAT";

                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "listaImmobili":{
                        $rs = $db->query($sqlBase." ORDER BY i.cod_riferimento");
                        break;
                    }
                    case "cercaPerTipologia":{
                        $idTipo = $_REQUEST['inputTipo'];
                        $stmt = $db->prepare($sqlBase." AND i.tipo_immobile_id = ? ORDER BY i.cod_riferimento");
                        $stmt->bind_param("i", $idTipo);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        break;
                    }
                    case "cercaPerCitta":{
                        $istat = $_REQUEST['inputCitta'];
                        $stmt = $db->prepare($sqlBase." AND i.via_citta = ? ORDER BY i.cod_riferimento");
                        $stmt->bind_param("s", $istat);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        break;
                    }
                    case "cercaPerVia":{
                        $via = explode("|", $_REQUEST['inputVia']);
                        $viaNome = $via[0];
                        $viaCitta = $via[1];
                        $stmt = $db->prepare($sqlBase." AND i.via_nome = ? AND i.via_citta = ? ORDER BY i.cod_riferimento");
                        $stmt->bind_param("ss", $viaNome, $viaCitta);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        break;
                    }
                    case "cercaPerProprietario":{
                        $cf = $_REQUEST['inputProprietario'];
                        // join con Proprieta
                        $sql = "SELECT i.id, i.cod_riferimento, i.piano, i.numero_stanze, i.immagine_url, i.valore, i.numero_civico, i.via_nome,
                                       t.nome AS tipo, c.nome AS nomeCitta, c.provincia
                                FROM Immobile AS i, Tipo_immobile AS t, Citta AS c, Proprieta AS pr
                                WHERE i.tipo_immobile_id = t.id
                                    AND i.via_citta = c.ISTAT
                                    AND pr.immobile_id = i.id
                                    AND pr.proprietario_id = ?
                                ORDER BY i.cod_riferimento";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $cf);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }

                // stampo la tabella risultati
                if(isset($rs)){
                    if($rs->num_rows > 0){
                        echo('<table class="table table-striped">
                            <caption>Immobili trovati: '.$rs->num_rows.'</caption>
                            <thead>
                                <tr>
                                <th scope="col">Codice</th>
                                <th scope="col">Tipologia</th>
                                <th scope="col">Indirizzo</th>
                                <th scope="col">Piano</th>
                                <th scope="col">Stanze</th>
                                <th scope="col">Valore</th>
                                <th scope="col">Proprietari</th>
                                <th scope="col" class="text-center">Foto</th>
                                </tr>
                            </thead>
                            <tbody>');
                            while($record = $rs->fetch_assoc()){
                                // proprietari di ogni immobile
                                $sql = "SELECT p.nome, p.cognome, pr.quota_percentuale
                                        FROM Proprieta AS pr, Proprietario AS p
                                        WHERE pr.proprietario_id = p.CF
                                            AND pr.immobile_id = ".$record['id'];
                                $rsProprietari = $db->query($sql);
                                $proprietari = "";
                                while($proprietario = $rsProprietari->fetch_assoc()){
                                    $proprietari = $proprietari.$proprietario['nome'].' '.$proprietario['cognome'].' ('.$proprietario['quota_percentuale'].'%)<br>';
                                }

                                echo('<tr>
                                    <th scope="row">'.$record['cod_riferimento'].'</th>
                                    <td>'.$record['tipo'].'</td>
                                    <td>'.$record['via_nome'].' '.$record['numero_civico'].'<br>'.$record['nomeCitta'].' ('.$record['provincia'].')</td>
                                    <td>'.$record['piano'].'</td>
                                    <td>'.$record['numero_stanze'].'</td>
                                    <td>€'.$record['valore'].'</td>
                                    <td>'.$proprietari.'</td>
                                    <td class="text-center">
                                        <!-- COSTRUZIONE DEL MODAL PER LA PREVIEW DELL IMMAGINE -->
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#l'.$record['id'].'">
                                            <i class="bi bi-file-image"></i>
                                        </button>
                                        <div class="modal fade" id="l'.$record['id'].'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">'.$record['cod_riferimento'].' - '.$record['tipo'].'</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="'.$record['immagine_url'].'" style="width: 75%;" alt="'.$record['cod_riferimento'].' - nessuna immagine"/>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                    </td>
                                </tr>');
                            }
                            echo('</tbody>
                        </table>');
                    }
                    else{
                        echo('<div class="alert alert-warning" role="alert"><h4>Nessun immobile trovato!</h4></div>');
                    }
                }
                $db->close();
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
        <script src="../javascript/filtroVie.js"></script>
    </body>
</html>

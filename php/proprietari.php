<!doctype html>
<?php
    require(__DIR__ . "/../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Agente Immobiliare - Proprietari</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&family=Geist:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Agente Immobiliare</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarUtente(); ?>
            <!-- FINE NAVBAR -->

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
                                    <th scope="col">Cognome</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Immobili posseduti (quota)</th>
                                    <th scope="col" class="text-center">Dettaglio</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    // immobili per ogni proprietario
                                    $sql = "SELECT i.cod_riferimento, i.via_nome, i.numero_civico, pr.quota_percentuale
                                            FROM Proprieta AS pr, Immobile AS i
                                            WHERE pr.immobile_id = i.id
                                                AND pr.proprietario_id = '".$record['CF']."'";
                                    $rsImmobili = $db->query($sql);
                                    $immobili = "";
                                    while($immobile = $rsImmobili->fetch_assoc()){
                                        $immobili = $immobili.$immobile['cod_riferimento'].' - '.$immobile['via_nome'].' '.$immobile['numero_civico'].' ('.$immobile['quota_percentuale'].'%)<br>';
                                    }

                                    echo('<tr>
                                        <th scope="row">'.$record['cognome'].'</th>
                                        <td>'.$record['nome'].'</td>
                                        <td>'.$record['telefono'].'</td>
                                        <td>'.$record['email'].'</td>
                                        <td>'.$immobili.'</td>
                                        <td class="text-center"><a class="btn btn-outline-primary" href="immobili.php?scelta=cercaPerProprietario&inputProprietario='.$record['CF'].'" role="button">Vedi immobili</a></td>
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

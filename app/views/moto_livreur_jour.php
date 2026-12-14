<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-4">Liste des motos et des livreurs correspondants par jour</h3>
    <?php
    if (!empty($liste_all)) { ?>
        <div class="table-responsive shadow-sm">
        <table border="1" class="table table-striped table-hover table-bordered align-middle mb-0 bg-white">
        <tr class="table-primary">
            <th>Jour</th>
            <th>Livreur</th>
            <th>Moto</th>
            <th>Km effectues</th>
            <th>montant recette</th>
            <th>montant carburant</th>
        </tr>
        <?php for ($i=0; $i < count($liste_all); $i++) {
            ?>
            <tr>
                <td><?= $liste_all[$i]['jour'] ?></td>
                <td><?= $liste_all[$i]['livreur'] ?></td>
                <td><?= $liste_all[$i]['moto'] ?></td>
                <td><?= $liste_all[$i]['km_effectues'] ?></td>
                <td><?= $liste_all[$i]['montant_recette'] ?></td>
                <td><?= $liste_all[$i]['montant_carburant'] ?></td>
            </tr>
        <?php } ?>
        </table>
        </div>
        <?php }
        else{
            echo "<h5 class='alert alert-warning'>Aucun moto trouve</h5>";
        }
        ?>
    <br>
</div>

</body>
</html>


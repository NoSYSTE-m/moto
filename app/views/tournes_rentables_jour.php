<!-- rentables -->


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
    <h3 class="mb-4">Benefice par moto</h3>
    <?php
    if (!empty($rentables)) { ?>
        <div class="table-responsive shadow-sm">
        <table border="1" class="table table-striped table-hover table-bordered align-middle mb-0 bg-white">
        <tr class="table-primary">
            <th>Jour</th>
            <th>Moto</th>
            <th>Livreur</th>
            <th>Dépot</th>
            <th>Zone</th>
            <th>Recette</th>
            <th>Carburant</th>
            <th>Bénéfice</th>


        </tr>
        <?php for ($i=0; $i < count($rentables); $i++) {
            ?>
            <tr>
                <td><?= $rentables[$i]['jour'] ?></td>
                <td><?= $rentables[$i]['moto'] ?></td>
                <td><?= $rentables[$i]['livreur'] ?></td>
                <td><?= $rentables[$i]['depot'] ?></td>
                <td><?= $rentables[$i]['zone'] ?></td>
                <td><?= $rentables[$i]['recette'] ?></td>
                <td><?= $rentables[$i]['carburant'] ?></td>
                <td><?= $rentables[$i]['benefice'] ?></td>
            </tr>
        <?php } ?>
        </table>
        </div>
        <?php }
        else{
            echo "<h5 class='alert alert-warning'>Aucun tournée trouvée</h5>";
        }
        ?>
    <br>
</div>

</body>
</html>


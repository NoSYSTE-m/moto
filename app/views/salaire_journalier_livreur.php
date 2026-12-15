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
    <h3 class="mb-4"> Salaire journalier de chaque livreur</h3>
    <?php
    if (!empty($salaire)) { ?>
        <div class="table-responsive shadow-sm">
        <table border="1" class="table table-striped table-hover table-bordered align-middle mb-0 bg-white">
        <tr class="table-primary">
            <th>Jour</th>
            <th>Livreur</th>
            <th>Moto</th>
            <th>versement</th>
            <th>Pourcentage salaire appliqué</th>
            <th>salaire</th>
        </tr>
        <?php for ($i=0; $i < count($salaire); $i++) {
            ?>
            <tr>
                <td><?= $salaire[$i]['jour'] ?></td>
                <td><?= $salaire[$i]['livreur'] ?></td>
                <td><?= $salaire[$i]['moto'] ?></td>
                <td><?= $salaire[$i]['versement'] ?></td>
                <td><?= $salaire[$i]['pct_applique'] ?></td>
                <td><?= $salaire[$i]['salaire'] ?></td>
            </tr>
        <?php } ?>
        </table>
        </div>
        <?php }
        else{
            echo "<h5 class='alert alert-warning'>Aucun salaire trouve</h5>";
        }
        ?>
    <br>
</div>

</body>
</html>


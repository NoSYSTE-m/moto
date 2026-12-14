<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=^, initial-scale=1.0">
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <div class="container py-4">
        <h3 class="mb-4">Moto Dispo</h3>
        <form action="/moto_dispo" method="post">
            <input type="date" name="date">
            <button type="submit">Filtrer</button>
        </form>
        <br>
        <?php
        if (!empty($motos) && count($motos) > 0) { ?>
            <div class="table-responsive shadow-sm">
                <table border="1" class="table table-striped table-hover table-bordered align-middle mb-0 bg-white">
                    <tr class="table-primary">
                        <th>id</th>
                        <th>Moto</th>
                    </tr>
                    <?php for ($i = 0; $i < count($motos); $i++) {
                        ?>
                        <tr>
                            <td><?= $motos[$i]['id'] ?></td>
                            <td><?= $motos[$i]['immatriculation'] ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        <?php } else {
            echo "<h5 class='alert alert-warning'>Aucun dispo</h5>";
        }
        ?>
        <br>
    </div>

</body>

</html>
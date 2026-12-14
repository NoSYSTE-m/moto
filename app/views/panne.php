<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="/panne" method="post">
        <label for="">moto</label>
        <select name="moto" id="">
            <option value=""></option>
            <?php
            if (isset($motos)) {
                # code...
                for ($i=0; $i < count($motos); $i++) { ?>
                    <option value="<?= $motos[$i]['id'] ?>"><?= $motos[$i]['immatriculation'] ?></option>
                    <?php
                }
            }
             ?>
        </select>
        <input type="date" name="date_debut" id="" placeholder="date debut">
        <input type="date" name="date_fin" id="" placeholder="date fin">
    <button>entrer</button>
    </form>
</body>

</html>
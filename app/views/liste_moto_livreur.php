<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Liste par jour des motos et du livreur correspondant</h3>
    <table border="1">
        <tr>
            <th></th>
            <th>Livreur</th>
            <th>Moto</th>
            <th>Km effectues</th>
            <th>montant recette</th>
            <th>montant carburant</th>
        </tr>
        <?php 

        for ($i=0; $i < count($liste_all); $i++) { ?>
            <tr>
                <td>jour<?php $i ?></td>
                <td><?php $liste_all[$i][''] ?></td>
                <td><?php $liste_all[$i][''] ?></td>
                <td><?php $liste_all[$i][''] ?></td>
                <td><?php $liste_all[$i][''] ?></td>
                <td><?php $liste_all[$i][''] ?></td>
            </tr>
        <? }
        ?>
    </table>
    <br>


    <h3>Total du montant bénéfice par moto</h3>
    <table border="1">
        <tr>
            <th>Moto</th>
            <th>Total</th>
        </tr>
        <?php for ($i=0; $i < count($benefice_moto); $i++) { ?>
            <tr>
                <td><?php $benefice_moto[$i][''] ?></td>
                <td><?php $benefice_moto[$i][''] ?></td>
            </tr>
        <? }
        ?>
    </table>
    <br>

    <h3>Total du montant bénéfice par jour</h3>
    <table border="1">
        <tr>
            <th>jour</th>
            <th>Total</th>
        </tr>
        <?php for ($i=0; $i < count($benefice_jour); $i++) { ?>
            <tr>
                <td><?php $benefice_jour[$i][''] ?></td>
                <td><?php $benefice_jour[$i][''] ?></td>
            </tr>
        <? }
        ?>
    </table>
</body>
</html>
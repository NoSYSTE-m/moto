<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/ajout" method="post">
        <label for="">Nom</label><input type="text" name="nom" value="Bema"><br>
        <label for="">Prenom</label><input type="text" name="prenom" value="Be"><br>
        <label for="">Email</label><input type="text" name="email" value="bema@mail.com"><br>
        <label for="">Promo</label><input type="text" name="promo" value="promo 5">
        <button>ajouter</button>
    </form>
</body>
</html>
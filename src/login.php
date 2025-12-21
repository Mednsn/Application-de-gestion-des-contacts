<?php
$k=$_GET['iid'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>Document</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark z-10 border-bottom bg-blue">
        <div class="container">
            <a class="navbar-brand fw-bolder hover-title" href="index.html">ConnectSys</a>
            <button class="rounded-2 px-2 py-1 bg-clip  fw-semibold border-1 custom-hover-shadow"><a href="login.php" class="no-underline text-white">connexion</a></button>
        </div>
    </nav>


    <section class="container mt-5">
    <div class="row justify-content-center bg-gray-100 rounded py-5">
        <div class="col-md-6">

            <h3 class="text-center mb-4">Connexion</h3>

            <span class="text-danger"><?php if($k!=20){  echo "";}else{echo "s'il vous plait vérifier votre information";} ?> </span>

            <form id="login" action="connect.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email d'utilisateur</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Entrer votre nom">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Entrer votre mot de passe">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn px-5 py-2 bg-clip text-white fw-semibold btn-primary">Se connecter</button>
                </div>

                <div class="text-center mt-3">
                    <a href="inscription.html">Créer un compte</a>
                </div>
            </form>

        </div>
    </div>
</section>

</body>

</html>
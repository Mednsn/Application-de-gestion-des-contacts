<?php
session_start();
require 'config.php';

if (!isset($_SESSION['email'])) {
    header('location:inscription.html?');
}

$email = trim($_SESSION['email']);
$sql = "SELECT name_user, id, date_connection FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// var_dump($users);
// var_dump(count($users));
if (count($users) == 0) {
    echo "Aucun utilisateur";
}

$user = $users[0];
$id_user=$user['id'];
$_SESSION['id']=$user['id'];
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
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-white" href="#" id="userName" role="button">
                    <?php echo $user['name_user'] ?>
                </a>
                <ul id="userMenu" class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="profile.php">
                            👤 Détails du profil
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="logout.php">
                            🚪 Déconnexion
                        </a>
                    </li>
                </ul>
            </li>
        </div>
    </nav>


    <section class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-8 ">
                <div class="card bg-gray-100 shadow-sm border-0 mb-4">
                    <div class="card-body text-center">
                        <h3 class="mb-1">Bienveneu, <span class="text-primary"><?php echo $user['name_user'] ?></span>👋</h3>
                        <p class=" mb-0">Heure de connexion : <strong>14:32</strong></p>
                    </div>
                </div>
                <div class="card shadow-sm border-0">
                    <div class="card-body bg-gray-50">

                        <h5 class="mb-4 text-center fw-bold">Informations du profile</h5>

                        <div class="row mb-3">
                            <div class="col-4">Nom d'utilisateur</div>
                            <div class="col-1">|</div>
                            <div class="col-7 fw-semibold"><?php echo $user['name_user'] ?></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-4 ">Date d'inscription</div>
                            <div class="col-1">|</div>
                            <div class="col-7 fw-semibold"><?php echo $user['date_connection'] ?></div>
                        </div>

                        <hr>
                        <div class="text-end">
                            <a href="contact.php" class="btn bg-primary"> Gérer mes contacts
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>



    <script src="script.js"></script>
</body>

</html>
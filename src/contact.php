<?php
session_start();

require 'config.php';
require 'queryGenerator.php';
$users = selectALL($conn);
if (!isset($_GET['iud'])) {
    $_GET['iud'] = -1;
}
$id_update = $_GET['iud'];
global $contact;
global $reslt;
if ($id_update > 0) {
    $reslt = checkContacts($conn, $id_update);


    $contact = $reslt[0];
}
var_dump($reslt);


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
            <a class="navbar-brand fw-bolder hover-title" href="">ConnectSys</a>
            <a href="profile.php" class="btn ">👤 Détails du profil</a>
        </div>
    </nav>


    <section class="container mt-5">
        <div class="row">
            <div class="col-4 bg-gray-100 rounded py-3">
                <div class="card shadow-sm border-0 ">
                    <div class="card-body">

                        <h5 class="card-title text-center mb-4">
                            Ajouter un contact
                        </h5>
                        <?php if ($id_update < 0) : ?>
                            <form id="contacts" action="gerecontact.php" method="POST">
                                <div class="mb-3">

                                    <label class="form-label">Nom</label>
                                    <input type="text" name="contactname" id="contactname" class="form-control bg-gray-50" placeholder="Nom du contact" >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Telephone</label>
                                    <input type="text" name="telephone" id="telephone" class="form-control bg-gray-50" placeholder="+212 6xx xx xx xx" >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" id="email" class="form-control bg-gray-50" placeholder="exemple@exemple.com" >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Adresse</label>
                                    <input type="text" name="adress" id="adress" class="form-control bg-gray-50" placeholder="Adresse du contact" >
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary px-5 py-2 bg-clip text-white fw-semibold">
                                        Enregestrer
                                    </button>
                                </div>
                            </form>
                        <?php else : ?>

                            <form id="contacts" action="updateContact.php?id=<?= $id_update ?>?>" method="POST">
                                <div class="mb-3">

                                    <label class="form-label">Nom</label>
                                    <input type="text" name="contactname" id="contactname" class="form-control bg-gray-50" placeholder="Nom du contact" value="<?= $contact['name'] ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Telephone</label>
                                    <input type="text" name="telephone" id="telephone" class="form-control bg-gray-50" placeholder="+212 6xx xx xx xx" value="<?= $contact['telephon'] ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" id="email" class="form-control bg-gray-50" placeholder="exemple@exemple.com" value="<?= $contact['email'] ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Adresse</label>
                                    <input type="text" name="adress" id="adress" class="form-control bg-gray-50" placeholder="Adresse du contact" value="<?= $contact['adress'] ?>">
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary px-5 py-2 bg-clip text-white fw-semibold">
                                       Update
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-8">
                <div class="card shadow-sm  border-0 bg-gray-100">
                    <div class="card-body">

                        <h5 class="card-title mb-4">
                            Lists des contact
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover ">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Téléphone</th>
                                        <th>Email</th>
                                        <th>Adresse</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (count($users) != 0): ?>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td><?php echo ($user['name']); ?></td>
                                                <td><?php echo ($user['telephon']); ?></td>
                                                <td><?php echo ($user['email']); ?></td>
                                                <td><?php echo ($user['adress']); ?></td>
                                                <td class="text-center">
                                                    <a href="update.php?id=<?= $user['id'] ?>" class="btn py-1 hovered btn-warning ">
                                                        update
                                                    </a>
                                                    <a href="delete.php?id=<?= $user['id'] ?>" class="btn py-1 hovered btn-danger">
                                                        delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>

                                        <tr>
                                            <td colspan="5" class="text-center ">
                                                Aucun contact disponible.
                                            </td>
                                        </tr>

                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <script src="scripts/script2.js"></script>
</body>

</html>
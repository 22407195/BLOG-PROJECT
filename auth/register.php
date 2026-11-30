<?php
    require_once '../functions/helpers.php';
    require_once '../functions/pdo_connection.php';
    global $pdo;
    $error = "";

    if (isset($_POST['email']) && $_POST['email'] !== ''
        && isset($_POST['firstName']) && $_POST['firstName'] !== ''
        && isset($_POST['lastName']) && $_POST['lastName'] !== ''
        && isset($_POST['password']) && $_POST['password'] !== ''
        && isset($_POST['confirm']) && $_POST['confirm'] !== '') {
        if ($_POST['password'] === $_POST['confirm']) {
            if (strlen($_POST['password']) >= 8) {
                $sql = $pdo->prepare("select * from users where email = ?");
                $sql->execute([$_POST['email']]);
                $user = $sql->fetch();
                if ($user === false) {
                    $stmt = $pdo->prepare("INSERT INTO users (email, lastName, firstName, password,createdAt) VALUES (?, ?, ?, ?,NOW())");
                    $stmt->execute([$_POST['email'], $_POST['lastName'], $_POST['firstName'], password_hash($_POST['password'], PASSWORD_DEFAULT)]);
                    redirect("auth/login.php");
                } else {
                    $error = "email already registered";
                }
            } else {
                $error = "Password must be at least 8 characters";
            }
        } else {
            $error = "Passwords do not match!";
        }
    } else {
        if (!empty($_POST)) {
            $error = "all fields are required";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP tutorial</title>
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>" media="all" type="text/css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>" media="all" type="text/css">
</head>

<body>
<section id="app">

    <section style="height: 100vh; background-color: #138496;" class="d-flex justify-content-center align-items-center">
        <section style="width: 20rem;">
            <h1 class="bg-warning rounded-top px-2 mb-0 py-3 h5">PHP Tutorial login</h1>
            <section class="bg-light my-0 px-2">
                <small class="text-danger">
                    <?php
                        if (!empty($error)) echo $error; ?>
                </small>
            </section>
            <form class="pt-3 pb-1 px-2 bg-light rounded-bottom" action="<?= url("auth/register.php") ?>" method="post">
                <section class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="email ...">
                </section>
                <section class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" name="firstName" id="firstName"
                           placeholder="firstName ...">
                </section>
                <section class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" class="form-control" name="lastName" id="lastName" placeholder="lastName ...">
                </section>
                <section class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password"
                           placeholder="password ...">
                </section>
                <section class="form-group">
                    <label for="confirm">Confirm</label>
                    <input type="password" class="form-control" name="confirm" id="confirm" placeholder="confirm ...">
                </section>
                <section class="mt-4 mb-2 d-flex justify-content-between">
                    <input type="submit" class="btn btn-success btn-sm" value="register">
                    <a class="" href="<?=url("auth/login.php")?>">login</a>
                </section>
            </form>
        </section>
    </section>

</section>

<script src="<?= asset('assets/js/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
</body>

</html>

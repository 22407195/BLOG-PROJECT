<?php
    require_once '../../functions/helpers.php';
    require_once '../../functions/pdo_connection.php';
    require_once("../../functions/checkUserLogin.php");

?>

<?php
    global $pdo;
    if (!isset($_GET['catId']) || $_GET['catId'] == "") {
        redirect("panel/category");
    }
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$_GET['catId']]);
    $category = $stmt->fetch();

    if ($category === false) {
        redirect("panel/category");
    }

    if (isset($_POST['name']) && $_POST['name'] != "") {
        $stmt = $pdo->prepare("UPDATE categories SET `name`=? ,`updatedAt`=NOW() WHERE `id`=?");
        $stmt->execute([$_POST['name'], $_GET['catId']]);
        redirect("panel/category");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP panel</title>
    <link rel="stylesheet" href="<?= asset("assets/css/bootstrap.min.css") ?>" media="all" type="text/css">
    <link rel="stylesheet" href="<?= asset("assets/css/style.css") ?>" media="all" type="text/css">
</head>
<body>
<section id="app">
    <?php
        require_once '../layouts/topNav.php'; ?>

    <section class="container-fluid">
        <section class="row">
            <section class="col-md-2 p-0">
                <?php
                    require_once '../layouts/sidebar.php'; ?>
            </section>
            <section class="col-md-10 pt-3">

                <form action="<?= url("panel/category/edit.php?catId=" . $_GET["catId"]) ?>" method="post">
                    <section class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" value="<?= $category->name ?>">
                    </section>
                    <section class="form-group">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </section>
                </form>

            </section>
        </section>
    </section>

</section>
<script src="<?= asset('assets/js/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>

</body>
</html>
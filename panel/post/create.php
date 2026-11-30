<?php
    require_once '../../functions/helpers.php';
    require_once '../../functions/pdo_connection.php';
    require_once("../../functions/checkUserLogin.php");

    global $pdo;
    if (isset($_POST['title']) && $_POST['title'] !== ''
        && isset($_POST['catId']) && $_POST['catId'] !== ''
        && isset($_POST['body']) && $_POST['body'] !== ''
        && isset($_FILES['image']) && $_FILES['image']['name'] !== '') {

        $sql = $pdo->prepare("select * from categories where id = ?");
        $sql->execute([$_POST['catId']]);
        $category = $sql->fetch();
        $allowedFileExtensions = ['png', 'jpg', 'jpeg', 'gif', 'img'];
        $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($fileExtension), $allowedFileExtensions)) {
            redirect("panel/post");
        }
        if ($category === false) {
            redirect("panel/post");
        }
        $BasePath = dirname(dirname(__DIR__));
        $image = "/assets/images/posts/" . date("y_m_d_H_i_s") . "." . $fileExtension;
        $uploadImage = move_uploaded_file($_FILES['image']['tmp_name'], $BasePath . $image);
        if ($uploadImage) {
            $stmt = $pdo->prepare("INSERT INTO `posts` (`title`,`catId`,`body`,`image` ,`createdAt`) VALUES (?,?,?,?, NOW())");
            $stmt->execute([$_POST['title'], $_POST['catId'], $_POST['body'], $image]);

        }
        redirect("panel/post");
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

                <form action="<?= url("panel/post/create.php") ?>" method="post" enctype="multipart/form-data">
                    <section class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control" name="title" id="title" placeholder="title ...">
                    </section>
                    <section class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" name="image" id="image">
                    </section>
                    <section class="form-group">
                        <label for="catId">Category</label>
                        <select class="form-control" name="catId" id="catId">
                            <?php
                                $stmt = $pdo->prepare("SELECT id,name FROM categories");
                                $stmt->execute();
                                $categories = $stmt->fetchAll();
                                foreach ($categories

                                         as $category) {
                                    ?>
                                <option value="<?= $category->id ?>">
                                    <?= $category->name ?>
                                    </option><?php
                                } ?>
                        </select>
                    </section>
                    <section class="form-group">
                        <label for="body">Body</label>
                        <textarea class="form-control" name="body" id="body" rows="5" placeholder="body ..."></textarea>
                    </section>
                    <section class="form-group">
                        <button type="submit" class="btn btn-primary">Create</button>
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
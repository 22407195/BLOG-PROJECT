<?php
    require_once("functions/helpers.php");
    require_once("functions/pdo_connection.php");
    global $pdo;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP tutorial</title>
    <link rel="stylesheet" href="<?= asset("assets/css/bootstrap.min.css") ?>" media="all" type="text/css">
    <link rel="stylesheet" href="<?= asset("assets/css/style.css") ?>" media="all" type="text/css">
</head>
<body>
<section id="app">

    <?php
        require_once "layouts/topNav.php" ?>

    <section class="container my-5">
        <section class="row">

            <?php
                $stmt = $pdo->prepare("SELECT * FROM `posts` where status = 1 ORDER BY id DESC");
                $stmt->execute();
                $posts = $stmt->fetchAll();
                foreach ($posts

                as $post) {

            ?>
            <section class="col-md-4">
                <section class="mb-2 overflow-hidden" style="max-height: 15rem;"><img class="img-fluid"
                                                                                      src="<?= asset
                                                                                      ($post->image) ?>"
                                                                                      alt="">
                </section>
                <h2 class="h5 text-truncate"><?= $post->title ?>></h2>
                <p><?= substr($post->body, 0, 30) . " ..." ?></p>
                <p><a class="btn btn-primary" href="<?= url("postDetails.php?postId=" . $post->id); ?>"
                      role="button">View
                        details
                        »</a></p>

                <?php

                    } ?>
            </section>
        </section>
    </section>

</section>

<script src="<?= asset('assets/js/jquery.min.js') ?>"></script>
<script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
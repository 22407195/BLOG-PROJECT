<?php
    require_once "functions/helpers.php";
    require_once "functions/pdo_connection.php";
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM posts WHERE status=1 and id = ?");
    $stmt->execute([$_GET["postId"]]);
    $post = $stmt->fetch();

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
            <section class="col-md-12">
                <?php
                    if ($post !== false) {
                        $stmt = $pdo->prepare("select * from categories where id=?");
                        $stmt->execute([$post->catId]);
                        $category = $stmt->fetch();

                        ?>
                        <h1><?= $post->title ?></h1>
                        <h5 class="d-flex justify-content-between align-items-center">
                            <a href="<?=url("postByCategory.php?catId=".$category->id)?>"><?php
                                    echo $category->name;
                                ?></a>
                            <span class="date-time"><?= is_null($post->updatedAt) ? $post->createdAt :
                                    $post->updatedAt ?></span>
                        </h5>
                        <img src="<?=asset($post->image)?>" alt="no image" height="400" width="400">
                        <article class="bg-article p-3"><img class="float-right mb-2 ml-2" style="width: 18rem;"
                                                             src=""
                                                             alt=""><?= $post->body ?>
                        </article><?php
                    } else {
                        ?>

                        <section>post not found!</section>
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
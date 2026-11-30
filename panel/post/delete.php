<?php

    require_once '../../functions/helpers.php';
    require_once '../../functions/pdo_connection.php';
    require_once("../../functions/checkUserLogin.php");

    global $pdo;
    if (isset($_GET['postId']) && $_GET['postId'] != "") {
        $stmt = $pdo->prepare("Select image from posts where id = ? ");
        $stmt->execute([$_GET['postId']]);
        $post = $stmt->fetch();
            $BasePath = dirname(dirname(__DIR__));

        if (file_exists($BasePath . $post->image)) {
        unlink($BasePath . $post->image);
        }

        $stmt = $pdo->prepare("Delete from posts where id = ? ");
        $stmt->execute([$_GET['postId']]);
    }
    redirect("panel/post");
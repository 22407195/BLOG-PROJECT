<?php
    require_once '../../functions/helpers.php';
    require_once '../../functions/pdo_connection.php';
    require_once("../../functions/checkUserLogin.php");

    global $pdo;

    if (isset($_GET['postId']) && $_GET['postId'] != "") {
        $stmt = $pdo->prepare("Select status from posts where id = ? ");
        $stmt->execute([$_GET['postId']]);
        $post = $stmt->fetch();
        if ($post !== false) {
            $post->status == 1 ? $status = 0 : $status = 1;
            $stmt = $pdo->prepare("update posts set status =? where id = ? ");
            $stmt->execute([$status, $_GET['postId']]);

        }
    }

    redirect("panel/post");
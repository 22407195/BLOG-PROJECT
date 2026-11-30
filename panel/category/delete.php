<?php

    require_once '../../functions/helpers.php';
    require_once '../../functions/pdo_connection.php';
    require_once("../../functions/checkUserLogin.php");

    if (isset($_GET['catId']) && $_GET['catId'] !== '') {
        global $pdo;
        $sql = $pdo->prepare("DELETE FROM categories WHERE id =?");
        $sql->execute([$_GET['catId']]);

    }
    redirect("panel/category");

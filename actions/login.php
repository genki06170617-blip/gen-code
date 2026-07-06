<?php

require_once "../database/User.php";

$user = new User();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $user->login($_POST);

}
?>
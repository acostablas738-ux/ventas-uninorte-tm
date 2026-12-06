<?php
session_start();
if (isset($_SESSION["usu_id"])) {
    header("Location: view/HOME/");
} else {
    header("Location: view/login/");
}
exit();
?>
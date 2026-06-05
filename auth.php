<?php

if(!isset($_SESSION['logged'])){
    header("Location: login.php");
    exit();
}

?>
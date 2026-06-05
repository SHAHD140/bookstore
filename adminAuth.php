<?php

if (!isset($_SESSION['role']) || (int) $_SESSION['role'] !== 1) {
    header("Location: ../index.php");
    exit();
}
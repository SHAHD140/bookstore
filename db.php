<?php

$conn = new mysqli("localhost", "root", "", "book_store1");

if ($conn->connect_error){
    die("connection failed " . $conn->connect_error);
}

?>
<?php
require "../config.php";
require "../auth.php";
require "../adminAuth.php";

$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5>Users</h5>
                    <h2><?php echo $users; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5>Books</h5>
                    <h2><?php echo $books; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5>Orders</h5>
                    <h2><?php echo $orders; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <div class="list-group">
        <a href="users.php" class="list-group-item list-group-item-action">Manage Users</a>
        <a href="books.php" class="list-group-item list-group-item-action">Manage Books</a>
        <a href="categories.php" class="list-group-item list-group-item-action">Manage Categories</a>
        <a href="orders.php" class="list-group-item list-group-item-action">Manage Orders</a>
        <a href="../logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
    </div>

</div>

</body>
</html>
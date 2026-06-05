<?php
// اتصال بقاعدة البيانات وتحقق من الصلاحيات
include "../config.php";
include "../auth.php";
include "../adminAuth.php";

// جلب id الطلب من الرابط
if(isset($_GET['id'])){

    $order_id = $_GET['id'];

    // جلب بيانات الطلب مع بيانات الزبون
    $stmt = $conn->prepare("SELECT orders.*, users.name, users.email, users.phone, users.address
                            FROM orders 
                            JOIN users ON orders.user_id = users.id
                            WHERE orders.id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    // إذا الطلب مش موجود رجعي للطلبات
    if(!$order){
        header("Location: orders.php");
        exit();
    }

    // جلب الكتب اللي بالطلب
    $stmt2 = $conn->prepare("SELECT order_items.*, books.title, books.image
                             FROM order_items
                             JOIN books ON order_items.book_id = books.id
                             WHERE order_items.order_id = ?");
    $stmt2->bind_param("i", $order_id);
    $stmt2->execute();
    $items = $stmt2->get_result();

}else{
    // إذا مفيش id بالرابط رجعي للطلبات
    header("Location: orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Order Details</h2>

    <!-- بيانات الزبون -->
    <div class="card shadow p-4 mb-4">
        <h5>Customer Info</h5>
        <p>Name: <?php echo htmlspecialchars($order['name']); ?></p>
        <p>Email: <?php echo htmlspecialchars($order['email']); ?></p>
        <p>Phone: <?php echo htmlspecialchars($order['phone']); ?></p>
        <p>Address: <?php echo htmlspecialchars($order['address']); ?></p>
        <p>Status: <span class="badge bg-warning"><?php echo $order['status']; ?></span></p>
        <p>Total: <strong>$<?php echo $order['total']; ?></strong></p>
    </div>

    <!-- الكتب اللي بالطلب -->
    <div class="card shadow p-4">
        <h5>Order Items</h5>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = $items->fetch_assoc()){ ?>
                <tr>
                    <td><img src="../uploads/<?php echo $item['image']; ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>$<?php echo $item['price']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="orders.php" class="btn btn-secondary mt-3">Back</a>

</div>

</body>
</html>
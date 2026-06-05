<?php
// هينا برجع مجلد للخلف لأننا جوا admin
require "../config.php";
require "../auth.php";
require "../adminAuth.php";

// جلب كل الطلبات مع اسم الزبون وإيميله
// orders.* = كل بيانات الطلب
// JOIN users = ربط مع جدول المستخدمين عشان نجيب اسم الزبون
// ORDER BY created_at DESC = من الأحدث للأقدم
$sql = "SELECT orders.*, users.name as user_name, users.email 
        FROM orders 
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Manage Orders</h2>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            <?php // عرض كل طلب بسطر منفصل بالجدول
            while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>

                <?php // اسم الزبون اللي عمل الطلب ?>
                <td><?php echo htmlspecialchars($row['user_name']); ?></td>

                <td><?php echo htmlspecialchars($row['email']); ?></td>

                <?php // المبلغ الإجمالي للطلب ?>
                <td>$<?php echo $row['total']; ?></td>

                <?php // حالة الطلب — افتراضي pending ?>
                <td>
                    <span class="badge bg-warning">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </span>
                </td>

                <td><?php echo $row['created_at']; ?></td>

                <?php // زر Details بيبعت id الطلب لصفحة التفاصيل ?>
                <td>
                    <a href="orderDetails.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-info btn-sm">
                       Details
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
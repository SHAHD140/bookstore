<?php
// جلب ملف الاتصال والصلاحيات
require "../config.php";
require "../auth.php";
require "../adminAuth.php";

// حذف مستخدم لما الادمن يضغط Delete
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    // استخدام prepared statement للحماية من SQL Injection
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // رجوع لنفس الصفحة مع رسالة نجاح
    header("Location: users.php?msg=تم الحذف");
    exit();
}

// جلب كل المستخدمين من قاعدة البيانات
$sql = "SELECT id, name, email, phone, role, created_at FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Manage Users</h2>

    <?php // عرض رسالة النجاح إذا موجودة بالرابط
    if(isset($_GET['msg'])){ ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php } ?>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php // عرض كل مستخدم بسطر منفصل
            while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>

                <?php // إذا role = 1 يعني Admin وإذا 0 يعني User عادي ?>
                <td><?php echo $row['role'] == 1 ? 'Admin' : 'User'; ?></td>

                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <?php // زر الحذف مع تأكيد قبل الحذف ?>
                    <a href="users.php?delete=<?php echo $row['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure?')">
                       Delete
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
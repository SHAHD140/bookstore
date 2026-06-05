<?php
// جلب ملف الاتصال والتحقق من تسجيل الدخول
include "config.php";
require "auth.php";

// جلب بيانات المستخدم من قاعدة البيانات
$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4 text-center">

                <!-- صورة المستخدم -->
                <?php if($user['image']){ ?>
                    <img src="uploads/<?php echo $user['image']; ?>"
                         class="rounded-circle mb-3"
                         width="120" height="120"
                         style="object-fit: cover;">
                <?php } ?>

                <!-- بيانات المستخدم -->
                <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                <p><?php echo htmlspecialchars($user['phone']); ?></p>
                <p><?php echo htmlspecialchars($user['address']); ?></p>

                <!-- نوع الحساب -->
                <?php if($user['role'] == 1){ ?>
                    <span class="badge bg-danger">Admin</span>
                <?php }else{ ?>
                    <span class="badge bg-primary">User</span>
                <?php } ?>

                <hr>
<a href="editProfile.php" class="btn btn-warning">Edit Profile</a>
                <a href="index.php" class="btn btn-primary">Back to Store</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>

            </div>
        </div>
    </div>
</div>

</body>
</html>
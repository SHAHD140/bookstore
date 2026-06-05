<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    $image = "";
    $role = 0; // أي حساب جديد يكون User وليس Admin

    // التحقق من عدم تكرار البريد الإلكتروني
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: signup.php?error=Email already exists");
        exit();
    }

    // رفع الصورة الشخصية إذا تم اختيارها
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $file = $_FILES["image"];
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif"];

        if (!in_array($extension, $allowed)) {
            header("Location: signup.php?error=Invalid image format");
            exit();
        }

        if ($file["size"] >= 5000000) {
            header("Location: signup.php?error=Maximum image size is 5 MB");
            exit();
        }

        $image = uniqid("user", true) . "." . $extension;
        move_uploaded_file($file["tmp_name"], "uploads/" . $image);
    }

    // حفظ المستخدم الجديد داخل قاعدة البيانات
    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, phone, address, image, role)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssi",
        $name,
        $email,
        $password,
        $phone,
        $address,
        $image,
        $role
    );

    if ($stmt->execute()) {

        // تسجيل دخول المستخدم الجديد تلقائيًا
        $_SESSION["id"] = $conn->insert_id;
        $_SESSION["name"] = $name;
        $_SESSION["role"] = $role;
        $_SESSION["logged"] = true;

        header("Location: index.php");
        exit();
    }

    header("Location: signup.php?error=Something went wrong");
    exit();
}
?>
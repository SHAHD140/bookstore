<?php

// استدعاء ملف الاتصال بقاعدة البيانات وتشغيل الـ session
include "config.php";

// التأكد أن المستخدم دخل للصفحة عن طريق إرسال نموذج تسجيل الدخول
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // استقبال البيانات التي كتبها المستخدم في نموذج تسجيل الدخول
    $email = $_POST["email"];
    $password = $_POST["password"];

    // التأكد أن المستخدم لم يترك حقل الإيميل فارغ
    if(empty($email)){
        header("Location: login.php?error=Email is empty");
        exit();
    }

    // التأكد أن المستخدم لم يترك حقل كلمة المرور فارغ
    if(empty($password)){
        header("Location: login.php?error=Password is empty");
        exit();
    }

    // البحث عن المستخدم داخل قاعدة البيانات حسب الإيميل
    // استخدمت prepared statement للحماية من SQL Injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    // جلب نتيجة الاستعلام
    $result = $stmt->get_result();

    // التأكد أن الإيميل موجود مرة واحدة فقط داخل قاعدة البيانات
    if($result->num_rows == 1){

        // تخزين بيانات المستخدم داخل متغير حتى أستخدمها لاحقا
        $row = $result->fetch_assoc();

        // مقارنة كلمة المرور التي أدخلها المستخدم
        // مع كلمة المرور المشفرة الموجودة داخل قاعدة البيانات
        if(password_verify($password, $row["password"])){

            // حفظ بيانات المستخدم داخل الـ session
            // حتى يبقى مسجل دخوله أثناء التنقل بين صفحات الموقع
            $_SESSION['id'] = $row["id"];
            $_SESSION['name'] = $row["name"];
            $_SESSION['role'] = $row["role"];
            $_SESSION['logged'] = TRUE;

            // حفظ اسم المستخدم داخل Cookie لمدة 60 يوم
            // الهدف منها تطبيق مفهوم Cookies داخل المشروع
            // وعدم حفظ بيانات حساسة مثل كلمة المرور أو صلاحية الأدمن
            setcookie(
                "user_name",
                $row["name"],
                time() + (86400 * 60),
                "/"
            );

            // إذا كان المستخدم Admin يتم تحويله إلى لوحة التحكم
            // وإذا كان User عادي يتم تحويله إلى صفحة المتجر
            if($row["role"] == 1){
                header("Location: admin/dashboard.php");
            }else{
                header("Location: index.php");
            }

            exit();

        }else{

            // إذا كانت كلمة المرور غير صحيحة
            header("Location: login.php?error=Wrong password");
            exit();
        }

    }else{

        // إذا لم يتم العثور على الإيميل داخل قاعدة البيانات
        header("Location: login.php?error=Email not found");
        exit();
    }

}
?>
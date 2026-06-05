<?php

// استدعاء ملف الاتصال وتشغيل الـ session
include "config.php";

// حذف Cookie الخاصة باسم المستخدم
// نجعل وقت انتهائها في الماضي حتى يحذفها المتصفح
setcookie("user_name", "", time() - 3600, "/");

// حذف جميع البيانات المخزنة داخل الـ session
session_unset();

// إنهاء الـ session بشكل كامل
session_destroy();

// إعادة المستخدم إلى صفحة تسجيل الدخول
header("Location: login.php");
exit();

?>
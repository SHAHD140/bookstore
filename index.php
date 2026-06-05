<?php

// استدعاء ملف الاتصال بقاعدة البيانات
// وبدء الـ session حتى أعرف إذا المستخدم مسجل دخول أم لا
include "config.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>

    <!-- استخدام Bootstrap لتنسيق الصفحة -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">Bookstore</h1>


    <!--
        عرض رسالة نجاح بعد إتمام الطلب.
        الرسالة تصل من الرابط باستخدام GET.
    -->
    <?php if(isset($_GET['msg'])){ ?>

        <div class="alert alert-success text-center">

            <?php echo htmlspecialchars($_GET['msg']); ?>

        </div>

    <?php } ?>


    <!--
        أزرار التنقل تختلف حسب حالة المستخدم:
        إذا كان مسجل دخول تظهر السلة والبروفايل وتسجيل الخروج.
        وإذا كان Admin يظهر له زر إضافي للرجوع إلى لوحة التحكم.
        إذا لم يكن مسجل دخول تظهر أزرار Login و Sign Up.
    -->
    <div class="text-center mb-4">

        <?php if(isset($_SESSION['logged'])){ ?>

            <a href="profile.php" class="btn btn-primary">
                My Profile
            </a>

            <a href="cart.php" class="btn btn-warning">
                My Cart
            </a>

            <!--
                هذا الزر يظهر للأدمن فقط.
                استخدمت role المخزنة داخل session:
                القيمة 1 تعني Admin.
            -->
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 1){ ?>

                <a href="admin/dashboard.php" class="btn btn-dark">
                    Admin Dashboard
                </a>

            <?php } ?>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        <?php }else{ ?>

            <a href="login.php" class="btn btn-primary">
                Login
            </a>

            <a href="signup.php" class="btn btn-success">
                Sign Up
            </a>

        <?php } ?>

    </div>


    <!-- عرض الكتب الموجودة داخل المتجر -->
    <div class="row">

        <?php

        /*
            جلب بيانات الكتب مع اسم التصنيف.
            استخدمت JOIN لربط جدول books مع جدول categories
            من خلال category_id.
        */
        $sql = "SELECT books.*, categories.name AS category_name
                FROM books
                JOIN categories
                ON books.category_id = categories.id";

        $result = $conn->query($sql);


        // التأكد أن هناك كتب موجودة داخل قاعدة البيانات
        if($result->num_rows > 0){

            // عرض كل كتاب داخل Card منفصل
            while($book = $result->fetch_assoc()){

        ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow">

                        <!-- عرض صورة الكتاب -->
                        <img
                            src="uploads/<?php echo htmlspecialchars($book['image']); ?>"
                            class="card-img-top"
                            style="height: 200px; object-fit: cover;"
                            alt="Book image"
                        >

                        <div class="card-body">

                            <!-- عرض عنوان الكتاب -->
                            <h5 class="card-title">

                                <?php echo htmlspecialchars($book['title']); ?>

                            </h5>

                            <!-- عرض اسم المؤلف -->
                            <p class="text-muted">

                                <?php echo htmlspecialchars($book['author']); ?>

                            </p>

                            <!-- عرض اسم التصنيف -->
                            <span class="badge bg-primary">

                                <?php echo htmlspecialchars($book['category_name']); ?>

                            </span>

                            <!-- عرض السعر برقمين بعد الفاصلة -->
                            <h5 class="text-success mt-2">

                                $<?php echo number_format($book['price'], 2); ?>

                            </h5>


                            <!--
                                التحقق من كمية الكتاب:
                                إذا كانت الكمية أكبر من صفر يظهر زر Add to Cart.
                                إذا نفدت الكمية يظهر زر غير فعال باسم Out of Stock.
                            -->
                            <?php if($book['quantity'] > 0){ ?>

                                <a
                                    href="cart.php?add=<?php echo $book['id']; ?>"
                                    class="btn btn-warning w-100 mt-2"
                                >
                                    Add to Cart
                                </a>

                            <?php }else{ ?>

                                <button
                                    class="btn btn-secondary w-100 mt-2"
                                    disabled
                                >
                                    Out of Stock
                                </button>

                            <?php } ?>

                        </div>

                    </div>

                </div>

        <?php

            }

        }else{

        ?>

            <!-- تظهر هذه الرسالة إذا لم توجد كتب داخل قاعدة البيانات -->
            <p class="text-center">
                لا يوجد كتب حالياً
            </p>

        <?php

        }

        ?>

    </div>

</div>

</body>

</html>
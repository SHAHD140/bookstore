<?php

// استدعاء ملف الاتصال بقاعدة البيانات والتحقق من تسجيل الدخول
include "config.php";
require "auth.php";
// إضافة كتاب إلى السلة

if(isset($_GET['add'])){

    // تحويل id إلى رقم صحيح للحماية من القيم غير المتوقعة
    $book_id = (int) $_GET['add'];

    // التأكد أن الكتاب موجود ومعرفة الكمية المتوفرة منه
    $stmt = $conn->prepare(
        "SELECT id, quantity 
         FROM books 
         WHERE id = ?"
    );

    $stmt->bind_param("i", $book_id);
    $stmt->execute();

    $book = $stmt->get_result()->fetch_assoc();

    // إذا لم يكن الكتاب موجودا نرجع إلى المتجر
    if(!$book){
        header("Location: index.php?msg=Book not found");
        exit();
    }

    // إنشاء السلة إذا لم تكن موجودة داخل الـ session
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    // معرفة الكمية الموجودة حاليا من الكتاب داخل السلة
    $current_qty = $_SESSION['cart'][$book_id] ?? 0;

    // منع إضافة كمية أكبر من المتوفر داخل المخزون
    if($current_qty >= $book['quantity']){
        header("Location: cart.php?error=No more copies are available");
        exit();
    }

    // إذا كان الكتاب موجودا في السلة نزيد الكمية
    if(isset($_SESSION['cart'][$book_id])){
        $_SESSION['cart'][$book_id]++;
    }else{
        // إذا لم يكن موجودا نضيفه بكمية 1
        $_SESSION['cart'][$book_id] = 1;
    }

    header("Location: cart.php");
    exit();
}

// حذف كتاب من السلة

if(isset($_GET['remove'])){

    $book_id = (int) $_GET['remove'];

    // حذف الكتاب من الـ session إذا كان موجودا
    if(isset($_SESSION['cart'][$book_id])){
        unset($_SESSION['cart'][$book_id]);
    }

    header("Location: cart.php");
    exit();
}
// إتمام عملية الشراء

if(isset($_POST['checkout'])){

    // التأكد أن السلة ليست فارغة
    if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
        header("Location: cart.php?error=Cart is empty");
        exit();
    }

    $user_id = (int) $_SESSION['id'];
    $total = 0;

    /*
        نستخدم Transaction حتى يتم تنفيذ عملية الشراء كاملة.
        إذا حدث خطأ في أي خطوة، يتم إلغاء جميع الخطوات السابقة.
        بهذا لا يتم حفظ طلب ناقص داخل قاعدة البيانات.
    */
    $conn->begin_transaction();

    try{

        // سنحفظ بيانات الكتب بعد التأكد من توفرها
        $validated_items = [];

        /*
            المرور على جميع الكتب الموجودة داخل السلة:
            - التأكد أن الكتاب موجود.
            - التأكد أن الكمية المطلوبة متوفرة.
            - حساب المجموع الكلي.
        */
        foreach($_SESSION['cart'] as $book_id => $qty){

            $book_id = (int) $book_id;
            $qty = (int) $qty;

            // منع أي كمية غير صحيحة
            if($qty <= 0){
                throw new Exception("Invalid quantity");
            }

            /*
                FOR UPDATE تقفل بيانات الكتاب مؤقتا أثناء عملية الشراء،
                حتى لا يتم شراء نفس الكمية في عمليتين بنفس الوقت.
            */
            $stmt = $conn->prepare(
                "SELECT price, quantity 
                 FROM books 
                 WHERE id = ?
                 FOR UPDATE"
            );

            $stmt->bind_param("i", $book_id);
            $stmt->execute();

            $book = $stmt->get_result()->fetch_assoc();

            // التأكد أن الكتاب ما زال موجودا
            if(!$book){
                throw new Exception("Book not found");
            }

            // التأكد أن الكمية المطلوبة ما زالت متوفرة
            if($book['quantity'] < $qty){
                throw new Exception("Not enough quantity available");
            }

            $price = (float) $book['price'];

            // حساب إجمالي الطلب
            $total += $price * $qty;

            // حفظ البيانات لاستخدامها عند تسجيل تفاصيل الطلب
            $validated_items[] = [
                'book_id' => $book_id,
                'qty'     => $qty,
                'price'   => $price
            ];
        }

        // حفظ الطلب الرئيسي داخل جدول orders
        $stmt = $conn->prepare(
            "INSERT INTO orders (user_id, total) 
             VALUES (?, ?)"
        );

        $stmt->bind_param("id", $user_id, $total);

        if(!$stmt->execute()){
            throw new Exception("Could not create the order");
        }

        // جلب رقم الطلب الجديد حتى نربطه بعناصر الطلب
        $order_id = $conn->insert_id;

        /*
            حفظ الكتب داخل جدول order_items،
            وبعدها تقليل الكمية المتوفرة من كل كتاب.
        */
        foreach($validated_items as $item){

            $book_id = $item['book_id'];
            $qty = $item['qty'];
            $price = $item['price'];

            // حفظ تفاصيل الكتاب داخل الطلب
            $stmt2 = $conn->prepare(
                "INSERT INTO order_items 
                 (order_id, book_id, quantity, price)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt2->bind_param(
                "iiid",
                $order_id,
                $book_id,
                $qty,
                $price
            );

            if(!$stmt2->execute()){
                throw new Exception("Could not save order items");
            }

            // تقليل كمية الكتاب بعد إتمام الشراء
            $stmt3 = $conn->prepare(
                "UPDATE books
                 SET quantity = quantity - ?
                 WHERE id = ? AND quantity >= ?"
            );

            $stmt3->bind_param(
                "iii",
                $qty,
                $book_id,
                $qty
            );

            if(!$stmt3->execute() || $stmt3->affected_rows !== 1){
                throw new Exception("Not enough quantity available");
            }
        }

        // تثبيت جميع العمليات بعد نجاحها
        $conn->commit();

        // تفريغ السلة بعد إتمام الطلب
        $_SESSION['cart'] = [];

        // العودة إلى المتجر مع رسالة نجاح
        header("Location: index.php?msg=Order completed successfully");
        exit();

    }catch(Throwable $e){

        // إلغاء جميع العمليات إذا حدث خطأ
        $conn->rollback();

        // العودة إلى السلة وإظهار رسالة الخطأ
        header(
            "Location: cart.php?error=" .
            urlencode($e->getMessage())
        );

        exit();
    }
}
// عرض محتويات السلة

$cart_items = [];
$total = 0;

// جلب بيانات الكتب الموجودة داخل السلة وحساب المجموع
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $book_id => $qty){

        $book_id = (int) $book_id;
        $qty = (int) $qty;

        $stmt = $conn->prepare(
            "SELECT * 
             FROM books 
             WHERE id = ?"
        );

        $stmt->bind_param("i", $book_id);
        $stmt->execute();

        $book = $stmt->get_result()->fetch_assoc();

        if($book){

            $book['qty'] = $qty;
            $book['subtotal'] = $book['price'] * $qty;

            $total += $book['subtotal'];

            $cart_items[] = $book;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Cart</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">My Cart</h2>

    <!-- عرض رسالة الخطأ إذا حدثت مشكلة -->
    <?php if(isset($_GET['error'])){ ?>

        <div class="alert alert-danger">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>

    <?php } ?>


    <!-- إذا كانت السلة فارغة -->
    <?php if(empty($cart_items)){ ?>

        <div class="alert alert-info">
            السلة فاضية
        </div>

    <?php }else{ ?>

        <table class="table table-bordered bg-white">

            <thead class="table-dark">

                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>

            </thead>

            <tbody>

                <!-- عرض كل كتاب في سطر منفصل -->
                <?php foreach($cart_items as $item){ ?>

                    <tr>

                        <td>
                            <img
                                src="uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                width="50"
                                alt="Book image"
                            >
                        </td>

                        <td>
                            <?php echo htmlspecialchars($item['title']); ?>
                        </td>

                        <td>
                            $<?php echo number_format($item['price'], 2); ?>
                        </td>

                        <td>
                            <?php echo $item['qty']; ?>
                        </td>

                        <td>
                            $<?php echo number_format($item['subtotal'], 2); ?>
                        </td>

                        <td>

                            <a
                                href="cart.php?remove=<?php echo $item['id']; ?>"
                                class="btn btn-danger btn-sm"
                            >
                                Remove
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>


        <!-- عرض الإجمالي وزر تنفيذ الطلب -->
        <div class="text-end">

            <h4>
                Total: $<?php echo number_format($total, 2); ?>
            </h4>

            <form method="post">

                <button
                    type="submit"
                    name="checkout"
                    class="btn btn-success"
                >
                    Checkout
                </button>

            </form>

        </div>

    <?php } ?>


    <a href="index.php" class="btn btn-secondary mt-3">
        Back to Store
    </a>

</div>

</body>

</html>
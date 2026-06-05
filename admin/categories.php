<?php

// الاتصال بقاعدة البيانات والتأكد أن المستخدم Admin
require "../config.php";
require "../auth.php";
require "../adminAuth.php";


// إضافة تصنيف جديد
if($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["action"] === "add"){

    $name = trim($_POST["category_name"]);

    if($name !== ""){

        // استخدام prepared statement للحماية من SQL Injection
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }

    header("Location: categories.php?msg=Category added successfully");
    exit();
}


// تعديل اسم تصنيف موجود
if($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["action"] === "edit"){

    $id = (int) $_POST["category_id"];
    $name = trim($_POST["category_name"]);

    if($id > 0 && $name !== ""){

        // تعديل اسم التصنيف حسب رقمه
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
    }

    header("Location: categories.php?msg=Category updated successfully");
    exit();
}


// حذف تصنيف
if(isset($_GET["delete"])){

    $id = (int) $_GET["delete"];

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: categories.php?msg=Category deleted successfully");
    exit();
}


// جلب كل التصنيفات لعرضها داخل الجدول
$result = $conn->query("SELECT * FROM categories");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Manage Categories</h2>


    <!-- عرض رسالة نجاح بعد الإضافة أو التعديل أو الحذف -->
    <?php if(isset($_GET["msg"])){ ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($_GET["msg"]); ?>
        </div>

    <?php } ?>


    <!-- نموذج إضافة تصنيف جديد -->
    <form method="post" class="mb-4">

        <input type="hidden" name="action" value="add">

        <div class="input-group">

            <input type="text"
                   name="category_name"
                   class="form-control"
                   placeholder="Category name"
                   required>

            <button type="submit" class="btn btn-success">
                Add
            </button>

        </div>

    </form>


    <!-- جدول عرض التصنيفات -->
    <table class="table table-bordered bg-white">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

        </thead>

        <tbody>

            <?php while($row = $result->fetch_assoc()){ ?>

                <tr>

                    <td>
                        <?php echo $row["id"]; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["name"]); ?>
                    </td>

                    <td>

                        <!-- نموذج تعديل التصنيف -->
                        <form method="post" class="d-flex gap-2">

                            <input type="hidden"
                                   name="action"
                                   value="edit">

                            <input type="hidden"
                                   name="category_id"
                                   value="<?php echo $row["id"]; ?>">

                            <input type="text"
                                   name="category_name"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($row["name"]); ?>"
                                   required>

                            <button type="submit"
                                    class="btn btn-warning btn-sm">
                                Edit
                            </button>

                        </form>

                    </td>

                    <td>

                        <a href="categories.php?delete=<?php echo $row["id"]; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure?')">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>


    <a href="dashboard.php" class="btn btn-secondary">
        Back
    </a>

</div>

</body>

</html>
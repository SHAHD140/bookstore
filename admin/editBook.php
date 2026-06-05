<?php
require "../config.php";
require "../auth.php";
require "../adminAuth.php";

// جلب التصنيفات
$categories = $conn->query("SELECT * FROM categories");

// جلب بيانات الكتاب
if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if(!$book){
        header("Location: books.php");
        exit();
    }
}

// تعديل الكتاب
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];
    $image = $_POST['current_image'];

    // رفع صورة جديدة إذا في
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $file = $_FILES['image'];
        $fileEXT = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ["jpg", "png", "jpeg", "gif"];

        if(in_array($fileEXT, $allowed) && $file['size'] < 5000000){
            $newFileName = uniqid("book", true) . "." . $fileEXT;
            move_uploaded_file($file['tmp_name'], "../uploads/" . $newFileName);
            $image = $newFileName;
        }
    }

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, description=?, price=?, quantity=?, category_id=?, image=? WHERE id=?");
    $stmt->bind_param("sssdiisi", $title, $author, $description, $price, $quantity, $category_id, $image, $id);

    if($stmt->execute()){
        header("Location: books.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">

                <h3 class="mb-4">Edit Book</h3>

                <form method="post" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $book['image']; ?>">

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Author</label>
                        <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control"><?php echo htmlspecialchars($book['description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $book['price']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="<?php echo $book['quantity']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php while($cat = $categories->fetch_assoc()){ ?>
                                <option value="<?php echo $cat['id']; ?>"
                                    <?php if($cat['id'] == $book['category_id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Current Image</label><br>
                        <img src="../uploads/<?php echo $book['image']; ?>" width="80" class="mb-2"><br>
                        <label>Change Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Update Book</button>

                </form>

                <a href="books.php" class="btn btn-secondary mt-3">Back</a>

            </div>
        </div>
    </div>
</div>

</body>
</html>
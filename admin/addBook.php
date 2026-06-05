<?php
require "../config.php";
require "../auth.php";
require "../adminAuth.php";

// جلب التصنيفات
$categories = $conn->query("SELECT * FROM categories");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];
    $image = "";

    // رفع الصورة
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $file = $_FILES['image'];
        $fileEXT = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ["jpg", "png", "jpeg", "gif"];

        if(in_array($fileEXT, $allowed)){

            if($file['size'] < 5000000){

                $newFileName = uniqid("book", true) . "." . $fileEXT;
                $image = $newFileName;
                move_uploaded_file($file['tmp_name'], "../uploads/" . $newFileName);

            }else{
                header("Location: addBook.php?error=Maximum 5 mega");
                exit();
            }

        }else{
            header("Location: addBook.php?error=Invalid image format");
            exit();
        }
    }

    // حفظ الكتاب
    $stmt = $conn->prepare("INSERT INTO books (title, author, description, price, quantity, category_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdiis", $title, $author, $description, $price, $quantity, $category_id, $image);

    if($stmt->execute()){
        header("Location: books.php");
        exit();
    }else{
        echo $conn->error;
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">

                <h3 class="mb-4">Add New Book</h3>

                <?php if(isset($_GET['error'])){ ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php } ?>

                <form method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Author</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php while($cat = $categories->fetch_assoc()){ ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Book Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Add Book</button>

                </form>

                <a href="books.php" class="btn btn-secondary mt-3">Back</a>

            </div>
        </div>
    </div>
</div>

</body>
</html>
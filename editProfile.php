<?php
include "config.php";
require "auth.php";

$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $image = $user['image'];

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $file = $_FILES['image'];
        $fileEXT = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ["jpg", "png", "jpeg", "gif"];

        if(in_array($fileEXT, $allowed) && $file['size'] < 5000000){
            $newFileName = uniqid("user", true) . "." . $fileEXT;
            move_uploaded_file($file['tmp_name'], "uploads/" . $newFileName);
            $image = $newFileName;
        }
    }

    $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, address=?, image=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $phone, $address, $image, $id);

    if($stmt->execute()){
        $_SESSION['name'] = $name;
        header("Location: profile.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow p-4">

                <h3 class="mb-4">Edit Profile</h3>

                <form method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control"><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Profile Image</label><br>
                        <?php if($user['image']){ ?>
                            <img src="uploads/<?php echo $user['image']; ?>"
                                 width="80" class="mb-2 rounded-circle"><br>
                        <?php } ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Save</button>

                </form>

                <a href="profile.php" class="btn btn-secondary mt-3">Back</a>

            </div>
        </div>
    </div>
</div>

</body>
</html>
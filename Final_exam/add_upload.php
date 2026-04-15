<?php
require "db.php";
require "includes/header.php";
?>
<main class="container mt-5">
    <h2>Add image file</h2>
 <form action="add_upload.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="imageTitle" class="form-label">Image title</label>
            <input type="text" class="form-control" id="imageTitle" name="imageTitle" required>

            <label for="name" class="form-label"> team image</label>
            <input type="file" class="form-control" id="image" name="image" required>

            <button type="submit" class="btn btn-primary mt-3">Upload Image</button>
            <a href="Uploadfiles.php" class="btn btn-secondary mt-3">View image</a>
        </div>
    </form>
</main>
<?php require "includes/footer.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {

$imgPath =null;

$imageTitle = filter_input(INPUT_POST, 'imageTitle', FILTER_SANITIZE_SPECIAL_CHARS); 

if ($imageTitle === null || $imageTitle === '') {
    $errors[] = "Image title Required."; 

}
if(isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE){
if($_FILES['image']['error'] !== UPLOAD_ERR_OK){
    $errors[] = "Error uploading file.";
}
else{
//only allow certain file types for security
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
//get the actual MIME type of the uploaded file and store in variable
$detectedType = mime_content_type($_FILES['image']['tmp_name']);
//validate the MIME type against allowed types
if(!in_array($detectedType, $allowedTypes)){
    $errors[] = "Only JPEG, JPG, PNG and WebP images are allowed.";
}else{
    //get the file extension based on the MIME type
    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    //generate a unique file name to prevent overwriting existing files
    $newFileName = uniqid('image_', true) . '.' . strtolower($extension);
    //set the destination path for the uploaded file
    $destination = 'uploads/' . $newFileName;

    //move the uploaded file to the destination directory
    if(move_uploaded_file($_FILES['image']['tmp_name'], $destination)){
        $imgPath = "uploads/" . $newFileName; //store the relative path to save in the database

}else{
    $errors[] = "Failed to save uploaded file.";
}

}

}

if(empty($errors)){
    //insert image into database
    $sql = "INSERT INTO final_exam_uploads (title,image_path) VALUES (?,?)";
    $stmt = $pdo ->prepare($sql);
    $stmt ->execute([$imageTitle,$imgPath]);

    $success ="Image added successfully";
}

}   
    if(!empty($errors)):?>
    <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>


 <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; 


}
?>








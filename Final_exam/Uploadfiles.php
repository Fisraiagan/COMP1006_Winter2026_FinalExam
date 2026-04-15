<?php
require "db.php";
require "includes/header.php";

$sql = "SELECT image_path, title,photo_id FROM final_exam_uploads ORDER By photo_id ";
$stmt =$pdo -> prepare($sql);
$stmt-> execute();
$images= $stmt ->fetchAll(PDO::FETCH_ASSOC);
?>
<main class= "container mt-4">
<h1 class="mb-4">image gallery</h1>
    <?php if (empty($images)): ?>
        <p>No image available yet.</p>
    <?php else: ?>
    <div class="row">
        <?php foreach ($images as $image): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if(!empty($image['image_path'])): ?>
                       <?= $image['title']?>
                        <img
                        src="<?= htmlspecialchars($image['image_path']); ?>"
                        class="card-img-top"
                        alt="Product Image">
                    <a href="delete.php?photo_id=<?= $image['photo_id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this member?');">Delete</a>
                    <?php endif;?>
                </div>
            </div>        
        <?php endforeach;?>
    </div>
    <?php  endif;?> 
    <a href="add_upload.php" class="btn btn-primary mt-3">Add New Image</a>
</main>